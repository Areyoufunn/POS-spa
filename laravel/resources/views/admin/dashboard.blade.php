@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="flex flex-col h-full bg-slate-50">
    
    <!-- HEADER -->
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
            <div class="text-right hidden sm:block">
                <p class="text-lg font-bold text-slate-900 leading-none">{{ now()->format('H:i:s') }}</p>
                <p class="text-[11px] font-medium text-slate-500 mt-1">{{ now()->translatedFormat('l, d M Y') }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">Logout</button>
            </form>
        </div>
    </header>

    <!-- NAVIGASI -->
    @include('admin.partials.nav')

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
        <div class="max-w-7xl mx-auto space-y-6">
            
            <div class="flex justify-between items-end">
                <div>
                    <h2 class="text-2xl font-black text-slate-900">Ringkasan Hari Ini</h2>
                    <p class="text-sm text-slate-500">Pantau performa operasional Spa secara real-time.</p>
                </div>
                <a href="{{ route('admin.transactions.index') }}" class="text-sm font-bold text-blue-600 hover:underline">Lihat Semua Transaksi &rarr;</a>
            </div>

            <!-- KARTU STATISTIK UTAMA (Hari Ini) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Omzet -->
                <div class="bg-gradient-to-br from-blue-600 to-blue-800 p-6 rounded-2xl shadow-lg text-white relative overflow-hidden">
                    <p class="text-xs font-bold text-blue-200 uppercase tracking-wider mb-1">Pendapatan Hari Ini</p>
                    <h3 class="text-3xl font-black">Rp {{ number_format($revenueToday, 0, ',', '.') }}</h3>
                    <p class="text-xs mt-2 text-blue-200">{{ $transactionsToday }} Transaksi Lunas</p>
                    <svg class="absolute right-0 bottom-0 w-24 h-24 text-white/10" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm1.41 16.09V20h-2.67v-1.93c-1.71-.36-3.16-1.46-3.27-3.4h1.96c.1 1.05.82 1.87 2.65 1.87 1.96 0 2.4-.98 2.4-1.59 0-.83-.44-1.61-2.67-2.14-2.48-.6-4.18-1.62-4.18-3.67 0-1.72 1.39-2.84 3.11-3.21V4h2.67v1.95c1.86.45 2.79 1.86 2.85 3.39H14.3c-.05-1.11-.64-1.87-2.22-1.87-1.5 0-2.4.68-2.4 1.64 0 .84.65 1.39 2.67 1.91s4.18 1.39 4.18 3.91c-.01 1.83-1.38 2.83-3.12 3.16z"/></svg>
                </div>

                <!-- Tamu Aktif -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Tamu / Locker Aktif</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $activeLockers }}</h3>
                    <p class="text-xs mt-2 text-slate-500">{{ $pendingBills }} Tagihan Belum Lunas</p>
                </div>

                <!-- Terapis Bekerja -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Terapis Bekerja</p>
                    <h3 class="text-3xl font-black text-slate-900">{{ $activeTherapists }} <span class="text-sm font-medium text-slate-400">/ {{ $totalTherapists }}</span></h3>
                    <p class="text-xs mt-2 text-slate-500">Total Terapis Terdaftar</p>
                </div>

                <!-- F&B Pending -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm relative overflow-hidden">
                    <p class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-1">Antrean F&B</p>
                    <h3 class="text-3xl font-black text-amber-600">{{ $pendingFnbs }}</h3>
                    <p class="text-xs mt-2 text-slate-500">Pesanan belum selesai di Bar</p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- KIRI: Transaksi Terakhir -->
                <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-slate-200 flex justify-between items-center">
                        <h3 class="font-bold text-slate-800">Transaksi Terakhir Hari Ini</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-slate-50 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                                    <th class="p-4">Waktu</th>
                                    <th class="p-4">Locker</th>
                                    <th class="p-4">Total</th>
                                    <th class="p-4">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($recentBills as $bill)
                                <tr class="border-b border-slate-100 hover:bg-slate-50 text-sm">
                                    <td class="p-4 text-slate-500">{{ $bill->created_at->format('H:i') }}</td>
                                    <td class="p-4 font-bold text-slate-800">#{{ $bill->wristband->locker_number ?? '-' }}</td>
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
                                <tr><td colspan="4" class="p-8 text-center text-slate-400 italic">Belum ada transaksi hari ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- KANAN: Data Master & Shortcuts -->
                <div class="space-y-6">
                    <!-- Shortcuts -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="font-bold text-slate-800 mb-4">Aksi Cepat</h3>
                        <div class="grid grid-cols-2 gap-3">
                            <a href="{{ route('admin.employees.index') }}" class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center hover:bg-slate-100 transition group">
                                <svg class="w-6 h-6 mx-auto text-blue-500 mb-1 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                                <span class="text-[10px] font-bold text-slate-700">Tambah Staf</span>
                            </a>
                            <a href="{{ route('admin.menus.index') }}" class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center hover:bg-slate-100 transition group">
                                <svg class="w-6 h-6 mx-auto text-emerald-500 mb-1 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                <span class="text-[10px] font-bold text-slate-700">Tambah Menu</span>
                            </a>
                            <a href="{{ route('admin.rooms.index') }}" class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center hover:bg-slate-100 transition group">
                                <svg class="w-6 h-6 mx-auto text-amber-500 mb-1 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                                <span class="text-[10px] font-bold text-slate-700">Tambah Kamar</span>
                            </a>
                            <a href="{{ route('admin.packages.index') }}" class="p-3 bg-slate-50 border border-slate-200 rounded-xl text-center hover:bg-slate-100 transition group">
                                <svg class="w-6 h-6 mx-auto text-purple-500 mb-1 group-hover:scale-110 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                <span class="text-[10px] font-bold text-slate-700">Tambah Paket</span>
                            </a>
                        </div>
                    </div>

                    <!-- Info Master Data -->
                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
                        <h3 class="font-bold text-slate-800 mb-4">Informasi Master Data</h3>
                        <ul class="space-y-3 text-sm">
                            <li class="flex justify-between items-center border-b border-slate-100 pb-2">
                                <span class="text-slate-500">Total Kamar</span>
                                <span class="font-bold text-slate-900">{{ $totalRooms }}</span>
                            </li>
                            <li class="flex justify-between items-center border-b border-slate-100 pb-2">
                                <span class="text-slate-500">Total Paket Treatment</span>
                                <span class="font-bold text-slate-900">{{ $totalPackages }}</span>
                            </li>
                            <li class="flex justify-between items-center border-b border-slate-100 pb-2">
                                <span class="text-slate-500">Total Akun Staf</span>
                                <span class="font-bold text-slate-900">{{ $totalUsers }}</span>
                            </li>
                            <li class="flex justify-between items-center">
                                <span class="text-slate-500">Total Terapis</span>
                                <span class="font-bold text-slate-900">{{ $totalTherapists }}</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </main>
</div>
@endsection