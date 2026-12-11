<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::orderBy('start_time')->get();
        return view('admin.shifts', compact('shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'shift_name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
            'is_closing_shift' => 'boolean',
            'target_role' => 'nullable|string',
        ]);

        // Gunakan Shift::create, BUKAN $shift->update
        Shift::create([
            'shift_name' => $request->shift_name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_closing_shift' => $request->is_closing_shift ?? false,
            'target_role' => $request->target_role,
        ]);

        return response()->json(['success' => true, 'message' => 'Shift berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $shift = Shift::findOrFail($id);

        $request->validate([
            'shift_name' => 'required|string|max:255',
            'start_time' => 'required',
            'end_time' => 'required',
            'is_closing_shift' => 'boolean',
            'target_role' => 'nullable|string',
        ]);

        $shift->update([
            'shift_name' => $request->shift_name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_closing_shift' => $request->is_closing_shift ?? false,
            'target_role' => $request->target_role,
        ]);

        return response()->json(['success' => true, 'message' => 'Data shift berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $shift = Shift::findOrFail($id);
        $shift->delete();

        return response()->json(['success' => true, 'message' => 'Shift berhasil dihapus.']);
    }
}