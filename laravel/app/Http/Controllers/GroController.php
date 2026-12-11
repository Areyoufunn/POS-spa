<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wristband;
use App\Models\Room;
use App\Models\Therapist;
use App\Models\Package;
use App\Models\TreatmentSession;
use App\Models\TreatmentSessionItem;
use App\Models\Booking;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\KdsOrder;
use Illuminate\Support\Facades\DB;
use App\Events\KdsUpdated;

class GroController extends Controller
{
    public function index()
    {
        // Ambil gelang yang sudah Check-In (IN_USE) TAPI belum punya sesi perawatan (belum di-assign FO)
        $wristbands = Wristband::where('status', 'IN_USE')
            ->whereDoesntHave('treatmentSession')
            ->with('member')
            ->orderBy('locker_number', 'asc')
            ->get();

        // Ambil data master
        $rooms = Room::where('status', '!=', 'MAINTENANCE')->get();
        $therapists = Therapist::where('status', 'STANDBY')->get();
        $packages = Package::all();
        $gros = \App\Models\User::where('role', 'GRO')
                ->orWhere('role', 'Kasir')
                ->orWhere('role', 'Admin')
                ->get();

        return view('gro.dashboard', compact('wristbands', 'rooms', 'therapists', 'packages', 'gros'));
    }

