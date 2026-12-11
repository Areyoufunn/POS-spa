<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::orderBy('category')->orderBy('name')->get();
        return view('admin.packages', compact('packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'type' => 'required|in:SINGLE,TWIN',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:0',
        ]);

        Package::create($request->all());

        return response()->json(['success' => true, 'message' => 'Paket treatment berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $package = Package::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'type' => 'required|in:SINGLE,TWIN',
            'price' => 'required|numeric|min:0',
            'duration_minutes' => 'required|integer|min:0',
        ]);

        $package->update($request->all());

        return response()->json(['success' => true, 'message' => 'Data paket berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $package = Package::findOrFail($id);
        $package->delete(); // Menggunakan SoftDeletes

        return response()->json(['success' => true, 'message' => 'Paket berhasil dihapus.']);
    }
}