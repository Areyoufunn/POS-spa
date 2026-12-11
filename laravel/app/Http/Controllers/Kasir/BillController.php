<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Room;
use App\Models\Wristband;
use App\Models\Discount;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    public function index(Request $request)
    {
        $query = Bill::with([
            'items',
            'room',
            'cashier',
            'wristband',
            'children.room',
            'children.wristband',
            'children.items',
            'parent.wristband'
        ]);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'PENDING');
        }

        $bills = $query->orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $bills
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'wristband_id' => 'nullable|exists:wristbands,id',
            'discount_id' => 'nullable|exists:discounts,id',
            'items' => 'required|array|min:1',
            'items.*.item_type' => 'required|string',
            'items.*.item_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['quantity'] * $item['price'];
            }

            // Hitung diskon otomatis berdasarkan master data diskon
            $discountAmount = 0;
            if ($request->filled('discount_id')) {
                $discountRule = Discount::find($request->discount_id);
                if ($discountRule) {
                    if ($discountRule->type === 'PERCENTAGE') {
                        $discountAmount = $subtotal * ($discountRule->value / 100);
                    } else {
                        $discountAmount = $discountRule->value;
                    }
                }
            } else {
                $discountAmount = $request->input('discount', 0);
            }

            $tax = ($subtotal - $discountAmount) * 0.10;
            $totalAmount = ($subtotal - $discountAmount) + $tax;

            $billNumber = 'BILL-' . date('Ymd') . '-' . rand(1000, 9999);

            $bill = Bill::create([
                'bill_number' => $billNumber,
                'user_id' => auth()->id() ?? 1,
                'room_id' => $request->room_id,
                'wristband_id' => $request->wristband_id,
                'subtotal' => $subtotal,
                'discount' => $discountAmount,
                'tax' => $tax,
                'total_amount' => $totalAmount,
                'payment_method' => $request->input('payment_method', 'CASH'),
                'status' => 'PENDING',
            ]);

            foreach ($request->items as $item) {
                BillItem::create([
                    'bill_id' => $bill->id,
                    'item_type' => $item['item_type'],
                    'item_id' => $item['item_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'subtotal' => $item['quantity'] * $item['price'],
                ]);
            }

            // Otomatis ubah status kamar menjadi terisi (OCCUPIED)
            Room::where('id', $request->room_id)->update(['status' => 'OCCUPIED']);

            // Jika menggunakan wristband, ubah status wristband menjadi aktif/terpakai
            if ($request->wristband_id) {
                Wristband::where('id', $request->wristband_id)->update(['status' => 'IN_USE']);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi bill berhasil dibuat dan kamar dikunci.',
                'data' => $bill->load('items', 'room', 'cashier', 'wristband')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }

    public function show($id)
    {
        $bill = Bill::with(['items', 'room', 'cashier', 'wristband'])->find($id);

        if (!$bill) {
            return response()->json([
                'success' => false,
                'message' => 'Data tagihan (bill) tidak ditemukan.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $bill
        ], 200);
    }

    public function pay(Request $request, $id, TelegramService $telegram)
    {
        $request->validate(['payment_method' => 'required|string']);

        DB::beginTransaction();
        try {
            $bill = Bill::with(['room', 'wristband', 'children.room', 'children.wristband'])->find($id);

            if (!$bill) {
                return response()->json(['success' => false, 'message' => 'Data tagihan tidak ditemukan.'], 404);
            }

            // 1. Lunasi Bill Induk
            $bill->update([
                'payment_method' => $request->payment_method,
                'status' => 'PAID',
            ]);

            // Bebaskan Kamar & Wristband Induk
            if ($bill->room_id) Room::where('id', $bill->room_id)->update(['status' => 'AVAILABLE']);
            if ($bill->wristband_id) {
                Wristband::where('id', $bill->wristband_id)->update(['status' => 'AVAILABLE']);
                $session = \App\Models\TreatmentSession::where('wristband_id', $bill->wristband_id)->where('status', 'ONGOING')->first();
                if ($session) {
                    $session->update(['status' => 'COMPLETED', 'end_time' => now()]);
                    if ($session->therapist_id) \App\Models\Therapist::where('id', $session->therapist_id)->update(['status' => 'STANDBY']);
                }
            }

            // 2. Lunasi Bill Anak & Bebaskan Resourcenya
            foreach ($bill->children as $child) {
                $child->update([
                    'payment_method' => 'MERGED_TO_PARENT',
                    'status' => 'PAID'
                ]);
                
                if ($child->room_id) Room::where('id', $child->room_id)->update(['status' => 'AVAILABLE']);
                if ($child->wristband_id) {
                    Wristband::where('id', $child->wristband_id)->update(['status' => 'AVAILABLE']);
                    $childSession = \App\Models\TreatmentSession::where('wristband_id', $child->wristband_id)->where('status', 'ONGOING')->first();
                    if ($childSession) {
                        $childSession->update(['status' => 'COMPLETED', 'end_time' => now()]);
                        if ($childSession->therapist_id) \App\Models\Therapist::where('id', $childSession->therapist_id)->update(['status' => 'STANDBY']);
                    }
                }
            }

            DB::commit();

            // Notifikasi Telegram (jika ada)
            $totalFormatted = number_format($bill->total_amount, 0, ',', '.');
            $message = "🔔 *LAPORAN PEMBAYARAN SPA*\n\nNo. Bill: `{$bill->bill_number}`\nTotal: Rp {$totalFormatted}\nStatus: *LUNAS (PAID)*";
            $telegram->sendMessage($message);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran lunas. Semua tagihan gabungan telah diselesaikan.',
                'data' => $bill
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    // Gabung Bill: Menetapkan Parent (P) dan Child (C)
    public function merge(Request $request)
    {
        $request->validate([
            'parent_bill_id' => 'required|exists:bills,id',
            'child_bill_ids' => 'required|array|min:1',
            'child_bill_ids.*' => 'required|exists:bills,id|different:parent_bill_id',
        ]);

        DB::beginTransaction();
        try {
            $parent = Bill::findOrFail($request->parent_bill_id);
            $parent->update(['merge_tag' => 'P']);

            foreach ($request->child_bill_ids as $childId) {
                Bill::where('id', $childId)->update([
                    'parent_bill_id' => $parent->id,
                    'merge_tag' => 'C',
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tagihan berhasil digabung ke Locker/Bill Induk (P).',
                'data' => $parent->load('children.wristband', 'children.room', 'children.items')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menggabungkan tagihan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Lepas Gabung Bill (Unmerge)
    public function unmerge(Request $request)
    {
        $request->validate([
            'child_bill_id' => 'required|exists:bills,id',
        ]);

        DB::beginTransaction();
        try {
            $child = Bill::findOrFail($request->child_bill_id);
            $parentId = $child->parent_bill_id;

            $child->update([
                'parent_bill_id' => null,
                'merge_tag' => null,
            ]);

            if ($parentId) {
                $remainingChildren = Bill::where('parent_bill_id', $parentId)->count();
                if ($remainingChildren === 0) {
                    Bill::where('id', $parentId)->update(['merge_tag' => null]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tagihan berhasil dipisahkan kembali (Unmerged).'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memisahkan tagihan: ' . $e->getMessage()
            ], 500);
        }
    }

    // Split Bill / Split Payment Hub
    public function splitPay(Request $request, $id, TelegramService $telegram)
    {
        $request->validate([
            'payments' => 'required|array|min:1',
            'payments.*.method' => 'required|string',
            'payments.*.amount' => 'required|numeric|min:0',
            'tip_amount' => 'nullable|numeric|min:0',
            'change_amount' => 'nullable|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            $bill = Bill::with(['room', 'wristband', 'children.room', 'children.wristband'])->findOrFail($id);

            $totalPaid = collect($request->payments)->sum('amount');
            $methods = collect($request->payments)->pluck('method')->unique()->implode(' + ');

            $bill->update([
                'status' => 'PAID',
                'payment_method' => $methods ?: 'SPLIT',
                'split_payments' => $request->payments,
                'paid_amount' => $totalPaid,
                'tip_amount' => $request->input('tip_amount', 0),
                'change_amount' => $request->input('change_amount', 0),
            ]);

            // Bebaskan kamar & wristband induk
            if ($bill->room_id) {
                Room::where('id', $bill->room_id)->update(['status' => 'AVAILABLE']);
            }
            if ($bill->wristband_id) {
                Wristband::where('id', $bill->wristband_id)->update(['status' => 'AVAILABLE']);
            }

            // Jika Parent (P), lunasi juga seluruh anak (C) dan bebaskan kamar/wristband mereka
            if ($bill->children && $bill->children->count() > 0) {
                foreach ($bill->children as $child) {
                    $child->update([
                        'status' => 'PAID',
                        'payment_method' => 'MERGED_TO_PARENT',
                    ]);
                    if ($child->room_id) {
                        Room::where('id', $child->room_id)->update(['status' => 'AVAILABLE']);
                    }
                    if ($child->wristband_id) {
                        Wristband::where('id', $child->wristband_id)->update(['status' => 'AVAILABLE']);
                    }
                }
            }

            DB::commit();

            // Notifikasi Telegram
            $roomName = $bill->room ? $bill->room->name : 'N/A';
            $totalFormatted = number_format($bill->total_amount, 0, ',', '.');
            $paidFormatted = number_format($totalPaid, 0, ',', '.');
            $tipFormatted = number_format($bill->tip_amount, 0, ',', '.');

            $message = "💳 *LAPORAN SPLIT PAYMENT SPA*\n\n" .
                       "No. Bill: `{$bill->bill_number}`\n" .
                       "Kamar: {$roomName}\n" .
                       "Total Tagihan: Rp {$totalFormatted}\n" .
                       "Total Bayar: Rp {$paidFormatted}\n" .
                       "Metode: {$methods}\n" .
                       "Tip: Rp {$tipFormatted}\n" .
                       "Status: *LUNAS (SPLIT PAID)*";

            $telegram->sendMessage($message);

            return response()->json([
                'success' => true,
                'message' => 'Pembayaran Split berhasil diproses dan seluruh tagihan telah lunas.',
                'data' => $bill->load('room', 'wristband', 'children')
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses split payment: ' . $e->getMessage()
            ], 500);
        }
    }

    public function getActiveBillByWristband($wristband_id)
    {
        // Cari Bill PENDING berdasarkan wristband_id
        $bill = Bill::with(['items', 'children.items', 'children.wristband', 'wristband'])
            ->where('wristband_id', $wristband_id)
            ->where('status', 'PENDING')
            ->first();

        if (!$bill) {
            return response()->json(['success' => false, 'message' => 'Tidak ada tagihan aktif.'], 404);
        }

        // Jika yang di-klik adalah Locker Anak (C), maka tarik data Locker Induk (P)
        if ($bill->merge_tag === 'C' && $bill->parent_bill_id) {
            $bill = Bill::with(['items', 'children.items', 'children.wristband', 'wristband'])
                ->where('id', $bill->parent_bill_id)
                ->first();
        }

        // Fungsi helper untuk mengambil nama barang dari relasi item
        $formatItems = function($items) {
            return $items->map(function($item) {
                $name = 'Item';
                if ($item->item_type === 'TREATMENT') {
                    $pkg = \App\Models\Package::find($item->item_id);
                    $name = $pkg ? $pkg->name : 'Paket';
                } elseif ($item->item_type === 'FNB') {
                    $menu = \App\Models\MenuItem::find($item->item_id);
                    $name = $menu ? $menu->name : 'Menu';
                }
                return [
                    'id' => $item->id,
                    'name' => $name,
                    'price' => $item->price,
                    'qty' => $item->quantity,
                    'subtotal' => $item->subtotal
                ];
            });
        };

        $parentItems = $formatItems($bill->items);
        $childrenData = [];
        $totalSubtotal = $bill->subtotal;

        // Loop anak-anaknya (gabungkan tagihan)
        foreach ($bill->children as $child) {
            $childrenData[] = [
                'id' => $child->id,
                'locker_number' => $child->wristband->locker_number ?? '-',
                'items' => $formatItems($child->items),
                'subtotal' => $child->subtotal
            ];
            $totalSubtotal += $child->subtotal;
        }

        $tax = $totalSubtotal * 0.10;
        $totalAmount = $totalSubtotal + $tax;

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $bill->id,
                'locker_number' => $bill->wristband->locker_number ?? '-',
                'customer_name' => $bill->customer_name ?? 'Walk-In Guest',
                'items' => $parentItems,
                'children' => $childrenData,
                'subtotal' => $totalSubtotal,
                'tax' => $tax,
                'total_amount' => $totalAmount
            ]
        ], 200);
    }

    
    public function voidByWristband(Request $request, $wristband_id)
    {
        $request->validate([
            'reason' => 'required|string|max:255'
        ]);

        DB::beginTransaction();
        try {
            // Cari tagihan PENDING berdasarkan wristband
            $bill = Bill::with(['room', 'wristband'])->where('wristband_id', $wristband_id)
                ->where('status', 'PENDING')->first();

            if (!$bill) {
                return response()->json(['success' => false, 'message' => 'Tidak ada tagihan aktif untuk dibatalkan.'], 404);
            }

            // 1. Ubah status tagihan menjadi VOID
            $bill->update([
                'status' => 'VOID',
                'payment_method' => 'VOIDED'
            ]);

            // 2. Bebaskan Kamar
            if ($bill->room_id) {
                Room::where('id', $bill->room_id)->update(['status' => 'AVAILABLE']);
            }

            // 3. Bebaskan Gelang & Terapis
            if ($bill->wristband_id) {
                Wristband::where('id', $bill->wristband_id)->update(['status' => 'AVAILABLE']);
                
                $session = \App\Models\TreatmentSession::where('wristband_id', $bill->wristband_id)
                    ->whereIn('status', ['ONGOING', 'PENDING'])->first();
                
                if ($session) {
                    $session->update(['status' => 'CANCELLED', 'end_time' => now()]);
                    if ($session->therapist_id) {
                        \App\Models\Therapist::where('id', $session->therapist_id)->update(['status' => 'STANDBY']);
                    }
                }
            }

            // 4. Catat ke Audit Log / Void Log
            if (class_exists(\App\Models\VoidLog::class)) {
                \App\Models\VoidLog::create([
                    'user_id' => auth()->id() ?? 1,
                    'approved_by' => auth()->id() ?? 1, // Sementara di-approve oleh diri sendiri, nanti bisa diganti Fingerprint Manager
                    'reason' => $request->reason
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Tagihan berhasil dibatalkan (VOID). Kamar, terapis, dan gelang telah dikosongkan.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal memproses void: ' . $e->getMessage()], 500);
        }
    }
}