    // 1. Assign Fasilitas (Batch)
    public function assign(Request $request)
    {
        $request->validate([
            'wristband_ids' => 'required|array|min:1',
            'wristband_ids.*' => 'exists:wristbands,id',
            'items' => 'required|array|min:1',
            'items.*' => 'exists:packages,id',
            'gro_name' => 'required|string'
        ]);

        DB::beginTransaction();
        try {
            $packages = Package::whereIn('id', $request->items)->get();
            $maxDuration = $packages->max('duration_minutes') ?? 60; 

            foreach ($request->wristband_ids as $wristband_id) {
                // --- 1. LOGIKA TREATMENT SESSION (FO) ---
                $session = TreatmentSession::where('wristband_id', $wristband_id)
                    ->whereIn('status', ['ONGOING', 'PENDING'])
                    ->first();

                if ($session) {
                    $session->items()->delete(); // Hapus item lama jika ada update
                    $session->update([
                        'gro_name' => $request->gro_name,
                        'package_id' => $packages->first()->id, 
                        'duration_minutes' => $maxDuration,
                    ]);
                } else {
                    $session = TreatmentSession::create([
                        'wristband_id' => $wristband_id,
                        'gro_name' => $request->gro_name,
                        'package_id' => $packages->first()->id, 
                        'start_time' => now(),
                        'duration_minutes' => $maxDuration,
                        'status' => 'ONGOING', 
                    ]);
                }

                foreach ($packages as $pkg) {
                    TreatmentSessionItem::create([
                        'treatment_session_id' => $session->id,
                        'package_id' => $pkg->id,
                        'price' => $pkg->price,
                    ]);
                }

                // --- 2. LOGIKA BILL / TAGIHAN (KASIR) ---
                $bill = Bill::firstOrCreate(
                    ['wristband_id' => $wristband_id, 'status' => 'PENDING'],
                    [
                        'bill_number' => 'BILL-' . date('Ymd') . '-' . rand(1000, 9999),
                        'user_id' => auth()->id() ?? 1,
                        'subtotal' => 0,
                        'tax' => 0,
                        'total_amount' => 0,
                    ]
                );

                $bill->items()->delete(); // Hapus rincian bill lama

                $subtotal = 0;
                foreach ($packages as $pkg) {
                    BillItem::create([
                        'bill_id' => $bill->id,
                        'item_type' => 'TREATMENT',
                        'item_id' => $pkg->id,
                        'quantity' => 1,
                        'price' => $pkg->price,
                        'subtotal' => $pkg->price,
                    ]);
                    $subtotal += $pkg->price;
                }

                $tax = $subtotal * 0.10; // Pajak 10%
                $bill->update([
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total_amount' => $subtotal + $tax,
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Fasilitas berhasil disimpan dan Tagihan Kasir telah dibuat untuk ' . count($request->wristband_ids) . ' Locker!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 2. Ambil daftar Room
    public function getRooms()
    {
        $rooms = Room::withCount(['treatmentSessions as active_lockers' => function($query) {
            $query->where('status', 'ONGOING');
        }])->where('status', '!=', 'MAINTENANCE')->get();

        return response()->json(['success' => true, 'data' => $rooms]);
    }

    // 3. Assign Room (Batch)
    public function assignRoom(Request $request)
    {
        $request->validate([
            'wristband_ids' => 'required|array|min:1', 
            'wristband_ids.*' => 'exists:wristbands,id',
            'room_id' => 'required|exists:rooms,id'
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->wristband_ids as $wristband_id) {
                $session = TreatmentSession::where('wristband_id', $wristband_id)
                    ->where('status', 'ONGOING')->first();

                if ($session) {
                    $session->update(['room_id' => $request->room_id]);
                }
            }
            
            // Ubah status kamar menjadi OCCUPIED
            Room::where('id', $request->room_id)->update(['status' => 'OCCUPIED']);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Kamar berhasil di-assign!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 4. Ambil Booking
    public function getBookings()
    {
        $bookings = Booking::with(['package', 'therapist', 'room'])
            ->whereDate('booking_date', '>=', today())
            ->whereIn('status', ['PENDING', 'CONFIRMED'])
            ->orderBy('booking_date', 'asc')
            ->orderBy('booking_time', 'asc')
            ->get();
            
        return response()->json(['success' => true, 'data' => $bookings]);
    }

    // 5. Simpan Booking Baru
    public function storeBooking(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'package_id' => 'nullable|exists:packages,id',     
            'therapist_id' => 'nullable|exists:therapists,id',
            'room_id' => 'nullable|exists:rooms,id',
            'customer_type' => 'required|in:REGULAR,MEMBER,FOC',
            'pax' => 'required|integer|min:1'
        ]);

        $bookingCode = 'BKG-' . date('Ymd') . '-' . rand(1000, 9999);

        Booking::create([
            'booking_code' => $bookingCode,
            'customer_name' => $request->customer_name,
            'customer_type' => $request->customer_type,
            'pax' => $request->pax,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'package_id' => $request->package_id ?? null,
            'therapist_id' => $request->therapist_id ?? null,
            'room_id' => $request->room_id ?? null,
            'status' => 'PENDING',
            'created_by' => auth()->id() ?? 1,
        ]);

        return response()->json(['success' => true, 'message' => 'Booking berhasil dibuat!']);
    }

    // 6. Batalkan Booking
    public function cancelBooking($id)
    {
        $booking = Booking::find($id);
        if (!$booking) return response()->json(['success' => false, 'message' => 'Booking tidak ditemukan']);

        $booking->update(['status' => 'CANCELLED']);
        return response()->json(['success' => true, 'message' => 'Booking berhasil dibatalkan.']);
    }

    // 7. Ambil Terapis
    public function getTherapists()
    {
        $therapists = Therapist::where('status', 'STANDBY')->get();
        return response()->json(['success' => true, 'data' => $therapists]);
    }

    // 8. Assign Terapis (Batch)
    public function assignTherapists(Request $request)
    {
        $request->validate([
            'wristband_ids' => 'required|array|min:1',
            'wristband_ids.*' => 'exists:wristbands,id',
            'therapist_ids' => 'required|array|min:1',
            'therapist_ids.*' => 'exists:therapists,id'
        ]);

        DB::beginTransaction();
        try {
            foreach ($request->wristband_ids as $wristband_id) {
                $session = TreatmentSession::where('wristband_id', $wristband_id)
                    ->where('status', 'ONGOING')->first();

                if ($session) {
                    // Lepas terapis lama
                    $oldTherapists = $session->therapists;
                    foreach ($oldTherapists as $old) {
                        $old->update(['status' => 'STANDBY']);
                    }

                    // Pasang terapis baru
                    $session->therapists()->sync($request->therapist_ids);
                }
            }

            // Ubah status terapis baru menjadi WORKING
            Therapist::whereIn('id', $request->therapist_ids)->update(['status' => 'WORKING']);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Terapis berhasil di-assign!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 9. Ambil riwayat pesanan F&B untuk locker ini
    public function getFnbOrders($wristband_id)
    {
        $orders = KdsOrder::with('menuItem')
            ->where('wristband_id', $wristband_id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($order) {
                return [
                    'id' => $order->id,
                    'qty' => $order->qty,
                    'status' => $order->status,
                    'menu_item' => $order->menuItem,
                    'subtotal' => $order->qty * ($order->menuItem->price ?? 0)
                ];
            });
            
        return response()->json(['success' => true, 'data' => $orders]);
    }

    // 10. Simpan pesanan F&B baru
    public function storeFnbOrder(Request $request)
    {
        $request->validate([
            'wristband_id' => 'required|exists:wristbands,id',
            'items' => 'required|array|min:1',
            'items.*.id' => 'required|exists:menu_items,id',
            'items.*.qty' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            $wristband = Wristband::with('treatmentSession')->find($request->wristband_id);
            $session = $wristband->treatmentSession;

            foreach ($request->items as $item) {
                // 1. Definisikan $menu di awal
                $menu = \App\Models\MenuItem::with('recipes.stockItem')->find($item['id']);
                
                if (!$menu) continue; // Lewati jika menu tidak ditemukan

                $subtotal = $menu->price * $item['qty'];

                // 2. Simpan ke Antrean KDS Bar
                \App\Models\KdsOrder::create([
                    'wristband_id' => $wristband->id,
                    'menu_item_id' => $menu->id,
                    'qty' => $item['qty'],
                    'status' => 'NEW'
                ]);

                // 3. OTOMATIS MASUK KE BILL LOCKER (Anti-Fraud)
                if ($session && $session->bill_id) {
                    \App\Models\BillItem::create([
                        'bill_id' => $session->bill_id,
                        'item_type' => 'FNB',
                        'item_id' => $menu->id,
                        'quantity' => $item['qty'],
                        'price' => $menu->price,
                        'subtotal' => $subtotal
                    ]);
                    
                    // Update total tagihan Bill
                    $bill = \App\Models\Bill::find($session->bill_id);
                    $newSubtotal = $bill->items()->sum('subtotal');
                    $tax = $newSubtotal * 0.10;
                    $bill->update([
                        'subtotal' => $newSubtotal,
                        'tax' => $tax,
                        'total_amount' => $newSubtotal + $tax
                    ]);
                }

                // 4. POTONG STOK (Fitur Resep)
                if ($menu->recipes->count() > 0) {
                    foreach ($menu->recipes as $recipe) {
                        $requiredQty = $recipe->qty_needed * $item['qty'];
                        if ($recipe->stockItem->qty < $requiredQty) {
                            throw new \Exception("Stok {$recipe->stockItem->name} tidak cukup.");
                        }
                        $recipe->stockItem->decrement('qty', $requiredQty);
                        if ($recipe->stockItem->qty <= 0) {
                            $menu->update(['is_sold_out_86' => true]);
                        }
                    }
                }
            }

            DB::commit();
            
            // Pemicu update ke layar KDS (Real-time)
            try {
                broadcast(new KdsUpdated('Pesanan baru dari GRO'))->toOthers();
            } catch (\Exception $e) {
                \Log::error('Broadcast Gagal: ' . $e->getMessage());
            }

            return response()->json(['success' => true, 'message' => 'Pesanan berhasil dikirim ke Bar!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal: ' . $e->getMessage()], 500);
        }
    }

    // 11. Batalkan pesanan F&B (Hanya jika status NEW)
    public function cancelFnbOrder($id)
    {
        $order = KdsOrder::find($id);
        
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan.'], 404);
        }

        if ($order->status !== 'NEW') {
            return response()->json(['success' => false, 'message' => 'Pesanan sudah diproses Bar. Tidak bisa dibatalkan.'], 422);
        }

        $order->update(['status' => 'CANCELLED']);

        return response()->json(['success' => true, 'message' => 'Pesanan berhasil dibatalkan.']);
    }

    // 12. Batalkan Sesi
    public function cancelSession(Request $request)
    {
        $request->validate([
            'wristband_id' => 'required|exists:wristbands,id',
        ]);

        DB::beginTransaction();
        try {
            $wristband = Wristband::find($request->wristband_id);
            
            $session = TreatmentSession::where('wristband_id', $wristband->id)
                ->whereIn('status', ['ONGOING', 'PENDING'])->first();
                
            if ($session) {
                $session->update(['status' => 'CANCELLED', 'end_time' => now()]);
                if ($session->therapist_id) {
                    Therapist::where('id', $session->therapist_id)->update(['status' => 'STANDBY']);
                }
            }

            $bill = Bill::where('wristband_id', $wristband->id)->where('status', 'PENDING')->first();
            if ($bill) {
                $bill->update(['status' => 'VOID']);
            }

            $wristband->update(['status' => 'AVAILABLE', 'member_id' => null]);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Sesi berhasil dibatalkan dan locker dikosongkan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 13. Extend Sesi
    public function extendSession(Request $request)
    {
        $request->validate([
            'wristband_id' => 'required|exists:wristbands,id',
            'additional_minutes' => 'required|integer|in:30,60,90'
        ]);

        DB::beginTransaction();
        try {
            $session = TreatmentSession::where('wristband_id', $request->wristband_id)
                ->whereIn('status', ['ONGOING', 'PENDING'])->first();

            if (!$session) {
                return response()->json(['success' => false, 'message' => 'Sesi treatment tidak ditemukan atau sudah selesai.'], 404);
            }

            $session->update([
                'duration_minutes' => $session->duration_minutes + $request->additional_minutes
            ]);

            $bill = Bill::where('wristband_id', $request->wristband_id)
                ->where('status', 'PENDING')->first();

            if ($bill) {
                $pricePer30Mins = 50000;
                $totalPrice = ($request->additional_minutes / 30) * $pricePer30Mins;

                BillItem::create([
                    'bill_id' => $bill->id,
                    'item_type' => 'OVERTIME',
                    'item_id' => $session->id,
                    'quantity' => 1,
                    'price' => $totalPrice,
                    'subtotal' => $totalPrice,
                ]);

                $subtotal = $bill->items()->sum('subtotal');
                $tax = $subtotal * 0.10;
                $bill->update([
                    'subtotal' => $subtotal,
                    'tax' => $tax,
                    'total_amount' => $subtotal + $tax
                ]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Sesi berhasil diperpanjang ' . $request->additional_minutes . ' menit. Tagihan telah ditambahkan ke Kasir.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    // 14. Update Status Room (Progressing / Finishing)
    public function updateStatus(Request $request)
    {
        $request->validate([
            'wristband_id' => 'required|exists:wristbands,id',
            'status' => 'required|in:ONGOING,FINISHING'
        ]);

        $session = TreatmentSession::where('wristband_id', $request->wristband_id)
            ->whereIn('status', ['ONGOING', 'FINISHING'])
            ->first();

        if (!$session) {
            return response()->json(['success' => false, 'message' => 'Sesi treatment tidak ditemukan.'], 404);
        }

        $session->update(['status' => $request->status]);

        return response()->json([
            'success' => true, 
            'message' => 'Status room berhasil diperbarui menjadi ' . $request->status
        ]);
    }

    public function getMenus()
    {
        $menus = \App\Models\MenuItem::orderBy('category')->get();
        return response()->json(['success' => true, 'data' => $menus]);
    }
}