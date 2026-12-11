<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::orderBy('name')->get();
        return view('admin.rooms', compact('rooms'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:AVAILABLE,OCCUPIED,CLEANING,MAINTENANCE,RESERVED',
            'capacity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        Room::create($request->all());

        return response()->json(['success' => true, 'message' => 'Kamar berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $room = Room::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:AVAILABLE,OCCUPIED,CLEANING,MAINTENANCE,RESERVED',
            'capacity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $room->update($request->all());

        return response()->json(['success' => true, 'message' => 'Data kamar berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return response()->json(['success' => true, 'message' => 'Kamar berhasil dihapus.']);
    }
}