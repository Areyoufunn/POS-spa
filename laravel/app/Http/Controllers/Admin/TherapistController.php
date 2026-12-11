<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Therapist;
use Illuminate\Http\Request;

class TherapistController extends Controller
{
    public function index()
    {
        $therapists = Therapist::orderBy('therapist_code')->get();
        return view('admin.therapists', compact('therapists'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'therapist_code' => 'required|string|max:50|unique:therapists,therapist_code',
            'name' => 'required|string|max:255',
            'status' => 'required|in:STANDBY,WORKING,REST,OFF',
        ]);

        Therapist::create([
            'therapist_code' => $request->therapist_code,
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Terapis berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $therapist = Therapist::findOrFail($id);

        $request->validate([
            'therapist_code' => 'required|string|max:50|unique:therapists,therapist_code,' . $id,
            'name' => 'required|string|max:255',
            'status' => 'required|in:STANDBY,WORKING,REST,OFF',
        ]);

        $therapist->update([
            'therapist_code' => $request->therapist_code,
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return response()->json(['success' => true, 'message' => 'Data terapis berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $therapist = Therapist::findOrFail($id);
        $therapist->delete(); // Menggunakan SoftDeletes

        return response()->json(['success' => true, 'message' => 'Terapis berhasil dihapus.']);
    }
}