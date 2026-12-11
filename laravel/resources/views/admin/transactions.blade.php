@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="{ activeTab: 'rekap' }">
    
    <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 shrink-0 z-30">
        <div class="flex items-center gap-4">
            <div class="flex flex-col">
                <span class="text-lg font-extrabold tracking-wider text-slate-900 leading-none">ATMOSPHERE</span>
                <span class="text-[10px] font-semibold tracking-widest text-slate-500 uppercase mt-1">Reflexiology & Spa</span>
            </div>
            <div class="h-8 w-px bg-slate-300"></div>
            <h1 class="text-sm font-bold text-slate-700 uppercase tracking-wide text-blue-600">Admin Panel</h1>
        </div>
        <div class="flex items-center gap-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">Logout</button>
            </form>
        </div>
    </header>

    @include('admin.partials.nav')

    <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
        <div class="max-w-7xl mx-auto space-y-6">
            
            <!-- Filter & Quick Actions -->
            <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-wrap items-center justify-between gap-4">
                <form action="{{ route('admin.transactions.index') }}" method="GET" class="flex items-end gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Dari</label>
                        <input type="date" name="start_date" value="{{ $startDate }}" class="px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Sampai</label>
                        <input type="date" name="end_date" value="{{ $endDate }}" class="px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                    </div>
                    <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-lg text-sm font-bold transition">Filter</button>
                </form>

                <!-- Tombol Export (Sementara Belum Berfungsi) -->
                <button onclick="alert('Fitur Export Excel akan segera hadir di Tahap 2!')" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white rounded-lg text-sm font-bold shadow-sm transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Export Excel
                </button>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 p-6 rounded-2xl shadow-lg text-white">
                    <p class="text-xs font-bold text-blue-200 uppercase tracking-wider mb-1">Total Omzet (Lunas)</p>
                    <h3 class="text-3xl font-black">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
                    <p class="text-xs mt-2 text-blue-200">{{ $totalTransactions }} Transaksi Berhasil</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Pendapatan F&B</p>
                    <h3 class="text-3xl font-black text-amber-600">Rp {{ number_format($totalFnb, 0, ',', '.') }}</h3>
                    <p class="text-xs mt-2 text-slate-500">Dari {{ $kdsOrders->count() }} Pesanan Bar</p>
                </div>

                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-3">Metode Bayar</p>
                    <div class="space-y-1 text-sm">
                        @foreach($paymentBreakdown as $method => $amount)
                            <div class="flex justify-between items-center">
                                <span class="text-slate-600 font-semibold">{{ $method }}</span>
                                <span class="font-bold text-slate-900">Rp {{ number_format($amount, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                        @if($paymentBreakdown->isEmpty())
                            <p class="text-xs text-slate-400 italic">Belum ada data.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Line Chart -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                <h3 class="text-sm font-bold text-slate-800 mb-4">Grafik Tren Omzet Harian</h3>
                <div class="relative h-64 w-full">
                    <canvas id="revenueChart"></canvas>
                </div>
            </div>

            <!-- Tabel Tab (Rekap & Detail) -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <div class="flex border-b border-slate-200 bg-slate-50">
                    <button @click="activeTab = 'rekap'" :class="activeTab === 'rekap' ? 'border-b-2 border-blue-600 text-blue-600 bg-white' : 'text-slate-500 hover:text-slate-700'" class="px-6 py-4 text-sm font-bold transition w-1/2 text-center">Rekap Penjualan Item</button>
                    <button @click="activeTab = 'detail'" :class="activeTab === 'detail' ? 'border-b-2 border-blue-600 text-blue-600 bg-white' : 'text-slate-500 hover:text-slate-700'" class="px-6 py-4 text-sm font-bold transition w-1/2 text-center">Detail Transaksi</button>
                </div>

                <!-- TAB 1: REKAP ITEM -->
                <div x-show="activeTab === 'rekap'" class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                <th class="p-4">Tipe Item</th>
                                <th class="p-4">Nama Item</th>
                                <th class="p-4 text-center">Total Terjual (Qty)</th>
                                <th class="p-4 text-right">Total Pendapatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($itemRecap as $recap)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 text-sm">
                                    <td class="p-4">
                                        <span class="text-[10px] uppercase font-bold px-2 py-1 rounded border 
                                            {{ $recap->item_type === 'TREATMENT' ? 'bg-blue-50 text-blue-700 border-blue-200' : '' }}
                                            {{ $recap->item_type === 'FNB' ? 'bg-amber-50 text-amber-700 border-amber-200' : '' }}
                                            {{ $recap->item_type === 'OVERTIME' ? 'bg-purple-50 text-purple-700 border-purple-200' : '' }}">
                                            {{ $recap->item_type }}
                                        </span>
                                    </td>
                                    <td class="p-4 font-semibold text-slate-800">
                                        @if($recap->item_type === 'TREATMENT')
                                            {{ \App\Models\Package::find($recap->item_id)->name ?? 'Paket Dihapus' }}
                                        @elseif($recap->item_type === 'FNB')
                                            {{ \App\Models\MenuItem::find($recap->item_id)->name ?? 'Menu Dihapus' }}
                                        @else
                                            Item Overtime
                                        @endif
                                    </td>
                                    <td class="p-4 text-center font-bold text-slate-800">{{ $recap->total_qty }}x</td>
                                    <td class="p-4 text-right font-bold text-slate-800">Rp {{ number_format($recap->total_revenue, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="p-8 text-center text-slate-400 italic">Belum ada item terjual pada periode ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- TAB 2: DETAIL TRANSAKSI -->
                <div x-show="activeTab === 'detail'" style="display: none;" class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-600 uppercase tracking-wider">
                                <th class="p-4">Waktu</th>
                                <th class="p-4">No. Bill</th>
                                <th class="p-4">Locker</th>
                                <th class="p-4">Kasir</th>
                                <th class="p-4">Total</th>
                                <th class="p-4">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($bills as $bill)
                            <tr class="border-b border-slate-100 hover:bg-slate-50 text-sm">
                                <td class="p-4 text-slate-500 whitespace-nowrap">{{ $bill->created_at->format('d/m/y H:i') }}</td>
                                <td class="p-4 font-mono font-bold text-slate-800">{{ $bill->bill_number }}</td>
                                <td class="p-4 font-bold text-slate-800">#{{ $bill->wristband->locker_number ?? '-' }}</td>
                                <td class="p-4 text-slate-600">{{ $bill->cashier->name ?? 'System' }}</td>
                                <td class="p-4 font-bold text-slate-800">Rp {{ number_format($bill->total_amount, 0, ',', '.') }}</td>
                                <td class="p-4">
                                    <span class="text-[10px] uppercase font-bold px-2 py-1 rounded border 
                                        @if($bill->status === 'PAID') bg-emerald-50 text-emerald-700 border-emerald-200
                                        @elseif($bill->status === 'PENDING') bg-amber-50 text-amber-700 border-amber-200
                                        @else bg-rose-50 text-rose-700 border-rose-200 @endif">
                                        {{ $bill->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="p-8 text-center text-slate-400 italic">Tidak ada transaksi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>
</div>
@endsection

@push('scripts')
<!-- Import Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // Data dari Laravel
    const chartDates = {!! json_encode($chartData->pluck('date')) !!};
    const chartTotals = {!! json_encode($chartData->pluck('total')) !!};

    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('revenueChart').getContext('2d');
        
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: chartDates,
                datasets: [{
                    label: 'Omzet Harian (Rp)',
                    data: chartTotals,
                    borderColor: '#2563EB', // Biru Tailwind
                    backgroundColor: 'rgba(37, 99, 235, 0.1)',
                    borderWidth: 3,
                    pointBackgroundColor: '#1E40AF',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.4, // Membuat garis melengkung seperti trading
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(context.parsed.y);
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                            }
                        },
                        grid: { borderDash: [5, 5] }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    });
</script>
@endpush