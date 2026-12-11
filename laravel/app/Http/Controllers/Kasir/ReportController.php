<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    // Menampilkan rekap laporan transaksi harian yang sudah lunas (PAID)
    public function dailyReport(Request $request)
    {
        // Ambil parameter tanggal, default ke hari ini jika tidak diisi
        $date = $request->input('date', Carbon::today()->toDateString());

        $bills = Bill::with(['room', 'wristband', 'items'])
            ->whereDate('created_at', $date)
            ->where('status', 'PAID')
            ->get();

        $totalRevenue = $bills->sum('total_amount');
        $totalTransactions = $bills->count();

        // Rekap berdasarkan metode pembayaran
        $paymentMethods = $bills->groupBy('payment_method')->map(function ($group) {
            return [
                'count' => $group->count(),
                'total' => $group->sum('total_amount')
            ];
        });

        return response()->json([
            'success' => true,
            'date' => $date,
            'summary' => [
                'total_transactions' => $totalTransactions,
                'total_revenue' => $totalRevenue,
                'revenue_formatted' => 'Rp ' . number_format($totalRevenue, 0, ',', '.'),
                'by_payment_method' => $paymentMethods,
            ],
            'details' => $bills
        ], 200);
    }
}