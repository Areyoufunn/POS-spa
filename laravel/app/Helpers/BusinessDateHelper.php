<?php

namespace App\Helpers;

use Carbon\Carbon;

class BusinessDateHelper
{
    /**
     * Mendapatkan Business Date berdasarkan jam Cutoff (default: 06:00 pagi).
     * Jika jam < 06:00, maka masuk ke tanggal kemarin.
     */
    public static function getBusinessDate($timestamp = null)
    {
        $time = $timestamp ? Carbon::parse($timestamp) : Carbon::now();
        
        // Batas jam cutoff (bisa diubah nanti ke tabel Settings)
        $cutoffHour = 6; 

        if ($time->hour < $cutoffHour) {
            // Jika scan jam 03:00 pagi, masuk ke hari kemarin
            return $time->copy()->subDay()->format('Y-m-d');
        }

        // Jika scan jam 08:00 pagi, masuk ke hari ini
        return $time->format('Y-m-d');
    }
}