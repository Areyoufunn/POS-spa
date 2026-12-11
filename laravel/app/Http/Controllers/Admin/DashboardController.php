<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Therapist;
use App\Models\Room;
use App\Models\Package;
use App\Models\Wristband;
use App\Models\Bill;
use App\Models\KdsOrder;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // 1. Data Master
        $totalUsers = User::count();
        $totalTherapists = Therapist::count();
        $totalRooms = Room::count();
        $totalPackages = Package::count();

        // 2. Statistik Hari Ini (Real-time)
        $revenueToday = Bill::where('status', 'PAID')
            ->whereDate('created_at', $today)
            ->sum('total_amount');
            
        $transactionsToday = Bill::where('status', 'PAID')
            ->whereDate('created_at', $today)
            ->count();

        $activeLockers = Wristband::where('status', 'IN_USE')->count();
        $activeTherapists = Therapist::where('status', 'WORKING')->count();
        
        $pendingFnbs = KdsOrder::whereIn('status', ['NEW', 'IN_PROGRESS'])->count();
        
        $pendingBills = Bill::where('status', 'PENDING')->count();

        // 3. 5 Transaksi Terakhir Hari Ini
        $recentBills = Bill::with(['cashier', 'room', 'wristband'])
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalTherapists', 'totalRooms', 'totalPackages',
            'revenueToday', 'transactionsToday', 'activeLockers', 'activeTherapists', 
            'pendingFnbs', 'pendingBills', 'recentBills'
        ));
    }
}