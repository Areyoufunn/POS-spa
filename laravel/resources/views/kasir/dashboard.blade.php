@extends('layouts.app')

@section('title', 'POS Kasir')

@section('content')
<div class="flex flex-col h-full" x-data="posApp()" x-init="init()">
    
    <!-- ================= HEADER ================= -->
    <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 shrink-0 z-30">
        <div class="flex items-center gap-4">
            <div class="flex flex-col">
                <span class="text-lg font-extrabold tracking-wider text-slate-900 leading-none">ATMOSPHERE</span>
                <span class="text-[10px] font-semibold tracking-widest text-slate-500 uppercase mt-1">Reflexiology & Spa</span>
            </div>
            <div class="h-8 w-px bg-slate-300"></div>
            <h1 class="text-sm font-bold text-slate-700 uppercase tracking-wide">POS Kasir</h1>
            <div class="hidden md:flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-700 rounded-full text-xs font-semibold border border-emerald-200">
                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                Sistem Aktif
            </div>
        </div>

        <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block">
                <p class="text-lg font-bold text-slate-900 leading-none" x-text="currentTime"></p>
                <p class="text-[11px] font-medium text-slate-500 mt-1" x-text="currentDate"></p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-bold text-slate-600 border border-slate-300 rounded-lg hover:bg-red-50 hover:text-red-600 transition cursor-pointer">
                    Kunci / Logout
                </button>
            </form>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex flex-1 overflow-hidden relative">
        
        <!-- KIRI: Grid Locker -->
        <div class="flex-1 flex flex-col overflow-hidden bg-slate-50 p-4 sm:p-6">
            <!-- Filter Bar -->
            <div class="flex items-center gap-2 mb-4 shrink-0">
                <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'" class="px-4 py-2 rounded-lg text-sm font-bold transition">Semua</button>
                <button @click="activeTab = 'occupied'" :class="activeTab === 'occupied' ? 'bg-rose-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'" class="px-4 py-2 rounded-lg text-sm font-bold transition">Terisi</button>
                <button @click="activeTab = 'empty'" :class="activeTab === 'empty' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'" class="px-4 py-2 rounded-lg text-sm font-bold transition">Kosong</button>
                <div class="w-full sm:w-64 relative ml-auto">
                    <input type="text" x-model="lockerSearchQuery" placeholder="Cari locker..." class="w-full pl-3 pr-4 py-2 bg-white border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <!-- Grid Area -->
            <div class="flex-1 overflow-y-auto pr-2">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-3 pb-4">
                    <template x-for="locker in filteredLockers" :key="locker.wristband_id">
                        <div @click="selectLocker(locker)" class="bg-white rounded-xl border p-3 cursor-pointer transition-all duration-150 relative overflow-hidden flex flex-col justify-between group h-[110px]"
                            :class="[
                                selectedLocker?.wristband_id === locker.wristband_id ? 'border-blue-500 ring-2 ring-blue-200 shadow-md' : 'border-slate-200 hover:border-slate-300 hover:shadow-sm',
                                locker.indicator_color === 'YELLOW_BLINK' ? 'animate-pulse bg-amber-50 border-amber-400' : ''
                            ]">
                            
                            <!-- Indikator Warna Kiri -->
                            <div class="absolute left-0 top-0 bottom-0 w-1"
                                :class="{
                                    'bg-emerald-500': locker.indicator_color === 'GREEN',
                                    'bg-rose-500': locker.indicator_color === 'RED',
                                    'bg-amber-400 animate-pulse': locker.indicator_color === 'YELLOW_BLINK',
                                    'bg-indigo-500': locker.locker_number == 555,
                                    'bg-orange-400': locker.locker_number == 888
                                }"></div>

                            <!-- Header Card -->
                            <div class="flex justify-between items-start pl-1.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-slate-900 text-sm font-mono" x-text="`#${locker.locker_number}`"></span>
                                    
                                    <!-- BADGE MEMBER -->
                                    <template x-if="locker.is_member">
                                        <span class="bg-amber-100 text-amber-700 text-[8px] font-extrabold px-1.5 py-0.5 rounded border border-amber-300">M</span>
                                    </template>
                                </div>
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded border uppercase" x-text="locker.status === 'AVAILABLE' ? 'Ready' : 'Terisi'"></span>
                            </div>

                            <!-- Body Card -->
                            <div class="pl-1.5 mt-1 flex-1 flex flex-col justify-end">
                                <template x-if="locker.session">
                                    <div>
                                        <!-- Nama Tamu (Warna beda jika member) -->
                                        <p class="text-[11px] font-bold truncate" 
                                           :class="locker.is_member ? 'text-amber-600' : 'text-slate-800'" 
                                           x-text="locker.member_name"></p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="locker.session.therapist"></p>
                                    </div>
                                </template>
                                <template x-if="!locker.session">
                                    <p class="text-[11px] text-slate-400 italic">Tersedia</p>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- KANAN: Sidebar Aksi -->
        <div class="w-[380px] bg-white border-l border-slate-200 flex flex-col shrink-0 z-20 shadow-[-4px_0_15px_-3px_rgba(0,0,0,0.05)]">
            <!-- Input RFID -->
            <div class="p-4 border-b border-slate-100 bg-slate-50">
                <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-wide mb-1">Scan Gelang RFID (F1)</label>
                <div class="relative">
                    <input type="text" x-model="rfidInput" x-on:keydown.enter.prevent="triggerScan()" placeholder="Ketik ID (Contoh: RFID-001)..." 
                           class="w-full pl-3 pr-10 py-2.5 bg-white border-2 border-blue-500 rounded-lg text-sm font-mono focus:outline-none focus:ring-4 focus:ring-blue-500/20 transition">
                    <div class="absolute right-3 top-1/2 -translate-y-1/2 text-blue-500 font-bold text-[10px] bg-blue-100 px-2 py-1 rounded">ENTER</div>
                </div>
            </div>

            <!-- Info Locker -->
            <div class="p-4 flex-1 overflow-y-auto">
                <template x-if="selectedLocker">
                    <div class="animate-fade-in">
                        <h2 class="text-xl font-bold text-slate-900 font-mono mb-3" x-text="`#${selectedLocker.locker_number}`"></h2>
                        
                        <div class="bg-slate-900 rounded-xl p-4 text-white shadow-lg relative overflow-hidden">
                            <div class="relative z-10">
                                <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Status</p>
                                <h3 class="font-bold text-lg text-white" x-text="selectedLocker.status"></h3>
                                
                                <div class="space-y-1.5 text-xs mt-3 pt-3 border-t border-slate-700/50">
                                    <!-- TIPE TAMU -->
                                    <div class="flex justify-between text-slate-300 mb-2">
                                        <span>Tipe Tamu</span>
                                        <span class="font-bold" 
                                              :class="selectedLocker.is_member ? 'text-amber-400' : 'text-white'" 
                                              x-text="selectedLocker.is_member ? 'Member' : 'Walk-In'"></span>
                                    </div>

                                    <!-- NAMA TAMU -->
                                    <div class="flex justify-between text-slate-300 mb-2">
                                        <span>Nama</span>
                                        <span class="font-semibold text-white text-right truncate max-w-[150px]" x-text="selectedLocker.member_name"></span>
                                    </div>

                                    <div class="flex justify-between text-slate-300">
                                        <span>Terapis</span>
                                        <span class="font-semibold text-white" x-text="selectedLocker.session?.therapist || '-'"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-300">
                                        <span>Paket</span>
                                        <span class="font-semibold text-white" x-text="selectedLocker.session?.package || '-'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                <template x-if="!selectedLocker">
                    <div class="h-full flex flex-col items-center justify-center text-slate-400 text-sm italic">
                        <p>Pilih locker untuk melihat detail</p>
                    </div>
                </template>
            </div>

            <!-- Action Buttons -->
            <div class="p-4 border-t border-slate-200 bg-white">
                <div class="grid grid-cols-2 gap-2 mb-2">
                    <button @click="openCheckInModal()" class="py-2.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition flex items-center justify-center gap-1.5">
                        Check In <span class="text-[9px] opacity-70 font-mono">F1</span>
                    </button>
                    <button @click="openMemberModal()" class="py-2.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 border border-blue-200 font-bold text-xs transition flex items-center justify-center gap-1.5">
                        Member <span class="text-[9px] opacity-50 font-mono">F2</span>
                    </button>
                </div>

                <div class="grid grid-cols-2 gap-2 mb-2">
                    <!-- TOMBOL MERGE BILL -->
                    <button @click="openMergeModal()" class="py-2.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold text-xs transition flex items-center justify-center gap-1.5">
                        Gabung Bill <span class="text-[9px] opacity-50 font-mono">F4</span>
                    </button>
                    <!-- TOMBOL SPLIT BILL -->
                    <button @click="openSplitModal()" class="py-2.5 rounded-lg bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-bold text-xs transition flex items-center justify-center gap-1.5">
                        Split Bill <span class="text-[9px] opacity-50 font-mono">F5</span>
                    </button>
                </div>

                <div class="mb-3">
                    <!-- Ganti alert dengan openVoidModal() -->
                    <button @click="openVoidModal()" class="w-full py-2.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-600 font-bold text-xs border border-red-200 transition flex items-center justify-center gap-1.5">
                        Batal Locker <span class="text-[9px] opacity-50 font-mono">F3</span>
                    </button>
                </div>

                <!-- TOMBOL CHECKOUT -->
                <button id="btn-checkout" @click="openCheckoutModal()" class="w-full py-3.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-md transition flex flex-col items-center justify-center mb-2">
                    <span>REVIEW BILL & CHECKOUT</span>
                    <span class="text-[9px] font-normal opacity-80 mt-0.5">F8 • Verifikasi rincian sebelum konfirmasi bayar</span>
                </button>

                <div class="grid grid-cols-2 gap-2">
                    <button @click="alert('Membuka Rincian Item...')" class="py-2 rounded-lg bg-slate-100 border border-slate-300 hover:bg-slate-200 text-slate-600 font-semibold text-[10px] transition">Review Item F7</button>
                    <button @click="alert('Reprint Struk Terakhir...')" class="py-2 rounded-lg bg-slate-100 border border-slate-300 hover:bg-slate-200 text-slate-600 font-semibold text-[10px] transition">Reprint Struk</button>
                </div>
            </div>
        </div>

        <!-- ================= MODAL CHECK-IN KASIR ================= -->
        <div x-show="isCheckInModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
            <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isCheckInModalOpen = false">
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Registrasi Gelang (Check-In)</h2>
                        <p class="text-xs text-slate-500">Kasir hanya mendaftarkan gelang. Assign Kamar dilakukan oleh FO.</p>
                    </div>
                    <button @click="isCheckInModalOpen = false" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-6 space-y-5">
                    <!-- Tab Navigation -->
                    <div class="flex border-b border-slate-200 mb-4">
                        <button @click="checkInTab = 'walkin'" :class="checkInTab === 'walkin' ? 'border-b-2 border-emerald-500 text-emerald-600' : 'text-slate-500'" class="px-4 py-2 text-sm font-bold flex-1 text-center transition">Walk-In (Gelang Baru)</button>
                        <button @click="checkInTab = 'booking'; fetchTodayBookings()" :class="checkInTab === 'booking' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-slate-500'" class="px-4 py-2 text-sm font-bold flex-1 text-center transition">Dari Booking</button>
                    </div>

                    <!-- TAB 1: WALK-IN -->
                    <div x-show="checkInTab === 'walkin'" class="space-y-5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">ID Gelang RFID</label>
                            <div class="relative">
                                <input type="text" x-model="tempWristband" @keydown.enter.prevent="addToBatch()" x-ref="inputWristband" placeholder="Ketik ID (Contoh: RFID-001) lalu Enter..." 
                                       class="w-full pl-10 pr-4 py-3 border-2 border-emerald-400 rounded-lg text-sm font-mono focus:outline-none focus:ring-4 focus:ring-emerald-500/20 bg-emerald-50/50 transition">
                            </div>
                        </div>
                        <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 min-h-[120px]">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="text-xs font-bold text-slate-700 uppercase">Daftar Gelang Siap Aktif (<span x-text="batchWristbands.length"></span>)</h4>
                            </div>
                            <template x-if="batchWristbands.length === 0">
                                <p class="text-xs text-slate-400 italic text-center py-4">Belum ada gelang di-scan.</p>
                            </template>
                            <div class="flex flex-wrap gap-2">
                                <template x-for="(band, index) in batchWristbands" :key="index">
                                    <div class="flex items-center gap-2 bg-white border border-slate-300 px-3 py-1.5 rounded-lg shadow-sm">
                                        <span class="font-mono text-sm font-bold text-slate-800" x-text="band"></span>
                                        <button @click="batchWristbands.splice(index, 1)" class="text-slate-400 hover:text-red-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- TAB 2: DARI BOOKING -->
                    <div x-show="checkInTab === 'booking'" class="space-y-4" style="display: none;">
                        
                        <!-- List Booking -->
                        <div class="max-h-40 overflow-y-auto space-y-2 border border-slate-200 p-2 rounded-lg bg-slate-50">
                            <template x-if="todayBookings.length === 0">
                                <p class="text-xs text-center text-slate-400 py-4">Tidak ada jadwal booking hari ini.</p>
                            </template>
                            <template x-for="b in todayBookings" :key="b.id">
                                <div @click="selectBooking(b)" class="p-3 bg-white border border-slate-200 rounded-lg cursor-pointer hover:border-blue-400 transition"
                                     :class="selectedBooking?.id === b.id ? 'ring-2 ring-blue-200 border-blue-500' : ''">
                                    <div class="flex justify-between items-center">
                                        <p class="font-bold text-sm text-slate-800" x-text="b.customer_name"></p>
                                        <span class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded" x-text="b.pax + ' Pax'"></span>
                                    </div>
                                    <p class="text-[11px] text-slate-500 mt-1">
                                        <span x-text="b.booking_time"></span> | <span x-text="b.package?.name"></span>
                                    </p>
                                </div>
                            </template>
                        </div>

                        <!-- Area Scan Gelang (Muncul jika booking dipilih) -->
                        <div x-show="selectedBooking" class="p-4 bg-blue-50 border border-blue-200 rounded-xl mt-2 space-y-3">
                            
                            <div class="flex justify-between items-center mb-1">
                                <label class="block text-xs font-bold text-blue-800">
                                    Scan Gelang (<span x-text="scannedWristbandsForBooking.length"></span> / <span x-text="selectedBooking?.pax"></span>)
                                </label>
                                <button @click="scannedWristbandsForBooking = []" class="text-[10px] text-red-500 hover:underline" x-show="scannedWristbandsForBooking.length > 0">Hapus Semua</button>
                            </div>

                            <!-- Input Scan -->
                            <input type="text" x-model="bookingWristbandCode" @keydown.enter.prevent="addWristbandToBooking()" x-ref="inputBookingWristband"
                                   placeholder="Ketik ID Gelang lalu Enter..." class="w-full px-3 py-2 border border-blue-300 rounded-lg text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:outline-none" :disabled="scannedWristbandsForBooking.length >= selectedBooking?.pax">
                            
                            <!-- List Gelang Ter-scan -->
                            <div class="flex flex-wrap gap-2">
                                <template x-for="(code, index) in scannedWristbandsForBooking" :key="index">
                                    <div class="flex items-center gap-2 bg-white border border-slate-300 px-3 py-1.5 rounded-lg shadow-sm">
                                        <span class="font-mono text-sm font-bold text-slate-800" x-text="code"></span>
                                        <button @click="scannedWristbandsForBooking.splice(index, 1)" class="text-slate-400 hover:text-red-500">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <p class="text-[10px] text-blue-600 italic" x-show="scannedWristbandsForBooking.length >= selectedBooking?.pax">
                                Semua gelang sudah di-scan. Silakan klik Proses.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-between items-center">
                    <p class="text-[11px] text-slate-500 italic">*Nama & Kategori diisi oleh FO</p>
                    <div class="flex gap-3">
                        <button @click="isCheckInModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                        
                        <!-- Tombol Proses Walk-in -->
                        <button x-show="checkInTab === 'walkin'" @click="processBatchCheckIn()" :disabled="batchWristbands.length === 0" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">
                            Aktifkan Semua (<span x-text="batchWristbands.length"></span>)
                        </button>

                        <!-- Tombol Proses Booking -->
                        <button x-show="checkInTab === 'booking'" @click="processCheckInBooking()" :disabled="scannedWristbandsForBooking.length === 0 || scannedWristbandsForBooking.length !== selectedBooking?.pax" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">
                            Proses Booking
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODAL MEMBER ================= -->
        <div x-show="isMemberModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
            <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isMemberModalOpen = false">
                
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Member Management</h2>
                        <p class="text-xs text-slate-500">Menerapkan ke Locker #<span x-text="selectedLocker?.locker_number"></span></p>
                    </div>
                    <button @click="isMemberModalOpen = false" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-6">
                    <!-- STATE 1: FORM PENCARIAN / DAFTAR BARU -->
                    <div x-show="!isVerifyingFingerprint">
                        <div class="flex border-b border-slate-200 mb-4">
                            <button @click="memberTab = 'search'" :class="memberTab === 'search' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-slate-500'" class="px-4 py-2 text-sm font-bold flex-1 text-center transition">Cari Member</button>
                            <button @click="memberTab = 'new'" :class="memberTab === 'new' ? 'border-b-2 border-blue-500 text-blue-600' : 'text-slate-500'" class="px-4 py-2 text-sm font-bold flex-1 text-center transition">Daftar Baru</button>
                        </div>

                        <!-- TAB CARI MEMBER -->
                        <div x-show="memberTab === 'search'" class="space-y-3">
                            <input type="text" x-model="memberSearchQuery" @input.debounce.300ms="searchMember()" x-ref="memberSearchInput" placeholder="Ketik No. Member atau Nama..." class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            
                            <div class="space-y-2 max-h-48 overflow-y-auto">
                                <template x-for="m in searchResults" :key="m.id">
                                    <div class="p-3 border border-slate-200 rounded-lg flex justify-between items-center bg-slate-50 hover:bg-blue-50 transition cursor-pointer" @click="selectMember(m)">
                                        <div>
                                            <p class="font-bold text-sm text-slate-900" x-text="m.name"></p>
                                            <p class="text-xs text-slate-500 font-mono" x-text="m.member_number"></p>
                                        </div>
                                        <button class="text-xs font-bold text-blue-600">Pilih</button>
                                    </div>
                                </template>
                                <p x-show="searchResults.length === 0 && memberSearchQuery !== ''" class="text-xs text-center text-slate-400 py-2">Member tidak ditemukan.</p>
                            </div>
                        </div>

                        <!-- TAB DAFTAR BARU -->
                        <div x-show="memberTab === 'new'" class="space-y-3">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
                                <input type="text" x-model="newMember.name" placeholder="Nama Member" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">No. HP</label>
                                <input type="text" x-model="newMember.phone" placeholder="08xxxxxx" class="w-full px-4 py-2 border border-slate-300 rounded-lg text-sm">
                            </div>
                            <button @click="registerNewMember()" class="w-full py-2 bg-slate-900 text-white rounded-lg font-bold text-sm shadow-sm hover:bg-slate-800 transition">Simpan & Lanjut Verifikasi</button>
                        </div>
                    </div>

                    <!-- STATE 2: SIMULASI FINGERPRINT -->
                    <div x-show="isVerifyingFingerprint" class="flex flex-col items-center justify-center py-6 text-center" style="display: none;">
                        <div class="w-24 h-24 rounded-full border-4 border-dashed border-blue-400 flex items-center justify-center mb-4 relative overflow-hidden"
                             :class="{'animate-pulse border-solid': fingerprintStatus === 'scanning', 'border-emerald-500 border-solid': fingerprintStatus === 'success'}">
                            <svg class="w-12 h-12" :class="fingerprintStatus === 'success' ? 'text-emerald-500' : 'text-blue-500'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path>
                            </svg>
                        </div>
                        
                        <h3 class="text-lg font-bold text-slate-900 mb-1" x-text="fingerprintStatus === 'scanning' ? 'Menunggu Sidik Jari...' : 'Verifikasi Berhasil!'"></h3>
                        <p class="text-xs text-slate-500 mb-4" x-text="fingerprintStatus === 'scanning' ? 'Silakan tempelkan jari pada Mesin HID 5200' : 'Member ' + selectedMemberData?.name + ' telah diverifikasi.'"></p>

                        <div class="w-48 h-2 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full bg-blue-500 transition-all duration-300" :class="{'w-full': fingerprintStatus === 'success', 'w-1/2': fingerprintStatus === 'scanning'}" style="width: 0%;"></div>
                        </div>
                    </div>

                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3" x-show="!isVerifyingFingerprint">
                    <button @click="isMemberModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                </div>
            </div>
        </div>

        <!-- ================= MODAL CHECKOUT (PAYMENT HUB) ================= -->
        <div x-show="isCheckoutModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
            <div class="bg-white w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="isCheckoutModalOpen = false">
                
                <!-- Header -->
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Review Bill & Checkout</h2>
                        <p class="text-sm text-slate-500">Locker #<span x-text="checkoutData?.locker_number"></span> - <span x-text="checkoutData?.customer_name"></span></p>
                    </div>
                    <button @click="isCheckoutModalOpen = false" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="flex flex-1 overflow-hidden">
                    <!-- Panel Kiri: Rincian Tagihan -->
                    <div class="flex-1 bg-white p-6 border-r border-slate-200 overflow-y-auto">
                        <h3 class="font-bold text-slate-800 mb-4 border-b pb-2">Rincian Tagihan</h3>
                        
                        <!-- List Item -->
                        <div class="space-y-3 mb-6">
                            <!-- Item Induk -->
                            <p class="text-[10px] font-bold text-slate-400 uppercase">Locker #<span x-text="checkoutData?.locker_number"></span> (Induk)</p>
                            <template x-for="item in checkoutData?.items" :key="item.id">
                                <div class="flex justify-between text-sm">
                                    <span class="text-slate-600" x-text="item.name"></span>
                                    <span class="font-semibold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(item.price)"></span>
                                </div>
                            </template>
                            
                            <!-- Dummy jika kosong -->
                            <template x-if="!checkoutData?.items || checkoutData?.items.length === 0">
                                <div class="flex justify-between text-sm text-slate-400 italic">
                                    <span>Tidak ada item</span>
                                    <span>Rp 0</span>
                                </div>
                            </template>
                        </div>

                        <!-- Item Anak (Jika ada) -->
                        <template x-if="checkoutData?.children && checkoutData.children.length > 0">
                            <div class="mb-6 bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <p class="text-[10px] font-bold text-emerald-600 uppercase mb-3 border-b border-slate-200 pb-2">Tagihan Locker Gabungan (Anak)</p>
                                <template x-for="child in checkoutData.children" :key="child.id">
                                    <div class="mb-3">
                                        <p class="text-xs font-bold text-slate-800">Locker #<span x-text="child.locker_number"></span></p>
                                        <div class="space-y-1 mt-1">
                                            <template x-for="cItem in child.items" :key="cItem.id">
                                                <div class="flex justify-between text-sm">
                                                    <span class="text-slate-500 text-xs" x-text="cItem.name"></span>
                                                    <span class="font-semibold text-slate-700" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(cItem.price)"></span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </template>

                        <!-- Summary -->
                        <div class="space-y-2 pt-4 border-t border-slate-200 text-sm">
                            <div class="flex justify-between text-slate-600">
                                <span>Subtotal</span>
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(checkoutData?.subtotal || 0)"></span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Pajak / Service (10%)</span>
                                <span x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(checkoutData?.tax || 0)"></span>
                            </div>
                        </div>
                        
                        <div class="mt-4 bg-blue-50 p-4 rounded-xl border border-blue-200 flex justify-between items-center">
                            <span class="font-bold text-blue-900 text-lg">Grand Total</span>
                            <span class="font-black text-2xl text-blue-700" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(checkoutData?.total_amount || 0)"></span>
                        </div>
                    </div>

                    <!-- Panel Kanan: Pembayaran -->
                    <div class="w-[400px] bg-slate-50 p-6 flex flex-col shrink-0">
                        <h3 class="font-bold text-slate-800 mb-4 border-b border-slate-300 pb-2">Metode Pembayaran</h3>
                        
                        <!-- Pilihan Metode -->
                        <div class="grid grid-cols-2 gap-2 mb-6">
                            <template x-for="method in ['CASH', 'QRIS', 'DEBIT', 'TRANSFER']">
                                <button @click="paymentMethod = method" 
                                        :class="paymentMethod === method ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-100'"
                                        class="py-2 rounded-lg border font-bold text-sm transition"
                                        x-text="method">
                                </button>
                            </template>
                        </div>

                        <!-- Input Jumlah Bayar (Hanya jika CASH) -->
                        <div x-show="paymentMethod === 'CASH'" class="mb-4">
                            <label class="block text-xs font-bold text-slate-700 mb-1">Uang Diterima (Rp)</label>
                            <input type="number" x-model.number="amountPaid" @input="calculateChange()" 
                                   class="w-full px-4 py-3 border border-slate-300 rounded-lg text-lg font-bold focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>

                        <div class="mt-auto space-y-4">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-600">Kembalian</span>
                                <span class="font-bold text-emerald-600" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(changeAmount)"></span>
                            </div>
                            
                            <button id="btn-pay-submit" @click="processPayment()" class="w-full py-4 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg transition">
                                PROSES PEMBAYARAN (F8)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= MODAL MERGE BILL (GABUNG TAGIHAN) ================= -->
        <div x-show="isMergeModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
            <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="isMergeModalOpen = false">
                
                <!-- Header -->
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">Gabung Bill (Merge)</h2>
                        <p class="text-sm text-slate-500">Pilih satu Induk (P) dan beberapa Anak (C).</p>
                    </div>
                    <button @click="isMergeModalOpen = false" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-6 flex-1 overflow-y-auto bg-slate-50 space-y-4">
                    <template x-if="pendingBills.length === 0">
                        <div class="text-center py-10 text-slate-400 italic">Belum ada tagihan aktif untuk digabung.</div>
                    </template>

                    <div class="space-y-2">
                        <template x-for="bill in pendingBills" :key="bill.id">
                            <div class="bg-white border border-slate-200 rounded-xl p-4 flex items-center justify-between shadow-sm">
                                <div class="flex items-center gap-4">
                                    <!-- Radio Induk -->
                                    <div>
                                        <input type="radio" :id="'parent_' + bill.id" name="parent_bill" :value="bill.id" x-model="parentBillId" class="w-5 h-5 text-blue-600 focus:ring-blue-500 border-gray-300">
                                        <label :for="'parent_' + bill.id" class="ml-1 text-xs font-bold text-blue-700 uppercase cursor-pointer">Induk (P)</label>
                                    </div>
                                    
                                    <!-- Info Locker -->
                                    <div class="border-l border-slate-200 pl-4">
                                        <p class="font-bold text-slate-900 text-lg font-mono" x-text="'#' + bill.wristband.locker_number"></p>
                                        <p class="text-xs text-slate-500" x-text="bill.customer_name || 'Walk-In Guest'"></p>
                                    </div>
                                </div>

                                <div class="flex flex-col items-end gap-1">
                                    <!-- Checkbox Anak -->
                                    <div class="flex items-center gap-2">
                                        <label :for="'child_' + bill.id" class="text-xs font-bold text-slate-600 uppercase cursor-pointer">Jadikan Anak (C)</label>
                                        <input type="checkbox" :id="'child_' + bill.id" :value="bill.id" @change="toggleChild(bill.id)" :disabled="parentBillId === bill.id" class="w-5 h-5 text-emerald-600 focus:ring-emerald-500 border-gray-300 rounded cursor-pointer disabled:opacity-30">
                                    </div>
                                    <p class="text-sm font-bold text-slate-800" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(bill.total_amount)"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-between items-center shrink-0">
                    <div class="text-sm font-bold text-slate-700">
                        <span class="text-blue-600" x-text="pendingBills.find(b => b.id === parentBillId)?.wristband?.locker_number || '-'"></span> (Induk) 
                        ← 
                        <span class="text-emerald-600" x-text="childBillIds.length + ' Locker'"></span> (Anak)
                    </div>
                    <div class="flex gap-3">
                        <button @click="isMergeModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                        <button id="btn-merge-submit" @click="submitMerge()" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-bold shadow-sm transition">PROSES GABUNG BILL</button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- ================= MODAL VOID / BATAL LOCKER ================= -->
        <div x-show="isVoidModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
            <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isVoidModalOpen = false">
                
                <!-- Header (Merah sebagai indikator bahaya) -->
                <div class="px-6 py-4 bg-red-50 border-b border-red-200 flex justify-between items-center shrink-0">
                    <div>
                        <h2 class="text-lg font-bold text-red-700">Otorisasi Pembatalan (Void)</h2>
                        <p class="text-xs text-red-600">Locker #<span x-text="selectedLocker?.locker_number"></span> - <span x-text="selectedLocker?.member_name"></span></p>
                    </div>
                    <button @click="isVoidModalOpen = false" class="text-red-400 hover:text-red-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Content -->
                <div class="p-6 space-y-4">
                    <div class="bg-red-50 border border-red-200 p-3 rounded-lg text-sm text-red-800">
                        <strong>Perhatian!</strong> Tindakan ini akan membatalkan tagihan, membebaskan kamar, dan mengembalikan terapis ke status Standby. Tindakan ini akan dicatat dalam sistem.
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Alasan Pembatalan (Wajib)</label>
                        <select x-model="voidReason" class="w-full px-4 py-3 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 focus:outline-none bg-white">
                            <option value="">-- Pilih Alasan --</option>
                            <option value="Salah Input / Human Error">Salah Input / Human Error</option>
                            <option value="Tamu Membatalkan Pesanan">Tamu Membatalkan Pesanan</option>
                            <option value="Double Input / System Error">Double Input / System Error</option>
                            <option value="Tamu Meninggalkan Lokasi">Tamu Meninggalkan Lokasi</option>
                        </select>
                    </div>

                    <!-- Simulasi Fingerprint Manager -->
                    <div class="border border-dashed border-slate-300 rounded-xl p-4 flex flex-col items-center justify-center bg-slate-50 text-center">
                        <svg class="w-8 h-8 text-slate-400 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"></path></svg>
                        <p class="text-xs font-bold text-slate-600">Verifikasi Manager (Opsional)</p>
                        <p class="text-[10px] text-slate-400 mt-1">Di sistem produksi, Anda harus menempelkan sidik jari Manager di sini.</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 shrink-0">
                    <button @click="isVoidModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                    <button id="btn-void-submit" @click="processVoid()" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white text-sm font-bold shadow-sm transition">KONFIRMASI BATALKAN</button>
                </div>
            </div>
        </div>

        <!-- ================= MODAL SPLIT BILL ================= -->
        <div x-show="isSplitModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
            <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isSplitModalOpen = false">
                
                <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">Split Bill</h2>
                        <p class="text-xs text-slate-500">Locker #<span x-text="selectedLocker?.locker_number"></span> - Total: <span class="font-bold text-blue-600" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(splitTotalAmount)"></span></p>
                    </div>
                    <button @click="isSplitModalOpen = false" class="text-slate-400 hover:text-slate-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <div class="p-6 space-y-4 flex-1 overflow-y-auto">
                    <div class="bg-blue-50 border border-blue-200 p-3 rounded-lg text-xs text-blue-800 mb-2">
                        Bagi pembayaran ke beberapa metode. Pastikan total pembayaran sesuai dengan Grand Total.
                    </div>

                    <div class="space-y-3">
                        <template x-for="(pay, index) in splitPayments" :key="index">
                            <div class="flex items-center gap-3 bg-slate-50 p-3 rounded-lg border border-slate-200">
                                <div class="flex-1">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Metode</label>
                                    <select x-model="pay.method" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm focus:ring-blue-500 bg-white">
                                        <option value="CASH">CASH</option>
                                        <option value="QRIS">QRIS</option>
                                        <option value="DEBIT">DEBIT</option>
                                        <option value="TRANSFER">TRANSFER</option>
                                    </select>
                                </div>
                                <div class="flex-1">
                                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Nominal (Rp)</label>
                                    <input type="number" x-model.number="pay.amount" @input="calculateSplitChange()" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm font-bold focus:ring-blue-500">
                                </div>
                                <div class="pt-4">
                                    <button @click="removeSplitPayment(index)" class="text-red-400 hover:text-red-600 p-2 bg-white rounded shadow-sm border border-slate-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button @click="addSplitPayment()" class="w-full py-2 border-2 border-dashed border-slate-300 rounded-lg text-sm font-bold text-slate-500 hover:bg-slate-50 transition">
                        + Tambah Metode Pembayaran
                    </button>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 shrink-0">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-bold text-slate-600">Total Dibayar:</span>
                        <span class="text-lg font-black text-slate-900" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(splitTotalPaid)"></span>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm font-bold text-slate-600" x-text="splitChange < 0 ? 'Kurang:' : 'Kembalian:'"></span>
                        <span class="text-lg font-black" :class="splitChange < 0 ? 'text-rose-600' : 'text-emerald-600'" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(Math.abs(splitChange))"></span>
                    </div>
                    <div class="flex gap-3">
                        <button @click="isSplitModalOpen = false" class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                        <button id="btn-split-submit" @click="submitSplitPayment()" class="flex-[2] py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">PROSES SPLIT BILL</button>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>
