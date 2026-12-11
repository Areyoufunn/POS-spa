<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StockItem;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $stocks = StockItem::orderBy('name')->get();
        return view('admin.inventory', compact('stocks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'qty' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'current_cogs' => 'required|numeric|min:0',
        ]);

        try {
            StockItem::create([
                'name' => $request->name,
                'qty' => $request->qty,
                'unit' => $request->unit,
                'current_cogs' => $request->current_cogs,
            ]);

            return response()->json(['success' => true, 'message' => 'Stok barang berhasil ditambahkan.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error Database: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $stock = StockItem::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'qty' => 'required|integer|min:0',
            'unit' => 'required|string|max:50',
            'current_cogs' => 'required|numeric|min:0',
        ]);

        try {
            $stock->update([
                'name' => $request->name,
                'qty' => $request->qty,
                'unit' => $request->unit,
                'current_cogs' => $request->current_cogs,
            ]);

            return response()->json(['success' => true, 'message' => 'Data stok berhasil diperbarui.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error Database: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $stock = StockItem::findOrFail($id);
        $stock->delete();

        return response()->json(['success' => true, 'message' => 'Barang berhasil dihapus.']);
    }
}