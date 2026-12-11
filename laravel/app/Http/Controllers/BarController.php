<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KdsOrder;
use App\Models\Wristband;
use App\Models\MenuItem;
use App\Models\KdsOrderItem; // Pastikan model ini ada jika dipakai
use App\Models\BillItem;
use Illuminate\Support\Facades\DB;
use App\Events\KdsUpdated;

class BarController extends Controller
{
    // Tampilkan halaman layar Bar
    public function index()
    {
        return view('bar.dashboard');
    }

    // API: Ambil pesanan yang statusnya NEW & IN_PROGRESS
    public function getOrders()
    {
        $orders = KdsOrder::with(['menuItem', 'wristband.treatmentSession.room'])
            ->whereIn('status', ['NEW', 'IN_PROGRESS'])
            ->orderBy('created_at', 'asc')
            ->get()
            ->map(function($order) {
                // Cek apakah tamu sudah di kamar atau masih di lounge
                $roomName = $order->wristband->treatmentSession->room->name ?? 'LOUNGE';
                
                return [
                    'id' => $order->id,
                    'wristband_id' => $order->wristband_id,
                    'qty' => $order->qty,
                    'status' => $order->status,
                    'menu_item' => $order->menuItem,
                    'room_name' => $roomName,
                    'created_at' => $order->created_at,
                ];
            });

        return response()->json(['success' => true, 'data' => $orders]);
    }

    // API: Ubah status pesanan
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:IN_PROGRESS,DONE'
        ]);

        $order = KdsOrder::find($id);
        if (!$order) {
            return response()->json(['success' => false, 'message' => 'Pesanan tidak ditemukan'], 404);
        }

        $order->update(['status' => $request->status]);

        // Jika status DONE, kita bisa tambahkan trigger Print ke Kasir di sini nanti
        if ($request->status === 'DONE') {
            \Log::info("PRINT NOTA: Pesanan ID {$order->id} Selesai.");
        }

        // Pemicu update ke layar lain (Real-time)
        broadcast(new KdsUpdated('Status pesanan diperbarui'))->toOthers();
        
        return response()->json(['success' => true, 'message' => 'Status pesanan diperbarui.']);
    }

    // 1. Ambil daftar Locker yang sedang aktif (ada tamunya)
    public function getActiveLockers()
    {
        $lockers = Wristband::with(['member', 'treatmentSession.room'])
            ->where('status', 'IN_USE')
            ->get()
            ->map(function($band) {
                return [
                    'id' => $band->id,
                    'locker_number' => $band->locker_number,
                    'customer_name' => $band->member ? $band->member->name : 'Walk-In Guest',
                    'room_name' => $band->treatmentSession->room->name ?? 'LOUNGE',
                ];
            });

        return response()->json(['success' => true, 'data' => $lockers]);
    }

    // 2. Ambil Master Data Menu dari Database
    public function getMenus()
    {
        $menus = MenuItem::orderBy('category')->get();
        return response()->json(['success' => true, 'data' => $menus]);
    }

    // 3. Simpan Pesanan dari Bar
    public function storeOrder(Request $request)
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
                $menu = MenuItem::with('recipes.stockItem')->find($item['id']);
                
                if (!$menu) continue;

                $subtotal = $menu->price * $item['qty'];

                // 1. Simpan ke Antrean KDS Bar
                KdsOrder::create([
                    'wristband_id' => $wristband->id,
                    'menu_item_id' => $menu->id,
                    'qty' => $item['qty'],
                    'status' => 'NEW'
                ]);

                // 2. OTOMATIS MASUK KE BILL LOCKER
                if ($session && $session->bill_id) {
                    BillItem::create([
                        'bill_id' => $session->bill_id,
                        'item_type' => 'FNB',
                        'item_id' => $menu->id,
                        'quantity' => $item['qty'],
                        'price' => $menu->price,
                        'subtotal' => $subtotal
                    ]);
                    
                    $bill = \App\Models\Bill::find($session->bill_id);
                    $newSubtotal = $bill->items()->sum('subtotal');
                    $tax = $newSubtotal * 0.10;
                    $bill->update([
                        'subtotal' => $newSubtotal,
                        'tax' => $tax,
                        'total_amount' => $newSubtotal + $tax
                    ]);
                }

                // 3. POTONG STOK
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

            try {
                broadcast(new KdsUpdated('Pesanan baru masuk dari Bar'))->toOthers();
            } catch (\Exception $e) {
                \Log::error('Broadcast Gagal: ' . $e->getMessage());
            }

            return response()->json(['success' => true, 'message' => 'Pesanan berhasil dibuat dan masuk ke antrean!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}