@endsection

@push('scripts')
<script>
function posApp() {
    return {
        // ==========================================
        // STATE DATA & UI
        // ==========================================
        lockers: [],
        rooms: [],
        selectedLocker: null,
        activeTab: 'all',
        lockerSearchQuery: '', 
        rfidInput: '',
        currentTime: '',
        currentDate: '',

        // ==========================================
        // STATE CHECK-IN (F1)
        // ==========================================
        isCheckInModalOpen: false,
        checkInTab: 'walkin',
        tempWristband: '',
        batchWristbands: [],

        // State Booking Check-In
        todayBookings: [],
        selectedBooking: null,
        bookingWristbandCode: '',
        scannedWristbandsForBooking: [],

        // ==========================================
        // STATE MEMBER & FINGERPRINT (F2)
        // ==========================================
        isMemberModalOpen: false,
        memberTab: 'search',
        memberSearchQuery: '',
        searchResults: [],
        newMember: { name: '', phone: '' },
        
        selectedMemberData: null,
        isVerifyingFingerprint: false,
        fingerprintStatus: 'idle',

        // ==========================================
        // STATE CHECKOUT & PEMBAYARAN
        // ==========================================
        isCheckoutModalOpen: false,
        checkoutData: null,
        paymentMethod: 'CASH',
        amountPaid: 0,
        changeAmount: 0,

        // ==========================================
        // STATE MERGE BILL (GABUNG TAGIHAN)
        // ==========================================
        isMergeModalOpen: false,
        pendingBills: [],
        parentBillId: null,
        childBillIds: [],

        // ==========================================
        // STATE VOID / BATAL LOCKER
        // ==========================================
        isVoidModalOpen: false,
        voidReason: '',

        // ==========================================
        // STATE SPLIT BILL
        // ==========================================
        isSplitModalOpen: false,
        splitPayments: [],
        splitTotalAmount: 0,

        init() {
            this.fetchLockers();
            this.startClock();
            this.setupKeyboardShortcuts();
        },

        // ==========================================
        // FETCH DATA & FILTER LOCKER
        // ==========================================
        get filteredLockers() {
            return this.lockers.filter(l => {
                if (this.activeTab === 'occupied' && l.status !== 'IN_USE') return false;
                if (this.activeTab === 'empty' && l.status !== 'AVAILABLE') return false;
                if (this.lockerSearchQuery && !String(l.locker_number).includes(this.lockerSearchQuery)) return false;
                return true;
            });
        },  

        async fetchLockers() {
            try {
                const res = await fetch('/api/kasir/lounge/monitor', { 
                    headers: { 'Accept': 'application/json' } 
                });
                const json = await res.json();
                
                if (json.success) {
                    this.lockers = json.data || [];
                    this.rooms = json.data || []; 
                    
                    if (this.selectedLocker) {
                        const updatedLocker = this.lockers.find(l => l.wristband_id === this.selectedLocker.wristband_id);
                        if (updatedLocker) {
                            this.selectedLocker = updatedLocker;
                        }
                    }
                }
            } catch (e) { 
                console.error("Gagal fetch locker:", e); 
            }
        },

        selectLocker(locker) { 
            this.selectedLocker = locker; 
        },

        // ==========================================
        // LOGIKA CHECK-IN (RFID BATCH SCAN)
        // ==========================================
        triggerScan() {
            let code = this.rfidInput.trim().toUpperCase();
            if(code) {
                this.handleRFIDScan(code); 
                this.rfidInput = '';
            }
        },

        handleRFIDScan(code) {
            code = code.trim().toUpperCase();
            if (!code) return;
            
            if (this.isCheckInModalOpen) {
                this.tempWristband = code;
                this.addToBatch();
                return;
            }
            
            this.openCheckInModal();
            this.tempWristband = code;
            this.addToBatch();
        },

        openCheckInModal() {
            this.tempWristband = '';
            this.batchWristbands = [];
            this.checkInTab = 'walkin';
            this.selectedBooking = null;
            this.scannedWristbandsForBooking = [];
            this.bookingWristbandCode = '';
            this.isCheckInModalOpen = true;
            setTimeout(() => { if(this.$refs.inputWristband) this.$refs.inputWristband.focus(); }, 100);
        },

        addToBatch() {
            let code = this.tempWristband.trim().toUpperCase();
            if (code !== '') {
                if (!this.batchWristbands.includes(code)) {
                    this.batchWristbands.push(code);
                }
                this.tempWristband = ''; 
            }
            setTimeout(() => { if(this.$refs.inputWristband) this.$refs.inputWristband.focus(); }, 50);
        },

        async processBatchCheckIn() {
            if (this.batchWristbands.length === 0) return;
            try {
                for (let code of this.batchWristbands) {
                    await fetch('/api/kasir/wristbands/check-in', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ wristband_code: code, category: 'REGULAR' })
                    });
                }
                alert(`Berhasil mengaktifkan ${this.batchWristbands.length} gelang!`);
                this.isCheckInModalOpen = false;
                this.fetchLockers(); 
            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan saat memproses batch Check-In.');
            }
        },

        // ==========================================
        // LOGIKA BOOKING CHECK-IN
        // ==========================================
        async fetchTodayBookings() {
            try {
                const res = await fetch('/api/kasir/bookings/today', { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (json.success) this.todayBookings = json.data;
            } catch (e) { console.error(e); }
        },

        selectBooking(b) {
            this.selectedBooking = b;
            this.scannedWristbandsForBooking = [];
            this.bookingWristbandCode = '';
            setTimeout(() => { if(this.$refs.inputBookingWristband) this.$refs.inputBookingWristband.focus(); }, 100);
        },

        addWristbandToBooking() {
            let code = this.bookingWristbandCode.trim().toUpperCase();
            if (!code) return;

            if (this.scannedWristbandsForBooking.length >= this.selectedBooking.pax) {
                alert('Jumlah gelang sudah mencapai batas Pax booking ini.');
                return;
            }

            if (!this.scannedWristbandsForBooking.includes(code)) {
                this.scannedWristbandsForBooking.push(code);
            }
            
            this.bookingWristbandCode = '';
            setTimeout(() => { if(this.$refs.inputBookingWristband) this.$refs.inputBookingWristband.focus(); }, 50);
        },

        async processCheckInBooking() {
            if (this.scannedWristbandsForBooking.length === 0) {
                return alert('Scan gelang terlebih dahulu!');
            }
            
            try {
                const res = await fetch('/api/kasir/wristbands/check-in-booking', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        booking_id: this.selectedBooking.id, 
                        wristband_codes: this.scannedWristbandsForBooking
                    })
                });
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.isCheckInModalOpen = false;
                    this.fetchLockers();
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },

        // ==========================================
        // LOGIKA MEMBER (PENCARIAN & FINGERPRINT)
        // ==========================================
        openMemberModal() {
            if (!this.selectedLocker || this.selectedLocker.status !== 'IN_USE') {
                alert('Pilih Locker berwarna Merah (Terisi) terlebih dahulu di layar!');
                return;
            }
            
            this.isMemberModalOpen = true;
            this.memberTab = 'search';
            this.memberSearchQuery = '';
            this.searchResults = [];
            this.newMember = { name: '', phone: '' };
            this.isVerifyingFingerprint = false;
            this.fingerprintStatus = 'idle';
            this.selectedMemberData = null;

            setTimeout(() => { if(this.$refs.memberSearchInput) this.$refs.memberSearchInput.focus(); }, 100);
        },

        async searchMember() {
            if (!this.memberSearchQuery) { 
                this.searchResults = []; 
                return; 
            }
            try {
                const res = await fetch(`/api/kasir/members/search?q=${this.memberSearchQuery}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();
                if (json.success) this.searchResults = json.data;
            } catch (e) {
                console.error("Gagal cari member:", e);
            }
        },

        selectMember(member) {
            this.selectedMemberData = member;
            this.startFingerprintVerification();
        },

        async registerNewMember() {
            if (!this.newMember.name) return alert('Nama harus diisi!');

            try {
                const res = await fetch('/api/kasir/members/store', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    },
                    body: JSON.stringify(this.newMember)
                });
                const json = await res.json();
                
                if (json.success) {
                    this.selectedMemberData = json.data;
                    this.startFingerprintVerification();
                } else {
                    alert('Gagal daftar: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },

        startFingerprintVerification() {
            this.isVerifyingFingerprint = true;
            this.fingerprintStatus = 'scanning';

            setTimeout(() => {
                this.fingerprintStatus = 'success';
                
                setTimeout(() => {
                    this.assignMemberToBand();
                }, 1200);
            }, 2000);
        },

        async assignMemberToBand() {
            if (!this.selectedMemberData || !this.selectedLocker) return;

            try {
                const res = await fetch('/api/kasir/members/assign', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    },
                    body: JSON.stringify({ 
                        wristband_id: this.selectedLocker.wristband_id,
                        member_id: this.selectedMemberData.id 
                    })
                });
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.isMemberModalOpen = false;
                    this.fetchLockers();
                } else {
                    alert('Gagal menerapkan member: ' + json.message);
                    this.isVerifyingFingerprint = false; 
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
                this.isVerifyingFingerprint = false;
            }
        },

        // ==========================================
        // LOGIKA CHECKOUT & PEMBAYARAN
        // ==========================================
        async openCheckoutModal() {
            if (!this.selectedLocker || this.selectedLocker.status !== 'IN_USE') {
                alert('Pilih locker yang terisi (merah) terlebih dahulu!');
                return;
            }

            try {
                // Ambil data dari API backend
                const res = await fetch(`/api/kasir/bills/wristband/${this.selectedLocker.wristband_id}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();

                if (json.success) {
                    this.checkoutData = json.data;
                    // Konversi tipe data string dari database menjadi angka
                    this.checkoutData.subtotal = parseFloat(this.checkoutData.subtotal);
                    this.checkoutData.tax = parseFloat(this.checkoutData.tax);
                    this.checkoutData.total_amount = parseFloat(this.checkoutData.total_amount);
                    
                    this.paymentMethod = 'CASH';
                    this.amountPaid = this.checkoutData.total_amount;
                    this.calculateChange();
                    this.isCheckoutModalOpen = true;
                } else {
                    alert(json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Gagal mengambil data tagihan dari server.');
            }
        },

        async processPayment() {
            if (this.paymentMethod === 'CASH' && this.amountPaid < this.checkoutData.total_amount) {
                return alert('Uang yang diterima kurang dari total tagihan!');
            }

            const btn = document.getElementById('btn-pay-submit');
            btn.disabled = true;
            btn.innerHTML = 'MEMPROSES...';

            try {
                const res = await fetch(`/api/kasir/bills/${this.checkoutData.id}/pay`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ 
                        payment_method: this.paymentMethod 
                    })
                });
                const json = await res.json();

                if (json.success) {
                    alert('Pembayaran Berhasil! Kamar dan Gelang telah dibebaskan.');
                    this.isCheckoutModalOpen = false;
                    this.selectedLocker = null;
                    this.fetchLockers(); // Refresh grid untuk melihat locker jadi hijau/kosong
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'PROSES PEMBAYARAN (F8)';
            }
        },

        calculateChange() {
            const total = this.checkoutData?.total_amount || 0;
            if (this.amountPaid > total) {
                this.changeAmount = this.amountPaid - total;
            } else {
                this.changeAmount = 0;
            }
        },

        // ==========================================
        // LOGIKA MERGE BILL
        // ==========================================
        async openMergeModal() {
            this.isMergeModalOpen = true;
            this.parentBillId = null;
            this.childBillIds = [];
            this.pendingBills = [];

            try {
                // Ambil daftar tagihan yang belum lunas
                const res = await fetch('/api/kasir/bills?status=PENDING', { 
                    headers: { 'Accept': 'application/json' } 
                });
                const json = await res.json();
                
                if (json.success) {
                    // Hanya tampilkan bill yang punya wristband
                    this.pendingBills = json.data.filter(b => b.wristband);
                }
            } catch (e) {
                console.error(e);
                alert('Gagal mengambil data tagihan.');
            }
        },

        toggleChild(id) {
            if (this.childBillIds.includes(id)) {
                this.childBillIds = this.childBillIds.filter(i => i !== id);
            } else {
                this.childBillIds.push(id);
            }
        },

        async submitMerge() {
            if (!this.parentBillId) return alert('Pilih 1 Locker sebagai Induk (P)!');
            if (this.childBillIds.length === 0) return alert('Pilih minimal 1 Locker sebagai Anak (C)!');
            if (this.childBillIds.includes(this.parentBillId)) return alert('Locker Induk tidak bisa digabung ke dirinya sendiri!');

            const btn = document.getElementById('btn-merge-submit');
            btn.disabled = true;
            btn.innerHTML = 'Memproses...';

            try {
                const res = await fetch('/api/kasir/bills/merge', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        parent_bill_id: this.parentBillId,
                        child_bill_ids: this.childBillIds
                    })
                });
                
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.isMergeModalOpen = false;
                    this.fetchLockers(); // Refresh data grid locker
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'PROSES GABUNG BILL';
            }
        },

        // ==========================================
        // LOGIKA VOID / BATAL LOCKER
        // ==========================================
        openVoidModal() {
            if (!this.selectedLocker || this.selectedLocker.status !== 'IN_USE') {
                alert('Pilih Locker yang terisi (merah) terlebih dahulu!');
                return;
            }
            this.voidReason = '';
            this.isVoidModalOpen = true;
        },

        async processVoid() {
            if (!this.voidReason) return alert('Pilih alasan pembatalan terlebih dahulu!');
            if (!confirm('Yakin ingin membatalkan seluruh tagihan Locker ini? Tindakan ini tidak dapat dikembalikan.')) return;

            const btn = document.getElementById('btn-void-submit');
            btn.disabled = true;
            btn.innerHTML = 'Memproses...';

            try {
                const res = await fetch(`/api/kasir/bills/wristband/${this.selectedLocker.wristband_id}/void`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ reason: this.voidReason })
                });
                
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.isVoidModalOpen = false;
                    this.selectedLocker = null;
                    this.fetchLockers(); // Refresh grid
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'KONFIRMASI BATALKAN';
            }
        },

        // ==========================================
        // LOGIKA SPLIT BILL
        // ==========================================
        async openSplitModal() {
            if (!this.selectedLocker || this.selectedLocker.status !== 'IN_USE') {
                alert('Pilih locker yang terisi (merah) terlebih dahulu!');
                return;
            }

            // Ambil data tagihan terbaru
            try {
                const res = await fetch(`/api/kasir/bills/wristband/${this.selectedLocker.wristband_id}`, {
                    headers: { 'Accept': 'application/json' }
                });
                const json = await res.json();

                if (json.success) {
                    this.checkoutData = json.data; // Simpan data untuk referensi ID Bill
                    this.splitTotalAmount = parseFloat(this.checkoutData.total_amount);
                    
                    // Default 1 baris pembayaran
                    this.splitPayments = [
                        { method: 'CASH', amount: this.splitTotalAmount }
                    ];
                    this.isSplitModalOpen = true;
                } else {
                    alert(json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Gagal mengambil data tagihan.');
            }
        },

        addSplitPayment() {
            this.splitPayments.push({ method: 'QRIS', amount: 0 });
        },

        removeSplitPayment(index) {
            this.splitPayments.splice(index, 1);
        },

        get splitTotalPaid() {
            return this.splitPayments.reduce((sum, p) => sum + (parseFloat(p.amount) || 0), 0);
        },

        get splitChange() {
            return this.splitTotalPaid - this.splitTotalAmount;
        },

        async submitSplitPayment() {
            if (this.splitChange < 0) {
                return alert('Total pembayaran kurang dari tagihan!');
            }

            const btn = document.getElementById('btn-split-submit');
            btn.disabled = true;
            btn.innerHTML = 'Memproses...';

            try {
                const res = await fetch(`/api/kasir/bills/${this.checkoutData.id}/split-pay`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        payments: this.splitPayments,
                        change_amount: this.splitChange > 0 ? this.splitChange : 0
                    })
                });
                
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.isSplitModalOpen = false;
                    this.selectedLocker = null;
                    this.fetchLockers();
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'PROSES SPLIT BILL';
            }
        },

        // ==========================================
        // CLOCK & KEYBOARD SHORTCUTS
        // ==========================================
        startClock() {
            const update = () => {
                const now = new Date();
                this.currentTime = now.toLocaleTimeString('id-ID', { hour12: false }).replace(/\./g, ':');
                this.currentDate = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'short', year: 'numeric' });
            };
            update(); 
            setInterval(update, 1000);
        },

        setupKeyboardShortcuts() {
            window.addEventListener('keydown', (e) => {
                if (e.key === 'F1') { e.preventDefault(); this.openCheckInModal(); }
                if (e.key === 'F2') { e.preventDefault(); this.openMemberModal(); }
                if (e.key === 'F3') { e.preventDefault(); this.openVoidModal(); }
                if (e.key === 'F4') { e.preventDefault(); this.openMergeModal(); }
                if (e.key === 'F5') { e.preventDefault(); this.openSplitModal(); }
                if (e.key === 'F7') { e.preventDefault(); alert('Membuka Review Item (F7)...'); }
                if (e.key === 'F8') { e.preventDefault(); this.openCheckoutModal(); }
            });
        }
    }
}
</script>
@endpush