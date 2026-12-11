<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Wristband;
use Illuminate\Http\Request;

class WristbandController extends Controller
{
    public function checkIn(Request $request)
    {
        $request->validate([
            'wristband_code' => 'required|string',
            'customer_name' => 'nullable|string',
            'category' => 'required|in:REGULAR,MEMBER,FOC',
        ]);

        try {
            // Cari gelang berdasarkan kode, jika belum ada maka buat baru otomatis
            $wristband = Wristband::firstOrCreate(
                ['code' => $request->wristband_code],
                ['status' => 'AVAILABLE']
            );

            if ($wristband->status !== 'AVAILABLE') {
                return response()->json([
                    'success' => false,
                    'message' => 'Gelang sedang dipakai atau bermasalah (Status: ' . $wristband->status . ')'
                ], 422);
            }

            // Ubah status gelang menjadi IN_USE
            $wristband->update(['status' => 'IN_USE']);

            return response()->json([
                'success' => true,
                'message' => 'Gelang ' . $wristband->code . ' berhasil diaktifkan.',
                'data' => $wristband
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal memproses Check-In: ' . $e->getMessage()
            ], 500);
        }
    }
    // 1. Ambil daftar booking hari ini yang belum di-check-in
    public function getTodayBookings()
    {
        $bookings = \App\Models\Booking::with(['package', 'therapist'])
            ->whereDate('booking_date', today())
            ->where('status', 'PENDING')
            ->get();
            
        return response()->json(['success' => true, 'data' => $bookings]);
    }

    // 2. Proses Check-In dari Booking
    public function checkInFromBooking(Request $request)
    {
        // Pastikan validasinya menggunakan 'wristband_codes' (pakai S)
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'wristband_codes' => 'required|array|min:1', 
            'wristband_codes.*' => 'string'
        ]);

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $booking = \App\Models\Booking::find($request->booking_id);
            
            if (count($request->wristband_codes) > $booking->pax) {
                return response()->json(['success' => false, 'message' => 'Jumlah gelang melebihi jumlah Pax booking.'], 422);
            }

            // Loop melalui array gelang yang dikirim
            foreach ($request->wristband_codes as $code) {
                $wristband = \App\Models\Wristband::firstOrCreate(
                    ['code' => $code],
                    ['status' => 'AVAILABLE']
                );

                if ($wristband->status !== 'AVAILABLE') {
                    throw new \Exception("Gelang {$code} sedang dipakai tamu lain.");
                }

                // Update Gelang
                $wristband->update([
                    'status' => 'IN_USE',
                    'booking_id' => $booking->id
                ]);
            }

            // Update Status Booking menjadi CONFIRMED
            $booking->update(['status' => 'CONFIRMED']);

            \Illuminate\Support\Facades\DB::commit();
            return response()->json(['success' => true, 'message' => 'Check-In Booking berhasil!']);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
}