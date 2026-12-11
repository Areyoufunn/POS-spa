<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuItem;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $menus = MenuItem::orderBy('category')->orderBy('name')->get();
        return view('admin.menus', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            MenuItem::create([
                'name' => $request->name,
                'category' => $request->category,
                'price' => $request->price,
                'is_sold_out_86' => false,
            ]);

            return response()->json(['success' => true, 'message' => 'Menu berhasil ditambahkan.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error Database: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $menu = MenuItem::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        try {
            $menu->update([
                'name' => $request->name,
                'category' => $request->category,
                'price' => $request->price,
            ]);

            return response()->json(['success' => true, 'message' => 'Menu berhasil diperbarui.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error Database: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $menu = MenuItem::findOrFail($id);
        $menu->delete();

        return response()->json(['success' => true, 'message' => 'Menu berhasil dihapus.']);
    }

    public function toggle86($id)
    {
        $menu = MenuItem::findOrFail($id);
        $menu->update(['is_sold_out_86' => !$menu->is_sold_out_86]);

        return response()->json(['success' => true, 'message' => 'Status menu berhasil diubah.']);
    }
    
    public function getRecipes($id)
    {
        $menu = MenuItem::with('recipes.stockItem')->findOrFail($id);
        return response()->json(['success' => true, 'data' => $menu->recipes]);
    }

    public function storeRecipe(Request $request, $id)
    {
        $request->validate([
            'stock_item_id' => 'required|exists:stock_items,id',
            'qty_needed' => 'required|numeric|min:0.01',
        ]);

        $exists = \App\Models\Recipe::where('menu_item_id', $id)
            ->where('stock_item_id', $request->stock_item_id)
            ->exists();

        if ($exists) {
            return response()->json(['success' => false, 'message' => 'Bahan ini sudah ada di resep.'], 422);
        }

        \App\Models\Recipe::create([
            'menu_item_id' => $id,
            'stock_item_id' => $request->stock_item_id,
            'qty_needed' => $request->qty_needed,
        ]);

        return response()->json(['success' => true, 'message' => 'Bahan berhasil ditambahkan ke resep.']);
    }

    public function destroyRecipe($id)
    {
        $recipe = \App\Models\Recipe::findOrFail($id);
        $recipe->delete();

        return response()->json(['success' => true, 'message' => 'Bahan dihapus dari resep.']);
    }
}