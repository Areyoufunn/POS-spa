@extends('layouts.app')

@section('title', 'KDS Bar')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="kdsApp()" x-init="init()">
    
    <!-- HEADER / TOP BAR -->
    <div class="bg-white border-b border-slate-200 p-4 sm:px-6 flex items-center justify-between shrink-0 shadow-sm">
        <!-- KIRI: Logo & Judul -->
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-slate-900 text-white font-bold flex items-center justify-center shadow-sm">
                BAR
            </div>
            <div>
                <h1 class="text-lg font-bold text-slate-900 leading-tight">Kitchen Display System</h1>
                <p class="text-xs text-slate-500">Pantau dan proses pesanan F&B secara real-time</p>
            </div>
        </div>

        <!-- KANAN: Jam & Tombol Input -->
        <div class="flex items-center gap-5">
            <div class="text-right">
                <p class="text-xl font-bold text-slate-900 font-mono" x-text="currentTime"></p>
            </div>
            <button @click="openInputModal()" class="px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-lg font-bold text-sm shadow-md transition flex items-center gap-2 active:scale-95">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                Input Pesanan
            </button>
        </div>
    </div>

    <!-- KANBAN BOARD -->
    <div class="flex-1 p-4 sm:p-6 overflow-hidden flex flex-col lg:flex-row gap-6">
        
        <!-- KOLOM 1: PESANAN BARU (NEW) -->
        <div class="flex-1 bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">
            <div class="p-4 bg-blue-50 border-b border-blue-100 flex justify-between items-center shrink-0">
                <h2 class="font-bold text-blue-800 flex items-center gap-2">
                    <span class="relative flex h-3 w-3">
                      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-blue-400 opacity-75"></span>
                      <span class="relative inline-flex rounded-full h-3 w-3 bg-blue-500"></span>
                    </span>
                    Pesanan Baru (NEW)
                </h2>
                <span class="bg-blue-600 text-white text-xs font-bold px-2.5 py-1 rounded-full" x-text="newOrders.length"></span>
            </div>
            
            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50">
                <template x-if="newOrders.length === 0">
                    <div class="h-full flex flex-col items-center justify-center text-slate-400 italic py-10">
                        <svg class="w-12 h-12 mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                        Belum ada pesanan baru.
                    </div>
                </template>

                <template x-for="order in newOrders" :key="order.id">
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition">
                        <div class="flex justify-between items-start mb-3 border-b border-slate-100 pb-2">
                            <div class="flex items-center gap-2">
                                <span class="text-2xl font-black text-slate-800 font-mono" x-text="'#' + String(order.wristband_id).padStart(2, '0')"></span>
                                <!-- Badge Tujuan Antar -->
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider border"
                                    :class="order.room_name === 'LOUNGE' ? 'bg-slate-100 text-slate-600 border-slate-300' : 'bg-indigo-100 text-indigo-700 border-indigo-300'"
                                    x-text="order.room_name">
                                </span>
                            </div>
                            <span class="text-xs text-slate-500 font-mono font-semibold" x-text="order.created_at_formatted"></span>
                        </div>
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-base font-bold text-slate-900" x-text="order.menu_item?.name || 'Unknown'"></p>
                                <p class="text-xs text-slate-500 mt-0.5">Kategori: <span x-text="order.menu_item?.category || '-'"></span></p>
                            </div>
                            <div class="w-12 h-12 bg-blue-50 text-blue-700 rounded-xl flex items-center justify-center font-black text-xl border border-blue-100">
                                <span x-text="order.qty"></span>
                            </div>
                        </div>
                        <button @click="updateStatus(order.id, 'IN_PROGRESS')" 
                                :disabled="processingId === order.id"
                                class="w-full py-3 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white font-bold rounded-xl transition shadow-sm active:scale-95 flex items-center justify-center gap-2">
                            <template x-if="processingId !== order.id">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    Proses Pesanan
                                </div>
                            </template>
                            <template x-if="processingId === order.id">
                                <span>Memproses...</span>
                            </template>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <!-- KOLOM 2: SEDANG DIBUAT (IN PROGRESS) -->
        <div class="flex-1 bg-white rounded-2xl border border-slate-200 shadow-sm flex flex-col overflow-hidden">
            <div class="p-4 bg-amber-50 border-b border-amber-100 flex justify-between items-center shrink-0">
                <h2 class="font-bold text-amber-800 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    Sedang Dibuat (IN PROGRESS)
                </h2>
                <span class="bg-amber-500 text-white text-xs font-bold px-2.5 py-1 rounded-full" x-text="inProgressOrders.length"></span>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50">
                <template x-if="inProgressOrders.length === 0">
                    <div class="h-full flex flex-col items-center justify-center text-slate-400 italic py-10">
                        <svg class="w-12 h-12 mb-3 text-slate-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                        Tidak ada pesanan yang sedang dibuat.
                    </div>
                </template>

                <template x-for="order in inProgressOrders" :key="order.id">
                    <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm hover:shadow-md transition border-l-4 border-l-amber-400">
                        <div class="flex justify-between items-start mb-3 border-b border-slate-100 pb-2">
                           <div class="flex items-center gap-2">
                                <span class="text-2xl font-black text-slate-800 font-mono" x-text="'#' + String(order.wristband_id).padStart(2, '0')"></span>
                                <!-- Badge Tujuan Antar -->
                                <span class="px-2 py-1 rounded text-[10px] font-bold uppercase tracking-wider border"
                                    :class="order.room_name === 'LOUNGE' ? 'bg-slate-100 text-slate-600 border-slate-300' : 'bg-indigo-100 text-indigo-700 border-indigo-300'"
                                    x-text="order.room_name">
                                </span>
                            </div>
                            <span class="text-xs text-slate-500 font-mono font-semibold" x-text="order.created_at_formatted"></span>
                        </div>
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-base font-bold text-slate-900" x-text="order.menu_item?.name || 'Unknown'"></p>
                                <p class="text-xs text-slate-500 mt-0.5">Kategori: <span x-text="order.menu_item?.category || '-'"></span></p>
                            </div>
                            <div class="w-12 h-12 bg-amber-50 text-amber-700 rounded-xl flex items-center justify-center font-black text-xl border border-amber-100">
                                <span x-text="order.qty"></span>
                            </div>
                        </div>
                        <button @click="updateStatus(order.id, 'DONE')" 
                                :disabled="processingId === order.id"
                                class="w-full py-3 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white font-bold rounded-xl transition shadow-sm active:scale-95 flex items-center justify-center gap-2">
                            <template x-if="processingId !== order.id">
                                <div class="flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Selesai & Antar
                                </div>
                            </template>
                            <template x-if="processingId === order.id">
                                <span>Menyelesaikan...</span>
                            </template>
                        </button>
                    </div>
                </template>
            </div>
        </div>

    </div>

    <!-- ================= MODAL INPUT PESANAN BAR ================= -->
    <div x-show="isInputModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm p-4" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-5xl rounded-2xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]" @click.away="isInputModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Input Pesanan F&B</h2>
                    <p class="text-sm text-slate-500">Pilih Locker Tujuan & Menu</p>
                </div>
                <button @click="isInputModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="flex flex-1 overflow-hidden">
                <!-- KIRI: Katalog Menu -->
                <div class="flex-1 flex flex-col border-r border-slate-200 bg-slate-50">
                    <!-- Pilih Locker -->
                    <div class="p-4 bg-white border-b border-slate-200 shrink-0">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5 uppercase">Kirim ke Locker (Tamu):</label>
                        <select x-model="form.wristband_id" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm font-bold bg-blue-50 text-blue-900 focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Pilih Locker --</option>
                            <template x-for="locker in activeLockers" :key="locker.id">
                                <option :value="locker.id" x-text="`#${locker.locker_number} - ${locker.customer_name} (${locker.room_name})`"></option>
                            </template>
                        </select>
                    </div>

                    <!-- Search & Kategori -->
                    <div class="p-4 bg-white border-b border-slate-200 shrink-0 space-y-3">
                        <div class="relative">
                            <input type="text" x-model="searchQuery" placeholder="Cari menu..." class="w-full pl-10 pr-4 py-2 border border-slate-300 rounded-lg text-sm">
                            <svg class="w-5 h-5 absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                        <div class="flex gap-2 overflow-x-auto pb-1">
                            <template x-for="cat in categories">
                                <button @click="activeCategory = cat" 
                                        :class="activeCategory === cat ? 'bg-slate-900 text-white border-slate-900' : 'bg-white text-slate-600 border-slate-300'"
                                        class="px-4 py-1.5 rounded-full text-xs font-bold border transition whitespace-nowrap" x-text="cat">
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Grid Menu -->
                    <div class="flex-1 overflow-y-auto p-4">
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                            <template x-for="menu in filteredMenus" :key="menu.id">
                                <div @click="addToCart(menu)" class="bg-white rounded-xl border border-slate-200 p-3 shadow-sm hover:shadow-md cursor-pointer transition flex flex-col justify-between group"
                                     :class="menu.is_sold_out_86 ? 'opacity-50 cursor-not-allowed' : ''">
                                    <div>
                                        <span class="text-[9px] font-extrabold px-1.5 py-0.5 rounded bg-slate-100 text-slate-500 uppercase" x-text="menu.category"></span>
                                        <h3 class="font-bold text-slate-900 text-sm mt-1" x-text="menu.name"></h3>
                                    </div>
                                    <div class="flex justify-between items-center mt-3 pt-2 border-t border-slate-100">
                                        <p class="font-bold text-sm" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(menu.price)"></p>
                                        <div class="w-6 h-6 rounded-full bg-blue-50 text-blue-600 flex items-center justify-center group-hover:bg-blue-600 group-hover:text-white transition" x-show="!menu.is_sold_out_86">+</div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>

                <!-- KANAN: Keranjang -->
                <div class="w-[320px] bg-white flex flex-col shrink-0">
                    <div class="p-4 border-b border-slate-200 bg-slate-100">
                        <h3 class="font-bold text-slate-900">Daftar Pesanan</h3>
                    </div>
                    <div class="flex-1 overflow-y-auto p-4 space-y-3">
                        <template x-if="cart.length === 0">
                            <p class="text-xs text-slate-400 italic text-center py-10">Belum ada item.</p>
                        </template>
                        <template x-for="(item, index) in cart" :key="item.id">
                            <div class="bg-slate-50 p-3 rounded-lg border border-slate-200 flex justify-between items-start">
                                <div>
                                    <p class="font-bold text-sm text-slate-900" x-text="item.name"></p>
                                    <p class="text-xs text-blue-600 font-bold" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(item.price)"></p>
                                </div>
                                <div class="flex items-center gap-2">
                                    <button @click="item.qty > 1 ? item.qty-- : removeFromCart(index)" class="w-6 h-6 bg-slate-200 rounded font-bold">-</button>
                                    <span class="text-sm font-bold w-4 text-center" x-text="item.qty"></span>
                                    <button @click="item.qty++" class="w-6 h-6 bg-blue-100 text-blue-700 rounded font-bold">+</button>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="p-4 border-t border-slate-200 bg-slate-50">
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm font-bold text-slate-600">Total:</span>
                            <span class="text-lg font-black" x-text="'Rp ' + new Intl.NumberFormat('id-ID').format(cartTotal)"></span>
                        </div>
                        <button @click="submitOrder()" :disabled="cart.length === 0 || !form.wristband_id || isSubmitting" class="w-full py-3 bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white rounded-xl font-bold transition flex items-center justify-center">
                            <template x-if="!isSubmitting">
                                <span>Kirim Pesanan</span>
                            </template>
                            <template x-if="isSubmitting">
                                <span>Mengirim...</span>
                            </template>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
    function kdsApp() {
        return {
            orders: [],
            currentTime: '',
            
            // State Loading
            processingId: null,
            isSubmitting: false,
            
            // State Modal Input
            isInputModalOpen: false,
            activeLockers: [],
            menus: [],
            categories: ['SEMUA', 'JUICE', 'FOOD', 'SNACK', 'SOFT DRINK', 'ROKOK'],
            activeCategory: 'SEMUA',
            searchQuery: '',
            cart: [],
            form: { wristband_id: '' },

            // State Audio
            prevNewOrderCount: 0,

        init() {
            this.startClock();
            this.fetchOrders(); // Panggil sekali saat pertama load
            
            // Dengarkan update dari Laravel Reverb
            window.Echo.channel('kds')
                .listen('KdsUpdated', (e) => {
                    console.log('Real-time update received:', e.message);
                    
                    // Cek apakah ini pesanan baru untuk memicu suara
                    let currentNewCount = this.orders.filter(o => o.status === 'NEW').length;
                    
                    this.fetchOrders().then(() => {
                        let newCountAfterFetch = this.orders.filter(o => o.status === 'NEW').length;
                        if (newCountAfterFetch > currentNewCount) {
                            this.playAudioAlert();
                        }
                    });
                });
        },
            startClock() {
                const update = () => {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('id-ID', { hour12: false }).replace(/\./g, ':');
                };
                update(); setInterval(update, 1000);
            },

            async fetchOrders() {
                try {
                    const res = await fetch('/api/bar/orders', { headers: { 'Accept': 'application/json' } });
                    const json = await res.json();
                    
                    if (json.success) {
                        this.orders = json.data.map(o => {
                            const date = new Date(o.created_at);
                            return {
                                ...o,
                                created_at_formatted: date.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' })
                            };
                        });

                        // Cek apakah ada pesanan baru untuk memicu suara
                        let currentNewCount = this.orders.filter(o => o.status === 'NEW').length;
                        if (currentNewCount > this.prevNewOrderCount && this.prevNewOrderCount !== 0) {
                            this.playAudioAlert();
                        }
                        this.prevNewOrderCount = currentNewCount;
                    }
                } catch (e) {
                    console.error("Gagal ambil pesanan:", e);
                }
            },

            playAudioAlert() {
                try {
                    const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                    const oscillator = audioCtx.createOscillator();
                    const gainNode = audioCtx.createGain();
                    
                    oscillator.type = 'sine';
                    oscillator.frequency.setValueAtTime(880, audioCtx.currentTime); // Nada A5
                    oscillator.frequency.setValueAtTime(1046.50, audioCtx.currentTime + 0.1); // Nada C6
                    
                    gainNode.gain.setValueAtTime(0.5, audioCtx.currentTime);
                    gainNode.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.4);
                    
                    oscillator.connect(gainNode);
                    gainNode.connect(audioCtx.destination);
                    
                    oscillator.start();
                    oscillator.stop(audioCtx.currentTime + 0.4);
                } catch (e) {
                    console.log('Audio tidak didukung browser');
                }
            },

            get newOrders() {
                return this.orders.filter(o => o.status === 'NEW');
            },

            get inProgressOrders() {
                return this.orders.filter(o => o.status === 'IN_PROGRESS');
            },

            async updateStatus(id, newStatus) {
                this.processingId = id; // Aktifkan loading state
                try {
                    const res = await fetch(`/api/bar/orders/${id}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({ status: newStatus })
                    });
                    
                    const json = await res.json();
                    if (json.success) {
                        this.fetchOrders();
                    } else {
                        alert('Gagal update status');
                    }
                } catch (e) {
                    console.error(e);
                } finally {
                    this.processingId = null; // Matikan loading state
                }
            },

            // --- FUNGSI INPUT PESANAN BAR ---
            async openInputModal() {
                this.cart = [];
                this.form.wristband_id = '';
                this.searchQuery = '';
                this.activeCategory = 'SEMUA';
                this.isInputModalOpen = true;

                try {
                    const resLocker = await fetch('/api/bar/lockers', { headers: { 'Accept': 'application/json' } });
                    const jsonLocker = await resLocker.json();
                    if (jsonLocker.success) this.activeLockers = jsonLocker.data;

                    const resMenu = await fetch('/api/bar/menus', { headers: { 'Accept': 'application/json' } });
                    const jsonMenu = await resMenu.json();
                    if (jsonMenu.success) this.menus = jsonMenu.data;
                } catch (e) { console.error(e); }
            },

            get filteredMenus() {
                let filtered = this.menus;
                if (this.activeCategory !== 'SEMUA') {
                    filtered = filtered.filter(m => m.category === this.activeCategory);
                }
                if (this.searchQuery) {
                    filtered = filtered.filter(m => m.name.toLowerCase().includes(this.searchQuery.toLowerCase()));
                }
                return filtered;
            },

            addToCart(menu) {
                if (menu.is_sold_out_86) return alert('Menu ini sedang habis (86).');
                const existing = this.cart.find(i => i.id === menu.id);
                if (existing) {
                    existing.qty += 1;
                } else {
                    this.cart.push({ ...menu, qty: 1 });
                }
            },

            removeFromCart(index) { this.cart.splice(index, 1); },
            
            get cartTotal() {
                return this.cart.reduce((total, item) => total + (parseFloat(item.price) * item.qty), 0);
            },

            async submitOrder() {
                if (this.cart.length === 0 || !this.form.wristband_id) return;

                this.isSubmitting = true;
                try {
                    const res = await fetch('/api/bar/orders', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                        body: JSON.stringify({ wristband_id: this.form.wristband_id, items: this.cart })
                    });
                    const json = await res.json();
                    
                    if (json.success) {
                        alert(json.message);
                        this.isInputModalOpen = false;
                        this.fetchOrders();
                    } else {
                        alert('Gagal: ' + json.message);
                    }
                } catch (e) { 
                    console.error(e); 
                } finally {
                    this.isSubmitting = false;
                }
            }
        }
    }
</script>
@endpush