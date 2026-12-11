<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    // Menampilkan daftar diskon yang tersedia untuk kasir
    public function index()
    {
        $discounts = Discount::all();

        return response()->json([
            'success' => true,
            'data' => $discounts
        ], 200);
    }

    // Menambahkan aturan diskon baru (untuk Admin/Manager)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:PERCENTAGE,FIXED',
            'value' => 'required|numeric|min:0',
        ]);

        $discount = Discount::create([
            'name' => $request->name,
            'type' => $request->type,
            'value' => $request->value,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Diskon berhasil ditambahkan.',
            'data' => $discount
        ], 201);
    }
}