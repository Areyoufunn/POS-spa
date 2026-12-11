@extends('layouts.app')

@section('title', 'Front Office / GRO')

@section('content')
<div class="flex flex-col h-full" x-data="groApp({{ $packages->toJson() }})" x-init="init()">
    
    <!-- ================= HEADER ================= -->
    <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 shrink-0 z-30">
        <div class="flex items-center gap-4">
            <div class="flex flex-col">
                <span class="text-lg font-extrabold tracking-wider text-slate-900 leading-none">ATMOSPHERE</span>
                <span class="text-[10px] font-semibold tracking-widest text-slate-500 uppercase mt-1">Reflexiology & Spa</span>
            </div>
            <div class="h-8 w-px bg-slate-300"></div>
            <h1 class="text-sm font-bold text-slate-700 uppercase tracking-wide text-blue-600">Front Office / GRO</h1>
        </div>

        <div class="flex items-center gap-4">
            <div class="text-right hidden sm:block">
                <p class="text-lg font-bold text-slate-900 leading-none" x-text="currentTime"></p>
                <p class="text-[11px] font-medium text-slate-500 mt-1" x-text="currentDate"></p>
            </div>
            <a href="{{ route('kasir.dashboard') }}" class="px-3 py-1.5 text-xs font-bold text-slate-600 bg-slate-100 border border-slate-300 rounded-lg hover:bg-slate-200 transition">
                Ke Kasir
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">Logout</button>
            </form>
        </div>
    </header>

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex flex-1 overflow-hidden relative">
        
        <!-- KIRI: Grid Locker -->
        <div class="flex-1 flex flex-col overflow-hidden bg-slate-50 p-4 sm:p-6">
            <div class="flex items-center gap-2 mb-4 shrink-0 overflow-x-auto pb-1">
                <!-- Tab Semua -->
                <button @click="activeTab = 'all'" :class="activeTab === 'all' ? 'bg-slate-900 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'" class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 whitespace-nowrap">
                    Semua
                    <span class="bg-slate-200 text-slate-700 text-xs px-2 py-0.5 rounded-full" x-text="countLockers('all')"></span>
                </button>
                
                <!-- Tab Lounge -->
                <button @click="activeTab = 'lounge'" :class="activeTab === 'lounge' ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'" class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 whitespace-nowrap">
                    Lounge (Menunggu)
                    <span class="bg-blue-100 text-blue-700 text-xs px-2 py-0.5 rounded-full" x-text="countLockers('lounge')"></span>
                </button>

                <!-- Tab Treatment -->
                <button @click="activeTab = 'treatment'" :class="activeTab === 'treatment' ? 'bg-emerald-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'" class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 whitespace-nowrap">
                    Treatment
                    <span class="bg-emerald-100 text-emerald-700 text-xs px-2 py-0.5 rounded-full" x-text="countLockers('treatment')"></span>
                </button>

                <!-- Tab Finishing -->
                <button @click="activeTab = 'finishing'" :class="activeTab === 'finishing' ? 'bg-amber-500 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100'" class="px-4 py-2 rounded-lg text-sm font-bold transition flex items-center gap-2 whitespace-nowrap">
                    Finishing
                    <span class="bg-amber-100 text-amber-700 text-xs px-2 py-0.5 rounded-full" x-text="countLockers('finishing')"></span>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto pr-2">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-5 2xl:grid-cols-6 gap-3 pb-4">
                    <template x-for="locker in filteredLockers" :key="locker.wristband_id">
                        <div @click="selectLocker(locker)" class="bg-white rounded-xl border p-3 cursor-pointer transition-all duration-150 relative overflow-hidden flex flex-col justify-between group h-[110px]"
                             :class="selectedLockers.some(l => l.wristband_id === locker.wristband_id) ? 'border-blue-500 ring-2 ring-blue-200 shadow-md' : 'border-slate-200 hover:border-slate-300 hover:shadow-sm'">
                            
                            <div class="absolute left-0 top-0 bottom-0 w-1"
                                 :class="{
                                     'bg-rose-500': !locker.session || locker.session.status === 'PENDING',
                                     'bg-emerald-500': locker.session && locker.session.status === 'ONGOING',
                                     'bg-amber-400': locker.session && locker.session.status === 'FINISHING',
                                     'bg-indigo-500': locker.locker_number == 555,
                                     'bg-orange-400': locker.locker_number == 888
                                 }"></div>

                            <div class="flex justify-between items-start pl-1.5">
                                <div class="flex items-center gap-1.5">
                                    <span class="font-bold text-slate-900 text-sm font-mono" x-text="`#${locker.locker_number}`"></span>
                                    
                                    <template x-if="locker.is_member">
                                        <span class="bg-amber-100 text-amber-700 text-[8px] font-extrabold px-1.5 py-0.5 rounded border border-amber-300">M</span>
                                    </template>
                                </div>
                                <span class="text-[9px] font-bold px-1.5 py-0.5 rounded border uppercase" 
                                      :class="{
                                          'bg-rose-50 text-rose-600 border-rose-200': !locker.session || locker.session.status === 'PENDING',
                                          'bg-emerald-50 text-emerald-600 border-emerald-200': locker.session && locker.session.status === 'ONGOING',
                                          'bg-amber-50 text-amber-600 border-amber-200': locker.session && locker.session.status === 'FINISHING'
                                      }"
                                      x-text="!locker.session ? 'Antre' : (locker.session.status === 'PENDING' ? 'Tunggu' : (locker.session.status === 'FINISHING' ? 'Selesai' : 'Jalan'))">
                                </span>
                            </div>

                            <div class="pl-1.5 mt-1 flex-1 flex flex-col justify-end">
                                <template x-if="locker.session">
                                    <div>
                                        <p class="text-[11px] font-bold truncate" 
                                           :class="locker.is_member ? 'text-amber-600' : 'text-slate-800'" 
                                           x-text="locker.member_name"></p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="locker.session.therapists?.map(t => t.name).join(', ') || '-'"></p>
                                        <p class="text-[9px] text-blue-600 font-bold mt-0.5 truncate" x-text="locker.session.room_name"></p>
                                    </div>
                                </template>
                                <template x-if="!locker.session">
                                    <div>
                                        <p class="text-[11px] font-bold text-rose-600 truncate">Menunggu Kamar</p>
                                        <p class="text-[10px] text-slate-500 truncate" x-text="locker.member_name"></p>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- KANAN: Sidebar Aksi FO -->
        <div class="w-[380px] bg-white border-l border-slate-200 flex flex-col shrink-0 z-20 shadow-[-4px_0_15px_-3px_rgba(0,0,0,0.05)]">

            <!-- 1. Pilih Nama GRO -->
            <div class="p-3 bg-orange-100 border-b border-orange-200">
                <label class="block text-[10px] font-bold text-orange-800 uppercase tracking-wide mb-1">Pilih GRO / Staff FO</label>
                <select x-model="groName" class="w-full px-3 py-1.5 rounded-lg text-sm font-bold text-slate-800 border border-orange-300 focus:outline-none focus:ring-2 focus:ring-orange-400 bg-white">
                    <option value="">-- Pilih GRO --</option>
                    @foreach($gros as $gro)
                        <option value="{{ $gro->name }}">{{ $gro->name }}</option>
                    @endforeach
                </select>
            </div>

            <!-- 2. Info Locker (Kotak Hitam) -->
            <div class="p-4 border-b border-slate-200 bg-white">
                <template x-if="selectedLocker">
                    <div class="animate-fade-in">
                        <div class="bg-slate-900 rounded-xl p-4 text-white shadow-lg relative overflow-hidden">
                            <div class="relative z-10">
                                
                                <div class="flex justify-between items-center mb-3">
                                    <div>
                                        <h2 class="text-3xl font-bold text-white font-mono" x-text="`#${selectedLocker.locker_number}`"></h2>
                                        <span x-show="selectedLockers.length > 1" class="text-[10px] font-bold text-amber-400" x-text="`+${selectedLockers.length - 1} Locker Lainnya`"></span>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-[10px] font-bold text-slate-400 uppercase mb-0.5">Status Locker</p>
                                        <h3 class="font-bold text-sm text-white" x-text="selectedLocker.status"></h3>
                                    </div>
                                </div>
                                
                                <div class="space-y-1.5 text-xs mt-3 pt-3 border-t border-slate-700/50">
                                    <div class="flex justify-between text-slate-300 mb-2">
                                        <span>Tipe Tamu</span>
                                        <span class="font-bold" :class="selectedLocker.is_member ? 'text-amber-400' : 'text-white'" x-text="selectedLocker.is_member ? 'Member' : 'Walk-In'"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-300 mb-2">
                                        <span>Nama</span>
                                        <span class="font-semibold text-white text-right truncate max-w-[150px]" x-text="selectedLocker.member_name"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-300 mb-2">
                                        <span>Terapis</span>
                                        <span class="font-semibold text-white text-right max-w-[150px] leading-tight" x-text="selectedLocker.session?.therapists?.map(t => t.name).join(', ') || '-'"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-300 mb-2">
                                        <span>Fasilitas</span>
                                        <span class="font-semibold text-white text-right max-w-[150px] leading-tight" x-text="selectedLocker.session?.items?.map(i => i.name).join(', ') || '-'"></span>
                                    </div>
                                    <div class="flex justify-between text-slate-300">
                                        <span>Kamar</span>
                                        <span class="font-semibold text-white" x-text="selectedLocker.session?.room_name || '-'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
                
                <template x-if="!selectedLocker">
                    <div class="h-40 flex flex-col items-center justify-center text-slate-400 text-sm italic">
                        <svg class="w-12 h-12 mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 15l-2 5L9 9l11 4-5 2zm0 0l5 5M7.188 2.239l.777 2.897M5.136 7.965l-2.898-.777M13.95 4.05l-2.122 2.122m-5.657 5.656l-2.12 2.122"></path></svg>
                        <p>Pilih / Scan locker</p>
                    </div>
                </template>
            </div>

            <!-- 3. TOMBOL BOOKING / RESERVASI -->
            <div class="px-4 pt-4 pb-2 bg-white border-b border-slate-200">
                <button @click="openBookingModal()" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-sm shadow-md transition flex items-center justify-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    BUAT BOOKING / RESERVASI
                </button>
            </div>

            <!-- 4. Tombol Aksi Grid -->
            <div class="p-4 flex-1 overflow-y-auto bg-slate-50">
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <button @click="openAssignModal()" :disabled="!isScanned" class="flex flex-col items-center justify-center p-3 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-sm disabled:opacity-50">
                        <svg class="w-7 h-7 text-blue-500 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span class="text-xs font-bold text-slate-700">Fas. + Non</span>
                    </button>
                    <button @click="openRoomModal()" :disabled="!isScanned" class="flex flex-col items-center justify-center p-3 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-sm disabled:opacity-50">
                        <svg class="w-7 h-7 text-blue-500 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                        <span class="text-xs font-bold text-slate-700">Room</span>
                    </button>
                    <button @click="openTherapistModal()" :disabled="!isScanned" class="flex flex-col items-center justify-center p-3 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-sm disabled:opacity-50">
                        <svg class="w-7 h-7 text-orange-500 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        <span class="text-xs font-bold text-slate-700">Therapist</span>
                    </button>
                    <!-- TOMBOL EXTEND YANG SUDAH DIPERBARUI -->
                    <button @click="openExtendModal()" :disabled="!isScanned" class="flex flex-col items-center justify-center p-3 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-sm disabled:opacity-50">
                        <svg class="w-7 h-7 text-red-500 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs font-bold text-slate-700">Extend</span>
                    </button>
                    <button @click="openFnbModal()" :disabled="!isScanned" class="flex flex-col items-center justify-center p-3 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-sm disabled:opacity-50">
                        <svg class="w-7 h-7 text-blue-400 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 15a2 2 0 01-2 2H7l-4 4V5a2 2 0 012-2h14a2 2 0 012 2v10z"></path></svg>
                        <span class="text-xs font-bold text-slate-700">F and B</span>
                    </button>
                    <button @click="openScanModal()" class="flex flex-col items-center justify-center p-3 bg-white border border-slate-300 rounded-xl hover:bg-slate-100 transition shadow-sm">
                        <svg class="w-7 h-7 text-orange-600 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path></svg>
                        <span class="text-xs font-bold text-slate-700">Scan Gelang</span>
                    </button>
                    <button @click="cancelSession()" :disabled="!isScanned" class="flex flex-col items-center justify-center p-3 bg-red-50 border border-red-200 rounded-xl hover:bg-red-100 transition shadow-sm disabled:opacity-50 col-span-2">
                        <svg class="w-7 h-7 text-red-600 mb-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs font-bold text-red-700">Batal Sesi (Bersihkan)</span>
                    </button>
                </div>

                <div class="border border-slate-300 rounded-lg p-3 bg-white">
                    <p class="text-[10px] font-bold text-slate-500 uppercase mb-2">Status Room</p>
                    <div class="flex gap-2">
                        <button @click="updateStatus('PROGRESSING')" :disabled="!isScanned" class="flex-1 py-1.5 bg-slate-100 hover:bg-slate-200 border border-slate-300 rounded text-[11px] font-bold text-slate-700 transition disabled:opacity-50">Progressing</button>
                        <button @click="updateStatus('FINISHING')" :disabled="!isScanned" class="flex-1 py-1.5 bg-amber-100 hover:bg-amber-200 border border-amber-300 rounded text-[11px] font-bold text-amber-800 transition disabled:opacity-50">Finishing</button>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- ================= MODAL SCAN GELANG (BATCH) ================= -->
    <div x-show="isScanModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isScanModalOpen = false">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Scan Gelang RFID</h2>
                    <p class="text-xs text-slate-500">Scan satu atau beberapa gelang sekaligus.</p>
                </div>
                <button @click="isScanModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2 uppercase">ID Gelang RFID</label>
                    <input type="text" x-model="scanInput" @keydown.enter.prevent="addToBatch()" x-ref="scanInputField" 
                           placeholder="Scan gelang lalu Enter..." 
                           class="w-full px-4 py-3 border-2 border-emerald-400 rounded-lg text-lg font-mono text-center focus:outline-none focus:ring-4 focus:ring-emerald-500/20 bg-emerald-50/50 transition">
                </div>

                <div class="bg-slate-50 border border-slate-200 rounded-xl p-4 min-h-[100px]">
                    <div class="flex justify-between items-center mb-2">
                        <h4 class="text-xs font-bold text-slate-700 uppercase">Gelang Ter-scan (<span x-text="batchScannedCodes.length"></span>)</h4>
                        <button @click="batchScannedCodes = []" x-show="batchScannedCodes.length > 0" class="text-[10px] text-red-500 hover:underline">Hapus Semua</button>
                    </div>
                    
                    <template x-if="batchScannedCodes.length === 0">
                        <p class="text-xs text-slate-400 italic text-center py-2">Belum ada gelang di-scan.</p>
                    </template>

                    <div class="flex flex-wrap gap-2">
                        <template x-for="(code, index) in batchScannedCodes" :key="index">
                            <div class="flex items-center gap-2 bg-white border border-slate-300 px-3 py-1.5 rounded-lg shadow-sm">
                                <span class="font-mono text-sm font-bold text-slate-800" x-text="code"></span>
                                <button @click="batchScannedCodes.splice(index, 1)" class="text-slate-400 hover:text-red-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                            </div>
                        </template>
                    </div>
                </div>
            </div>
            
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <button @click="isScanModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                <button @click="processBatchScan()" :disabled="batchScannedCodes.length === 0" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">Proses Scan</button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL ASSIGN (KATALOG PRODUK) ================= -->
    <div x-show="isAssignModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-6xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="isAssignModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Input Fasilitas (FO)</h2>
                    <p class="text-sm text-slate-500">Locker #<span x-text="selectedLockers.map(l => l.locker_number).join(', #')"></span></p>
                </div>
                <button @click="isAssignModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex flex-1 overflow-hidden">
                <div class="flex-1 flex flex-col border-r border-slate-200 bg-slate-50">
                    <div class="px-4 pt-4 pb-2 flex gap-2 overflow-x-auto shrink-0 border-b border-slate-200 bg-white">
                        <template x-for="cat in ['SEMUA', 'REFLEXY', 'DELUXE', 'VIP', 'PRINCESS', 'EMPEROR', 'ADD-ON']">
                            <button @click="activeCategory = cat" 
                                    :class="activeCategory === cat ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-100'"
                                    class="px-4 py-1.5 rounded-full text-xs font-bold border transition whitespace-nowrap"
                                    x-text="cat">
                            </button>
                        </template>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4">
                        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3">
                            <template x-for="pkg in filteredPackages" :key="pkg.id">
                                <div class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:shadow-md hover:border-blue-400 transition cursor-pointer flex flex-col justify-between group"
                                     @click="addToCart(pkg)">
                                    
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 uppercase tracking-wider" x-text="pkg.category"></span>
                                        <span class="text-[9px] font-bold px-1.5 py-0.5 rounded border" 
                                              :class="pkg.type === 'TWIN' ? 'bg-purple-50 text-purple-700 border-purple-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200'" 
                                              x-text="pkg.type"></span>
                                    </div>

                                    <div class="mb-3">
                                        <h3 class="font-bold text-slate-900 text-sm leading-tight" x-text="pkg.name"></h3>
                                        <p class="text-xs text-slate-500 font-medium mt-1"><span x-text="pkg.duration_minutes"></span> Menit</p>
                                    </div>

                                    <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                                        <p class="font-bold text-slate-900 text-sm" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(pkg.price)"></p>
                                        <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <div class="w-[350px] bg-white flex flex-col shrink-0">
                    <div class="p-4 border-b border-slate-200 bg-slate-50">
                        <h3 class="font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Daftar Transaksi
                        </h3>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4 space-y-3">
                        <template x-if="cart.length === 0">
                            <div class="text-center py-10 text-slate-400 italic text-sm flex flex-col items-center">
                                <svg class="w-10 h-10 mb-2 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Belum ada item dipilih.
                            </div>
                        </template>

                        <template x-for="(item, index) in cart" :key="index">
                            <div class="flex justify-between items-start bg-slate-50 p-3 rounded-lg border border-slate-200">
                                <div>
                                    <p class="font-bold text-sm text-slate-900" x-text="item.name"></p>
                                    <p class="text-[10px] text-slate-500" x-text="item.duration_minutes + ' Mnt | ' + item.type"></p>
                                    <p class="text-xs font-bold text-blue-600 mt-1" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(item.price)"></p>
                                </div>
                                <button @click="removeFromCart(index)" class="text-red-400 hover:text-red-600 p-1 bg-white rounded shadow-sm border border-slate-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <div class="p-4 border-t border-slate-200 bg-slate-50">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm font-bold text-slate-600">Total Tagihan:</span>
                            <span class="text-xl font-black text-slate-900" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(cartTotal)"></span>
                        </div>
                        <div class="flex gap-2">
                            <button @click="isAssignModalOpen = false" class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                            <button @click="submitAssign()" :disabled="cart.length === 0" class="flex-[2] py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">SAVE & START</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL INPUT ROOM ================= -->
    <div x-show="isRoomModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="isRoomModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Pilih Kamar (Room)</h2>
                    <p class="text-sm text-slate-500">Locker #<span x-text="selectedLockers.map(l => l.locker_number).join(', #')"></span></p>
                </div>
                <button @click="isRoomModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="px-6 py-3 bg-white border-b border-slate-200 shrink-0">
                <div class="relative max-w-md">
                    <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <input type="text" x-model="roomSearchQuery" placeholder="Cari nama kamar..." 
                           class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>

            <div class="p-6 flex-1 overflow-y-auto bg-slate-50">
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                    <template x-for="room in filteredRooms" :key="room.id">
                        <div @click="selectRoom(room)" class="bg-white rounded-xl border-2 p-4 cursor-pointer transition shadow-sm hover:shadow-md flex flex-col justify-between"
                             :class="selectedRoomId === room.id ? 'border-blue-500 ring-2 ring-blue-200' : 'border-slate-200 hover:border-blue-300'">
                            
                            <div>
                                <div class="flex justify-between items-start mb-2">
                                    <span class="text-[10px] font-extrabold px-2 py-1 rounded bg-slate-100 text-slate-600 uppercase tracking-wider">KAPASITAS: DINAMIS</span>
                                    <span x-show="room.active_lockers > 0" class="text-[10px] font-bold bg-rose-100 text-rose-700 px-2 py-1 rounded">
                                        Terisi: <span x-text="room.active_lockers"></span>
                                    </span>
                                </div>
                                <h3 class="font-bold text-lg text-slate-900" x-text="room.name"></h3>
                            </div>

                            <div class="mt-3 text-xs font-bold flex items-center gap-1.5"
                                 :class="room.active_lockers > 0 ? 'text-rose-600' : 'text-emerald-600'">
                                <span class="w-2.5 h-2.5 rounded-full" :class="room.active_lockers > 0 ? 'bg-rose-500' : 'bg-emerald-500'"></span>
                                <span x-text="room.active_lockers > 0 ? 'Bisa Digabung' : 'Tersedia'"></span>
                            </div>
                        </div>
                    </template>
                </div>
                <div x-show="filteredRooms.length === 0" class="text-center py-10 text-slate-400 italic text-sm">
                    Kamar tidak ditemukan.
                </div>
            </div>

            <div class="px-6 py-4 bg-white border-t border-slate-200 flex justify-between items-center shrink-0">
                <div class="text-sm font-bold text-slate-700">
                    Kamar Terpilih: <span class="text-blue-600" x-text="availableRooms.find(r => r.id === selectedRoomId)?.name || '-'"></span>
                </div>
                <div class="flex gap-3">
                    <button @click="isRoomModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                    <button @click="submitRoom()" :disabled="!selectedRoomId" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">Simpan Kamar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL INPUT THERAPIST ================= -->
    <div x-show="isTherapistModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="isTherapistModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Pilih Terapis</h2>
                    <p class="text-sm text-slate-500">Locker #<span x-text="selectedLockers.map(l => l.locker_number).join(', #')"></span></p>
                </div>
                <button @click="isTherapistModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex flex-1 overflow-hidden">
                <div class="flex-1 flex flex-col border-r border-slate-200 bg-slate-50">
                    <div class="p-4 bg-white border-b border-slate-200 shrink-0">
                        <div class="relative max-w-md">
                            <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" x-model="therapistSearchQuery" placeholder="Cari nama / no terapis..." 
                                   class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        </div>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <template x-for="t in filteredTherapists" :key="t.id">
                                <div @click="addTherapistToCart(t)" class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:shadow-md hover:border-blue-400 transition cursor-pointer flex items-center gap-3 group">
                                    <div class="w-10 h-10 rounded-full bg-blue-100 text-blue-600 flex items-center justify-center font-bold text-lg">
                                        <span x-text="t.name.charAt(0).toUpperCase()"></span>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h3 class="font-bold text-slate-900 text-sm truncate leading-tight" x-text="t.name"></h3>
                                        <div class="mt-1">
                                            <span class="inline-block bg-slate-100 text-slate-500 text-[9px] font-bold px-1.5 py-0.5 rounded border border-slate-200 font-mono whitespace-nowrap" x-text="t.therapist_code"></span>
                                        </div>
                                    </div>
                                    <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div x-show="filteredTherapists.length === 0" class="text-center py-10 text-slate-400 italic text-sm">
                            Tidak ada terapis yang tersedia (STANDBY).
                        </div>
                    </div>
                </div>

                <div class="w-[300px] bg-white flex flex-col shrink-0">
                    <div class="p-4 border-b border-slate-200 bg-slate-50">
                        <h3 class="font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Terapis Terpilih (<span x-text="selectedTherapists.length"></span>)
                        </h3>
                    </div>

                    <div class="flex-1 overflow-y-auto p-4 space-y-2">
                        <template x-if="selectedTherapists.length === 0">
                            <div class="text-center py-10 text-slate-400 italic text-xs">
                                Belum ada terapis dipilih.
                            </div>
                        </template>

                        <template x-for="(t, index) in selectedTherapists" :key="index">
                            <div class="flex justify-between items-center bg-slate-50 p-3 rounded-lg border border-slate-200">
                                <div>
                                    <p class="font-bold text-sm text-slate-900" x-text="t.name"></p>
                                    <p class="text-[10px] text-slate-500 font-mono mt-0.5" x-text="t.therapist_code"></p>
                                </div>
                                <button @click="removeTherapistFromCart(index)" class="text-red-400 hover:text-red-600 p-1 bg-white rounded shadow-sm border border-slate-200">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </div>
                        </template>
                    </div>

                    <div class="p-4 border-t border-slate-200 bg-slate-50">
                        <div class="flex gap-2">
                            <button @click="isTherapistModalOpen = false" class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                            <button @click="submitTherapists()" :disabled="selectedTherapists.length === 0" class="flex-[2] py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">Simpan</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL INPUT F&B ================= -->
    <div x-show="isFnbModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-6xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="isFnbModalOpen = false">
            
            <!-- Header Modal -->
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Input Food & Beverages</h2>
                    <p class="text-sm text-slate-500">Locker #<span x-text="selectedLockers.map(l => l.locker_number).join(', #')"></span></p>
                </div>
                <button @click="isFnbModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex flex-1 overflow-hidden">
                <!-- BAGIAN KIRI (70%): Search & Katalog Menu -->
                <div class="flex-1 flex flex-col border-r border-slate-200 bg-slate-50">
                    
                    <!-- Search Bar -->
                    <div class="p-4 bg-white border-b border-slate-200 shrink-0">
                        <div class="relative max-w-lg">
                            <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            <input type="text" x-model="fnbSearchQuery" placeholder="Cari nama menu..." 
                                   class="w-full pl-10 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none bg-slate-50 focus:bg-white transition">
                        </div>
                    </div>

                    <!-- Tombol Kategori -->
                    <div class="px-4 py-3 bg-white border-b border-slate-200 shrink-0 flex gap-2 overflow-x-auto">
                        <template x-for="cat in ['SEMUA', 'JUICE', 'FOOD', 'SNACK', 'SOFT DRINK', 'ROKOK']">
                            <button @click="fnbCategory = cat" 
                                    :class="fnbCategory === cat ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-100'"
                                    class="px-4 py-1.5 rounded-full text-xs font-bold border transition whitespace-nowrap"
                                    x-text="cat">
                            </button>
                        </template>
                    </div>

                    <!-- Grid Menu -->
                    <div class="flex-1 overflow-y-auto p-4">
                        <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-3">
                            <template x-for="menu in filteredFnbMenus" :key="menu.id">
                                <div @click="addToFnbCart(menu)" 
                                     class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:shadow-md hover:border-blue-400 transition cursor-pointer flex flex-col justify-between group"
                                     :class="menu.is_sold_out_86 ? 'opacity-50 cursor-not-allowed' : ''">
                                    
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 uppercase tracking-wider" x-text="menu.category"></span>
                                        <span x-show="menu.is_sold_out_86" class="text-[9px] font-bold px-1.5 py-0.5 rounded border bg-rose-50 text-rose-700 border-rose-200">SOLD OUT</span>
                                    </div>

                                    <div class="mb-3">
                                        <h3 class="font-bold text-slate-900 text-sm leading-tight" x-text="menu.name"></h3>
                                    </div>

                                    <div class="flex justify-between items-center pt-2 border-t border-slate-100">
                                        <p class="font-bold text-slate-900 text-sm" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(menu.price)"></p>
                                        <div class="w-7 h-7 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition" x-show="!menu.is_sold_out_86">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                        <div x-show="filteredFnbMenus.length === 0" class="text-center py-10 text-slate-400 italic text-sm">
                            Menu tidak ditemukan.
                        </div>
                    </div>
                </div>

                <!-- BAGIAN KANAN (30%): Keranjang (Cart) -->
                <div class="w-[350px] bg-white flex flex-col shrink-0">
                    
                    <div class="p-4 border-b border-slate-200 bg-slate-50 flex justify-between items-center shrink-0">
                        <h3 class="font-bold text-slate-900 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                            Daftar Pesanan
                        </h3>
                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2 py-0.5 rounded-full" x-text="fnbCart.length + ' Item'"></span>
                    </div>

                    <!-- List Pesanan -->
                    <div class="flex-1 overflow-y-auto p-4 space-y-3">
                        <template x-if="fnbCart.length === 0">
                            <div class="text-center py-10 text-slate-400 italic text-sm flex flex-col items-center">
                                <svg class="w-10 h-10 mb-2 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                                Belum ada pesanan.
                            </div>
                        </template>

                        <template x-for="(item, index) in fnbCart" :key="item.id">
                            <div class="bg-slate-50 p-3 rounded-lg border border-slate-200">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-bold text-sm text-slate-900" x-text="item.name"></p>
                                        <p class="text-xs text-blue-600 font-bold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(item.price)"></p>
                                    </div>
                                    <button @click="removeFromFnbCart(index)" class="text-red-400 hover:text-red-600 p-1 bg-white rounded shadow-sm border border-slate-200">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                    </button>
                                </div>
                                <div class="flex items-center gap-2 justify-end">
                                    <button @click="decreaseFnbQty(index)" class="w-7 h-7 flex items-center justify-center rounded bg-slate-200 hover:bg-slate-300 text-slate-700 font-bold">-</button>
                                    <span class="text-sm font-bold w-6 text-center" x-text="item.qty"></span>
                                    <button @click="increaseFnbQty(index)" class="w-7 h-7 flex items-center justify-center rounded bg-blue-100 hover:bg-blue-200 text-blue-700 font-bold">+</button>
                                </div>
                            </div>
                        </template>
                    </div>

                    <!-- RIWAYAT PESANAN -->
                    <div class="border-t border-slate-200 bg-white shrink-0 max-h-[40%] flex flex-col">
                        <div class="px-4 py-2 bg-slate-100 border-b border-slate-200 flex justify-between items-center shrink-0">
                            <h4 class="text-[10px] font-bold text-slate-600 uppercase tracking-wide">Pesanan Terkirim</h4>
                            <span class="text-[10px] font-bold text-slate-500 bg-white border px-1.5 rounded" x-text="fnbHistory.length + ' Item'"></span>
                        </div>
                        <div class="flex-1 overflow-y-auto p-3 space-y-2">
                            <template x-if="fnbHistory.length === 0">
                                <p class="text-xs text-slate-400 italic text-center py-2">Belum ada pesanan terkirim.</p>
                            </template>

                            <template x-for="h in fnbHistory" :key="h.id">
                                <div class="flex flex-col border-b border-slate-100 pb-2 last:border-0 last:pb-0">
                                    <!-- Baris 1: Nama & Status -->
                                    <div class="flex justify-between items-center">
                                        <p class="font-bold text-xs text-slate-800" x-text="h.menu_item?.name || 'Unknown'"></p>
                                        <div class="flex items-center gap-2">
                                            <span class="px-2 py-0.5 rounded text-[8px] font-bold uppercase tracking-wider border"
                                                  :class="{
                                                      'bg-blue-50 text-blue-600 border-blue-200': h.status === 'NEW',
                                                      'bg-amber-50 text-amber-600 border-amber-200': h.status === 'IN_PROGRESS',
                                                      'bg-emerald-50 text-emerald-600 border-emerald-200': h.status === 'DONE',
                                                      'bg-rose-50 text-rose-600 border-rose-200': h.status === 'CANCELLED'
                                                  }"
                                                  x-text="h.status">
                                            </span>
                                            <template x-if="h.status === 'NEW'">
                                                <button @click="cancelFnbOrder(h.id)" title="Batalkan Pesanan" 
                                                        class="text-rose-500 hover:text-rose-700 p-1 bg-rose-50 hover:bg-rose-100 rounded border border-rose-200 transition">
                                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                                </button>
                                            </template>
                                        </div>
                                    </div>
                                    
                                    <!-- Baris 2: Harga & Subtotal -->
                                    <div class="text-[10px] text-slate-500 mt-1" :class="{'line-through opacity-50': h.status === 'CANCELLED'}">
                                        <span x-text="h.qty + ' × Rp ' + new Intl.NumberFormat('id-ID').format(h.menu_item?.price || 0)"></span> =
                                        <span class="font-bold text-slate-700" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(h.subtotal)"></span>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Total F&B Locker -->
                        <div class="px-4 py-2 border-t border-slate-200 flex justify-between items-center shrink-0 bg-slate-50">
                            <span class="text-[10px] font-bold text-slate-600 uppercase">Total F&B Locker Ini:</span>
                            <span class="text-sm font-black text-slate-900" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(fnbHistoryTotal)"></span>
                        </div>
                    </div>

                    <!-- Total & Tombol -->
                    <div class="p-4 border-t border-slate-200 bg-slate-50 shrink-0">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm font-bold text-slate-600">Total Tagihan:</span>
                            <span class="text-xl font-black text-slate-900" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(fnbCartTotal)"></span>
                        </div>
                        <div class="flex gap-2">
                            <button @click="isFnbModalOpen = false" class="flex-1 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                            <button @click="submitFnbOrder()" :disabled="fnbCart.length === 0" class="flex-[2] py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">Kirim ke Bar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= MODAL 1: DAFTAR BOOKING ================= -->
    <div x-show="isBookingListOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isBookingListOpen = false">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Daftar Reservasi</h2>
                    <p class="text-xs text-slate-500">Jadwal booking yang akan datang</p>
                </div>
                <button @click="isBookingListOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 flex-1 overflow-y-auto max-h-[60vh]">
                <template x-if="bookings.length === 0">
                    <div class="text-center py-10 text-slate-400 italic">Belum ada data booking.</div>
                </template>

                <div class="space-y-3">
                    <template x-for="b in bookings" :key="b.id">
                        <div class="border border-slate-200 rounded-xl p-4 flex justify-between items-center bg-white shadow-sm">
                            <div>
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="font-bold text-slate-900" x-text="b.customer_name"></span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded border" :class="b.customer_type === 'MEMBER' ? 'bg-amber-50 text-amber-700 border-amber-200' : 'bg-slate-100 text-slate-600 border-slate-300'" x-text="b.customer_type"></span>
                                    <span class="text-[10px] font-bold bg-blue-100 text-blue-700 px-2 py-0.5 rounded" x-text="b.pax + ' Pax'"></span>
                                </div>
                                <p class="text-xs text-slate-500"><span x-text="b.booking_date"></span> | <span x-text="formatTime(b.booking_time)"></span> | Terapis: <span x-text="b.therapist?.name"></span></p>
                            </div>
                            <button @click="cancelBooking(b.id)" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg transition">Batal</button>
                        </div>
                    </template>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-between items-center">
                <button @click="isBookingListOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Tutup</button>
                <button @click="openBookingForm()" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg> Tambah Booking
                </button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL 2: FORM BOOKING BARU ================= -->
    <div x-show="isBookingFormOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isBookingFormOpen = false">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Buat Booking Baru</h2>
                    <p class="text-xs text-slate-500">Reservasi Kamar & Terapis</p>
                </div>
                <button @click="isBookingFormOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Tamu / Pemesan</label>
                        <input type="text" x-model="bookingForm.customer_name" placeholder="Nama Lengkap" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Locker (Pax)</label>
                        <input type="number" x-model="bookingForm.pax" min="1" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" required>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tipe Tamu</label>
                    <div class="flex gap-2">
                        <template x-for="type in ['REGULAR', 'MEMBER', 'FOC']">
                            <button @click="bookingForm.customer_type = type" :class="bookingForm.customer_type === type ? 'bg-slate-900 text-white' : 'bg-slate-100 text-slate-600'" class="flex-1 py-2 rounded-lg text-xs font-bold transition" x-text="type"></button>
                        </template>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal</label>
                        <input type="date" x-model="bookingForm.booking_date" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm" required>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jam Datang</label>
                        <div class="flex items-center gap-1">
                            <select x-model="bookingForm.hour" class="w-full px-2 py-2 border border-slate-300 rounded-lg text-sm text-center font-mono" required>
                                <option value="">HH</option>
                                <template x-for="h in hours"><option :value="h" x-text="h"></option></template>
                            </select>
                            <span class="font-bold text-slate-400">:</span>
                            <select x-model="bookingForm.minute" class="w-full px-2 py-2 border border-slate-300 rounded-lg text-sm text-center font-mono" required>
                                <option value="">mm</option>
                                <template x-for="m in minutes"><option :value="m" x-text="m"></option></template>
                            </select>
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Fasilitas / Paket (Opsional)</label>
                    <select x-model="bookingForm.package_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                        <option value="">-- Pilih Nanti --</option>
                        @foreach($packages as $pkg)
                            <option value="{{ $pkg->id }}">{{ $pkg->name }} ({{ $pkg->duration_minutes }}m)</option>
                        @endforeach
                    </select>
                </div>  
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Terapis (Opsional)</label>
                    <select x-model="bookingForm.therapist_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        <option value="">-- Pilih Nanti --</option>
                        @foreach($therapists as $tr)
                            <option value="{{ $tr->id }}">{{ $tr->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Kamar (Opsional)</label>
                    <select x-model="bookingForm.room_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                        <option value="">-- Biarkan Kosong (Assign Nanti) --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}">{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3">
                <button @click="isBookingFormOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                <button @click="submitBooking()" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-bold shadow-sm transition">Simpan Booking</button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL EXTEND SESI ================= -->
    <div x-show="isExtendModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isExtendModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Tambah Durasi (Extend)</h2>
                    <p class="text-xs text-slate-500">Locker #<span x-text="selectedLocker?.locker_number"></span></p>
                </div>
                <button @click="isExtendModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 space-y-5">
                <div class="bg-blue-50 border border-blue-200 p-3 rounded-lg text-sm text-blue-800">
                    Biaya Overtime: <strong>Rp 50.000 / 30 Menit</strong>. Tagihan akan otomatis masuk ke Kasir.
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-2">Pilih Tambahan Waktu:</label>
                    <div class="grid grid-cols-3 gap-2">
                        <button @click="extendMinutes = 30" :class="extendMinutes === 30 ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-100'" class="py-3 rounded-lg border font-bold text-sm transition">30 Menit</button>
                        <button @click="extendMinutes = 60" :class="extendMinutes === 60 ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-100'" class="py-3 rounded-lg border font-bold text-sm transition">60 Menit</button>
                        <button @click="extendMinutes = 90" :class="extendMinutes === 90 ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300 hover:bg-slate-100'" class="py-3 rounded-lg border font-bold text-sm transition">90 Menit</button>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-4 border-t border-slate-200">
                    <span class="text-sm font-bold text-slate-600">Total Biaya Tambahan:</span>
                    <span class="text-xl font-black text-slate-900" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format((extendMinutes / 30) * 50000)"></span>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 shrink-0">
                <button @click="isExtendModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold">Batal</button>
                <button id="btn-extend-submit" @click="submitExtend()" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">KONFIRMASI EXTEND</button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function groApp(packagesData) {
    return {
        packages: packagesData || [],
        activeCategory: 'SEMUA',
        cart: [],

        lockers: [],
        selectedLocker: null, 
        selectedLockers: [],  
        scannedWristbandIds: [], 
        activeTab: 'all', // Default ke semua
        currentTime: '',
        currentDate: '',
        
        groName: '', 
        isAssignModalOpen: false,
        form: {
            wristband_ids: [] 
        },

        isScanModalOpen: false,
        scanInput: '',
        batchScannedCodes: [],
        isScanned: false,

        isRoomModalOpen: false,
        availableRooms: [],
        selectedRoomId: null,
        roomSearchQuery: '',

        isTherapistModalOpen: false,
        availableTherapists: [],
        selectedTherapists: [],
        therapistSearchQuery: '',

        // State F&B
        isFnbModalOpen: false,
        fnbCategory: 'SEMUA',
        fnbSearchQuery: '',
        fnbCart: [], 
        fnbHistory: [], 
        fnbMenus: [], // Kosongkan, akan diisi dari API

        isBookingListOpen: false,
        isBookingFormOpen: false,
        bookings: [],
        
        hours: Array.from({length: 24}, (_, i) => i.toString().padStart(2, '0')),
        minutes: Array.from({length: 60}, (_, i) => i.toString().padStart(2, '0')),

        bookingForm: {
            customer_name: '', pax: 1, customer_type: 'REGULAR', booking_date: new Date().toISOString().split('T')[0],
            hour: '', minute: '', package_id: '', therapist_id: '', room_id: ''
        },

        // State Extend Sesi
        isExtendModalOpen: false,
        extendMinutes: 30,

        async init() {
            this.startClock();
            this.isScanned = false; 
            await this.fetchLockers();
        },

        get filteredLockers() {
            return this.lockers.filter(l => {
                // Hanya tampilkan yang IN_USE
                if (l.status !== 'IN_USE') return false; 

                if (this.activeTab === 'all') return true;
                
                if (this.activeTab === 'lounge') {
                    // Di Lounge jika belum ada sesi ATAU sudah ada sesi tapi belum dapat kamar
                    return !l.session || !l.session.room_id;
                }
                
                if (this.activeTab === 'treatment') {
                    // Sedang treatment jika punya kamar dan statusnya ONGOING
                    return l.session && l.session.room_id && l.session.status === 'ONGOING';
                }
                
                if (this.activeTab === 'finishing') {
                    // Finishing jika statusnya FINISHING
                    return l.session && l.session.status === 'FINISHING';
                }

                return true;
            });
        },

        // Fungsi untuk menghitung badge di tab
        countLockers(type) {
            return this.lockers.filter(l => {
                if (l.status !== 'IN_USE') return false;
                
                if (type === 'all') return true;
                if (type === 'lounge') return !l.session || !l.session.room_id;
                if (type === 'treatment') return l.session && l.session.room_id && l.session.status === 'ONGOING';
                if (type === 'finishing') return l.session && l.session.status === 'FINISHING';
                
                return false;
            }).length;
        },

        async fetchLockers() {
            try {
                const res = await fetch('/api/kasir/lounge/monitor', { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (json.success) {
                    this.lockers = json.data || [];
                    
                    if (this.lockers.length > 0 && this.selectedLockers.length > 0) { 
                        let updated = [];
                        this.selectedLockers.forEach(sel => {
                            const found = this.lockers.find(l => String(l.wristband_id) === String(sel.wristband_id));
                            if (found) updated.push(found);
                        });
                        this.selectedLockers = updated;
                        if (updated.length > 0) {
                            this.selectedLocker = updated[0];
                            this.isScanned = !!updated[0].session || this.scannedWristbandIds.includes(String(updated[0].wristband_id));
                        } else {
                            this.selectedLocker = null;
                            this.isScanned = false; 
                        }
                    }
                }
            } catch (e) { console.error(e); }
        },

        selectLocker(locker) {
            this.selectedLocker = locker;
            this.selectedLockers = [locker]; 
            
            const hasSession = !!locker.session;
            const isScannedInThisSession = this.scannedWristbandIds.includes(String(locker.wristband_id));
            
            this.isScanned = hasSession || isScannedInThisSession;
        },

        openScanModal() {
            this.scanInput = '';
            this.batchScannedCodes = [];
            this.isScanModalOpen = true;
            setTimeout(() => { if(this.$refs.scanInputField) this.$refs.scanInputField.focus(); }, 100);
        },

        addToBatch() {
            let code = this.scanInput.trim().toUpperCase();
            if (code !== '') {
                if (!this.batchScannedCodes.includes(code)) {
                    this.batchScannedCodes.push(code);
                }
                this.scanInput = '';
            }
            setTimeout(() => { if(this.$refs.scanInputField) this.$refs.scanInputField.focus(); }, 50);
        },

        processBatchScan() {
            if (this.batchScannedCodes.length === 0) return;

            let foundLockers = [];
            let invalid = [];

            this.batchScannedCodes.forEach(code => {
                const locker = this.lockers.find(l => 
                    l.code && l.code.toUpperCase() === code.toUpperCase() && l.status === 'IN_USE'
                );
                if (locker) {
                    foundLockers.push(locker);
                } else {
                    invalid.push(code);
                }
            });

            if (invalid.length > 0) {
                alert('Gelang tidak ditemukan / belum Check-In di Kasir: \n' + invalid.join(', '));
            }

            if (foundLockers.length > 0) {
                const newIds = foundLockers.map(l => String(l.wristband_id));
                
                this.scannedWristbandIds = [...new Set([...this.scannedWristbandIds, ...newIds])];

                this.selectedLockers = this.lockers.filter(l => this.scannedWristbandIds.includes(String(l.wristband_id)));
                this.selectedLocker = foundLockers[0]; 
                this.isScanned = true;
                this.isScanModalOpen = false;
            }
        },

        get filteredPackages() {
            if (this.activeCategory === 'SEMUA') return this.packages;
            return this.packages.filter(p => p.category === this.activeCategory);
        },

        addToCart(pkg) { this.cart.push(pkg); },
        removeFromCart(index) { this.cart.splice(index, 1); },
        get cartTotal() { return this.cart.reduce((total, item) => total + parseFloat(item.price), 0); },

        openAssignModal(mode = 'all') {
            if (this.selectedLockers.length === 0) return alert('Pilih locker terlebih dahulu!');
            this.form.wristband_ids = this.selectedLockers.map(l => l.wristband_id);
            
            if (this.selectedLockers[0].session && this.selectedLockers[0].session.items) {
                this.cart = [...this.selectedLockers[0].session.items];
            } else {
                this.cart = [];
            }
            this.activeCategory = 'SEMUA';
            this.isAssignModalOpen = true;
        },

        async submitAssign() {
            if (!this.groName) return alert('Pilih Nama GRO terlebih dahulu di pojok kanan atas!');
            if (this.cart.length === 0) return alert('Pilih minimal 1 fasilitas dari katalog!');

            try {
                const itemIds = this.cart.map(item => item.id);
                const payload = {
                    wristband_ids: this.form.wristband_ids,
                    items: itemIds, 
                    gro_name: this.groName
                };
                const res = await fetch('{{ route('gro.assign') }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.success) {
                    alert(json.message);
                    this.isAssignModalOpen = false;
                    this.fetchLockers(); 
                } else { alert('Gagal: ' + json.message); }
            } catch (e) { console.error(e); alert('Error koneksi ke server'); }
        },

        async openRoomModal() {
            if (this.selectedLockers.length === 0) return alert('Pilih locker terlebih dahulu!');
            if (!this.selectedLockers[0].session) return alert('Silakan input Fasilitas terlebih dahulu!');
            this.roomSearchQuery = '';
            this.selectedRoomId = this.selectedLockers[0].session?.room_id || null;
            try {
                const res = await fetch('/api/gro/rooms', { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (json.success) {
                    this.availableRooms = json.data;
                    this.isRoomModalOpen = true;
                }
            } catch (e) { console.error(e); }
        },

        get filteredRooms() {
            if (!this.roomSearchQuery) return this.availableRooms;
            return this.availableRooms.filter(r => r.name.toLowerCase().includes(this.roomSearchQuery.toLowerCase()));
        },

        selectRoom(room) { this.selectedRoomId = room.id; },

        async submitRoom() {
            try {
                const payload = {
                    wristband_ids: this.selectedLockers.map(l => l.wristband_id),
                    room_id: this.selectedRoomId
                };
                const res = await fetch('/api/gro/assign-room', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.success) {
                    alert(json.message);
                    this.isRoomModalOpen = false;
                    this.fetchLockers(); 
                } else { alert('Gagal: ' + json.message); }
            } catch (e) { console.error(e); }
        },

        async openTherapistModal() {
            if (this.selectedLockers.length === 0) return alert('Pilih locker terlebih dahulu!');
            if (!this.selectedLockers[0].session) return alert('Silakan input Fasilitas terlebih dahulu!');
            this.therapistSearchQuery = '';
            
            if (this.selectedLockers[0].session.therapists) {
                this.selectedTherapists = [...this.selectedLockers[0].session.therapists];
            } else {
                this.selectedTherapists = [];
            }

            try {
                const res = await fetch('/api/gro/therapists', { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (json.success) {
                    this.availableTherapists = json.data;
                    this.selectedTherapists.forEach(selected => {
                        if (!this.availableTherapists.some(a => a.id === selected.id)) {
                            this.availableTherapists.push(selected);
                        }
                    });
                    this.isTherapistModalOpen = true;
                }
            } catch (e) { console.error(e); }
        },

        get filteredTherapists() {
            let filtered = this.availableTherapists;
            const selectedIds = this.selectedTherapists.map(t => t.id);
            filtered = filtered.filter(t => !selectedIds.includes(t.id));
            if (this.therapistSearchQuery) {
                const q = this.therapistSearchQuery.toLowerCase();
                filtered = filtered.filter(t => t.name.toLowerCase().includes(q) || t.therapist_code.toLowerCase().includes(q));
            }
            return filtered;
        },

        addTherapistToCart(therapist) { this.selectedTherapists.push(therapist); },
        removeTherapistFromCart(index) { this.selectedTherapists.splice(index, 1); },

        async submitTherapists() {
            try {
                const payload = {
                    wristband_ids: this.selectedLockers.map(l => l.wristband_id),
                    therapist_ids: this.selectedTherapists.map(t => t.id)
                };
                const res = await fetch('/api/gro/assign-therapists', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.success) {
                    alert(json.message);
                    this.isTherapistModalOpen = false;
                    this.fetchLockers(); 
                } else { alert('Gagal: ' + json.message); }
            } catch (e) { console.error(e); }
        },

        // --- FUNGSI F&B ---
        get filteredFnbMenus() {
            let menus = this.fnbMenus;
            if (this.fnbCategory !== 'SEMUA') {
                menus = menus.filter(m => m.category === this.fnbCategory);
            }
            if (this.fnbSearchQuery) {
                const q = this.fnbSearchQuery.toLowerCase();
                menus = menus.filter(m => m.name.toLowerCase().includes(q));
            }
            return menus;
        },

        async openFnbModal() {
            if (this.selectedLockers.length === 0) return alert('Pilih locker terlebih dahulu!');
            if (!this.selectedLockers[0].session) return alert('Silakan input Fasilitas terlebih dahulu!');
            
            this.fnbCategory = 'SEMUA';
            this.fnbSearchQuery = '';
            this.fnbCart = [];
            this.fnbHistory = []; 
            this.isFnbModalOpen = true;

            try {
                // Ambil riwayat pesanan
                const resHistory = await fetch(`/api/gro/fnb-orders/${this.selectedLockers[0].wristband_id}`);
                const jsonHistory = await resHistory.json();
                if (jsonHistory.success) {
                    this.fnbHistory = jsonHistory.data;
                }

                // Ambil Master Data Menu dari Database
                const resMenu = await fetch('/api/gro/menus', { headers: { 'Accept': 'application/json' } });
                const jsonMenu = await resMenu.json();
                if (jsonMenu.success) {
                    this.fnbMenus = jsonMenu.data;
                }
            } catch (e) { console.error(e); }
        },

        addToFnbCart(menu) {
            if (menu.is_sold_out_86) return alert('Maaf, menu ini sedang habis (86).');
            const existingItem = this.fnbCart.find(i => i.id === menu.id);
            if (existingItem) {
                existingItem.qty += 1;
            } else {
                this.fnbCart.push({ ...menu, qty: 1 }); 
            }
        },

        removeFromFnbCart(index) { this.fnbCart.splice(index, 1); },
        increaseFnbQty(index) { this.fnbCart[index].qty += 1; },
        decreaseFnbQty(index) {
            if (this.fnbCart[index].qty > 1) {
                this.fnbCart[index].qty -= 1;
            } else {
                this.removeFromFnbCart(index);
            }
        },

        get fnbHistoryTotal() {
            return this.fnbHistory
                .filter(h => h.status !== 'CANCELLED') // Abaikan yang dibatalkan
                .reduce((total, h) => total + parseFloat(h.subtotal || 0), 0);
        },
        get fnbCartTotal() {
            return this.fnbCart.reduce((total, item) => total + (parseFloat(item.price) * item.qty), 0);
        },

        async submitFnbOrder() {
            if (this.fnbCart.length === 0) return;

            try {
                const payload = {
                    wristband_id: this.selectedLockers[0].wristband_id,
                    items: this.fnbCart
                };

                const res = await fetch('/api/gro/fnb-orders', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(payload)
                });

                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.fnbCart = []; 
                    
                    const resHistory = await fetch(`/api/gro/fnb-orders/${this.selectedLockers[0].wristband_id}`);
                    const jsonHistory = await resHistory.json();
                    if (jsonHistory.success) {
                        this.fnbHistory = jsonHistory.data;
                    }
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },

        async cancelFnbOrder(id) {
            if (!confirm('Yakin ingin membatalkan pesanan ini?')) return;

            try {
                const res = await fetch(`/api/gro/fnb-orders/${id}/cancel`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });

                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    // Refresh data riwayat agar status berubah jadi CANCELLED
                    const resHistory = await fetch(`/api/gro/fnb-orders/${this.selectedLockers[0].wristband_id}`);
                    const jsonHistory = await resHistory.json();
                    if (jsonHistory.success) {
                        this.fnbHistory = jsonHistory.data;
                    }
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },

        async cancelSession() {
            if (!this.isScanned) {
                return alert('Pilih Locker yang memiliki sesi aktif terlebih dahulu!');
            }
            if (!confirm('Yakin ingin menghentikan sesi ini? Kamar & Terapis akan dibebaskan, namun TAGIHAN AKAN TETAP MASUK KE KASIR. Lanjutkan?')) return;
            
            try {
                const wristbandId = this.selectedLockers.length > 0 ? this.selectedLockers[0].wristband_id : this.selectedLocker.wristband_id;
                
                const res = await fetch('/api/gro/cancel-session', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({ wristband_id: wristbandId })
                });
                
                const text = await res.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error("Server Error (Bukan JSON):", text);
                    return alert('Terjadi error di server. Cek console browser.');
                }
                
                if (json.success) {
                    alert(json.message);
                    this.selectedLocker = null;
                    this.selectedLockers = [];
                    this.isScanned = false;
                    this.scannedWristbandIds = this.scannedWristbandIds.filter(id => id !== String(wristbandId));
                    this.fetchLockers();
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },

        // --- FUNGSI EXTEND SESI ---
        openExtendModal() {
            if (!this.selectedLocker || !this.selectedLocker.session) {
                return alert('Locker ini belum memiliki sesi treatment aktif!');
            }
            this.extendMinutes = 30; // Default
            this.isExtendModalOpen = true;
        },

        async submitExtend() {
            const btn = document.getElementById('btn-extend-submit');
            btn.disabled = true;
            btn.innerHTML = 'Memproses...';

            try {
                const res = await fetch('/api/gro/extend', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        wristband_id: this.selectedLocker.wristband_id,
                        additional_minutes: this.extendMinutes
                    })
                });
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.isExtendModalOpen = false;
                    this.fetchLockers();
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            } finally {
                btn.disabled = false;
                btn.innerHTML = 'KONFIRMASI EXTEND';
            }
        },

        async updateStatus(status) {
            if (this.selectedLockers.length === 0) return alert('Pilih locker dulu!');
            
            // Map 'PROGRESSING' (UI) ke 'ONGOING' (Database)
            const dbStatus = status === 'PROGRESSING' ? 'ONGOING' : 'FINISHING';
            const wristbandId = this.selectedLockers[0].wristband_id;

            try {
                const res = await fetch('/api/gro/update-status', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        wristband_id: wristbandId,
                        status: dbStatus
                    })
                });
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    this.fetchLockers(); // Refresh tampilan
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },

        openBookingModal() { this.fetchBookings(); this.isBookingListOpen = true; },

        openBookingForm() {
            this.bookingForm = {
                customer_name: '', pax: 1, customer_type: 'REGULAR', booking_date: new Date().toISOString().split('T')[0],
                hour: '', minute: '', package_id: '', therapist_id: '', room_id: ''
            };
            this.isBookingFormOpen = true;
        },

        async fetchBookings() {
            try {
                const res = await fetch('/api/gro/bookings', { headers: { 'Accept': 'application/json' } });
                const json = await res.json();
                if (json.success) this.bookings = json.data;
            } catch (e) { console.error("Gagal ambil data booking:", e); }
        },

        async cancelBooking(id) {
            if (!confirm('Yakin ingin membatalkan booking ini?')) return;
            try {
                const res = await fetch(`/api/gro/bookings/${id}/cancel`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                const json = await res.json();
                if (json.success) { alert(json.message); this.fetchBookings(); } else { alert('Gagal: ' + json.message); }
            } catch (e) { console.error(e); alert('Error koneksi ke server'); }
        },

        async submitBooking() {
            if (!this.bookingForm.customer_name || !this.bookingForm.hour || !this.bookingForm.minute) return alert('Nama Tamu, Jam, dan Menit wajib diisi!');
            const finalBookingTime = `${this.bookingForm.hour}:${this.bookingForm.minute}:00`;
            const payload = {
                customer_name: this.bookingForm.customer_name, pax: this.bookingForm.pax, customer_type: this.bookingForm.customer_type,
                booking_date: this.bookingForm.booking_date, booking_time: finalBookingTime, 
                package_id: this.bookingForm.package_id || null, therapist_id: this.bookingForm.therapist_id || null, room_id: this.bookingForm.room_id
            };
            try {
                const res = await fetch('/api/gro/bookings', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();
                if (json.success) { alert(json.message); this.isBookingFormOpen = false; this.fetchBookings(); } else { alert('Gagal: ' + json.message); }
            } catch (e) { console.error(e); alert('Error koneksi ke server'); }
        },

        startClock() {
            const update = () => {
                const now = new Date();
                this.currentTime = now.toLocaleTimeString('id-ID', { hour12: false }).replace(/\./g, ':');
                this.currentDate = now.toLocaleDateString('id-ID', { weekday: 'long', day: '2-digit', month: 'short', year: 'numeric' });
            };
            update(); setInterval(update, 1000);
        },

        formatTime(timeString) {
            if (!timeString) return '';
            return timeString.substring(0, 5);
        }
    }
}
</script>
@endpush