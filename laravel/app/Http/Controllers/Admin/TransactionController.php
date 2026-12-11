<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\KdsOrder;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', Carbon::today()->toDateString());
        $endDate = $request->input('end_date', Carbon::today()->toDateString());

        $bills = Bill::with(['cashier', 'room', 'wristband'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $kdsOrders = KdsOrder::with(['menuItem', 'wristband'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->orderBy('created_at', 'desc')
            ->get();

        $paidBills = $bills->where('status', 'PAID');
        $totalRevenue = $paidBills->sum('total_amount');
        $totalTransactions = $paidBills->count();
        $totalFnb = $kdsOrders->sum(fn($order) => $order->qty * ($order->menuItem->price ?? 0));
        
        $paymentBreakdown = $paidBills->groupBy('payment_method')->map(fn($group) => $group->sum('total_amount'));

        // 1. Data untuk Line Chart (Omzet Harian)
        $chartData = Bill::where('status', 'PAID')
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate)
            ->select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('SUM(total_amount) as total')
            )
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // 2. Data untuk Rekap Item Terjual
        $itemRecap = BillItem::whereHas('bill', function($q) use ($startDate, $endDate) {
                $q->where('status', 'PAID')
                  ->whereDate('created_at', '>=', $startDate)
                  ->whereDate('created_at', '<=', $endDate);
            })
            ->select('item_type', 'item_id', DB::raw('SUM(quantity) as total_qty'), DB::raw('SUM(subtotal) as total_revenue'))
            ->groupBy('item_type', 'item_id')
            ->get();

        return view('admin.transactions', compact(
            'bills', 'kdsOrders', 'startDate', 'endDate',
            'totalRevenue', 'totalTransactions', 'totalFnb', 'paymentBreakdown',
            'chartData', 'itemRecap'
        ));
    }
}