<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\StockItem; // Pastikan model StockItem sudah ada
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    // Menampilkan daftar seluruh item inventaris / stok
    public function index()
    {
        $stocks = StockItem::all();

        return response()->json([
            'success' => true,
            'data' => $stocks
        ], 200);
    }

    // Memperbarui jumlah stok (misalnya saat restock barang masuk)
    public function updateStock(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $stock = StockItem::find($id);

        if (!$stock) {
            return response()->json([
                'success' => false,
                'message' => 'Item inventaris tidak ditemukan.'
            ], 404);
        }

        $stock->update([
            'quantity' => $request->quantity
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Stok berhasil diperbarui.',
            'data' => $stock
        ], 200);
    }
}