<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Wristband;
use Carbon\Carbon;

class LoungeMonitorController extends Controller
{
    public function index()
    {
        $wristbands = Wristband::with([
            'member',
            'treatmentSession.room',
            'treatmentSession.therapist',
            'treatmentSession.package',
            'treatmentSession.therapists',
            'treatmentSession.items.package' // Tambahkan ini agar item terbaca
        ])
        ->orderBy('locker_number', 'asc')
        ->get();

        $monitorData = $wristbands->map(function ($band) {
            $session = $band->treatmentSession;
            
            $statusColor = 'GREEN'; 
            $warningMessage = null;

            if ($band->status === 'IN_USE' && $session) {
                $statusColor = 'RED';
                
                // JIKA STATUS FINISHING, PAKSA JADI KUNING BERKEDIP
                if ($session->status === 'FINISHING') {
                    $statusColor = 'YELLOW_BLINK';
                    $warningMessage = "Finishing (Siap Checkout)";
                } else {
                    // JIKA BUKAN FINISHING, BARU HITUNG SISA WAKTU
                    if ($session->start_time && $session->duration_minutes) {
                        $startTime = Carbon::parse($session->start_time);
                        $endTime = $startTime->copy()->addMinutes($session->duration_minutes);
                        $now = Carbon::now();
                        $remainingMinutes = $now->diffInMinutes($endTime, false);

                        if ($remainingMinutes <= 10 && $remainingMinutes > 0) {
                            $statusColor = 'YELLOW_BLINK';
                            $warningMessage = "Sisa {$remainingMinutes}m";
                        } elseif ($remainingMinutes <= 0) {
                            $statusColor = 'DARK_RED';
                            $warningMessage = "Habis";
                        }
                    }
                }
            }

            return [
                'wristband_id' => $band->id,
                'locker_number' => $band->locker_number,
                'code' => $band->code, // <-- TAMBAHKAN INI (PENYEBAB ERROR)
                'status' => $band->status,
                'indicator_color' => $statusColor,
                'warning' => $warningMessage,
                
                'is_member' => $band->member_id ? true : false,
                'member_name' => $band->member ? $band->member->name : 'Walk-In Guest',
                
                'session' => $session ? [
                    'status' => $session->status,
                    'room_id' => $session->room_id,
                    'therapist_id' => $session->therapist_id,
                    'room_name' => $session->room->name ?? 'Belum Ada',
                    'therapist' => $session->therapist->name ?? 'Belum Ada',
                    
                    'therapists' => $session->therapists->map(function($t) {
                        return [
                            'id' => $t->id,
                            'name' => $t->name,
                            'therapist_code' => $t->therapist_code
                        ];
                    }),
                    'items' => $session->items->map(fn($i) => [
                        'id' => $i->package_id, 
                        'name' => $i->package->name ?? 'Unknown',
                        'price' => $i->price,
                        'duration_minutes' => $i->package->duration_minutes ?? 0,
                        'type' => $i->package->type ?? 'SINGLE'
                    ]),
                    'duration_minutes' => $session->duration_minutes,
                ] : null
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $monitorData
        ], 200);
    }
}