<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\BillItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillController extends Controller
{
    // Simpan transaksi baru dari kasir
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'wristband_id' => 'nullable|exists:wristbands,id',
            'items' => 'required|array|min:1',
            'items.*.item_type' => 'required|string',
            'items.*.item_id' => 'required|integer',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Hitung subtotal dari items
            $subtotal = 0;
            foreach ($request->items as $item) {
                $subtotal += $item['quantity'] * $item['price'];
            }

            $discount = $request->input('discount', 0);
            $tax = ($subtotal - $discount) * 0.10; // Pajak 10% (opsional)
            $totalAmount = ($subtotal - $discount) + $tax;

            // Generate nomor bill unik
            $billNumber = 'BILL-' . date('Ymd') . '-' . rand(1000, 9999);

            // Buat header Bill
            $bill = Bill::create([
                'bill_number' => $billNumber,
                'user_id' => auth()->id() ?? 1, // Fallback ke user ID 1 jika belum pakai auth token
                'room_id' => $request->room_id,
                'wristband_id' => $request->wristband_id,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'tax' => $tax,
                'total_amount' => $totalAmount,
                'payment_method' => $request->input('payment_method', 'CASH'),
                'status' => 'PENDING',
            ]);

            // Masukkan detail item transaksi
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

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Transaksi bill berhasil dibuat.',
                'data' => $bill->load('items', 'room', 'cashier')
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}