<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\TreatmentSession;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TreatmentSessionController extends Controller
{
    // Menugaskan terapis ke kamar untuk memulai sesi treatment
    public function store(Request $request)
    {
        $request->validate([
            'room_id' => 'required|exists:rooms,id',
            'therapist_id' => 'required|integer', // ID terapis / karyawan
            'package_id' => 'required|integer',   // ID layanan/treatment package
            'duration_minutes' => 'required|integer|min:10',
        ]);

        DB::beginTransaction();
        try {
            // Buat sesi treatment baru
            $session = TreatmentSession::create([
                'room_id' => $request->room_id,
                'therapist_id' => $request->therapist_id,
                'package_id' => $request->package_id,
                'start_time' => now(),
                'duration_minutes' => $request->duration_minutes,
                'status' => 'ONGOING',
            ]);

            // Ubah status kamar menjadi OCCUPIED
            Room::where('id', $request->room_id)->update(['status' => 'OCCUPIED']);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sesi treatment berhasil dimulai dan terapis ditugaskan.',
                'data' => $session
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memulai sesi treatment: ' . $e->getMessage()
            ], 500);
        }
    }

    // Menyelesaikan sesi treatment
    public function complete($id)
    {
        DB::beginTransaction();
        try {
            $session = TreatmentSession::find($id);

            if (!$session) {
                return response()->json([
                    'success' => false,
                    'message' => 'Sesi treatment tidak ditemukan.'
                ], 404);
            }

            $session->update([
                'status' => 'COMPLETED',
                'end_time' => now(),
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Sesi treatment telah selesai.',
                'data' => $session
            ], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyelesaikan sesi: ' . $e->getMessage()
            ], 500);
        }
    }
}