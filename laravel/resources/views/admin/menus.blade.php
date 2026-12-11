@extends('layouts.app')

@section('title', 'Master Data - Menu F&B')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="menuApp()">
    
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
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Daftar Menu F&B</h2>
                    <p class="text-sm text-slate-500">Kelola menu untuk KDS Bar.</p>
                </div>
                <button @click="openAddModal()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Menu
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-sm font-bold text-slate-600">
                            <th class="p-4">Nama Menu</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Harga</th>
                            <th class="p-4">Status 86</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($menus as $menu)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold text-slate-800">{{ $menu->name }}</td>
                            <td class="p-4 text-slate-600 text-sm">{{ $menu->category }}</td>
                            <td class="p-4 font-bold text-slate-800 text-sm">Rp {{ number_format($menu->price, 0, ',', '.') }}</td>
                            <td class="p-4">
                                <button @click="toggle86({{ $menu->id }})" class="text-[10px] uppercase tracking-wider font-extrabold px-2 py-1 rounded border transition {{ $menu->is_sold_out_86 ? 'bg-rose-100 text-rose-700 border-rose-200 hover:bg-rose-200' : 'bg-emerald-100 text-emerald-700 border-emerald-200 hover:bg-emerald-200' }}">
                                    {{ $menu->is_sold_out_86 ? 'SOLD OUT (86)' : 'TERSEDIA' }}
                                </button>
                            </td>
                            <td class="p-4 text-right">
                                <button @click="openRecipeModal({{ $menu->id }}, '{{ $menu->name }}')" class="text-emerald-600 hover:text-emerald-800 font-bold text-xs mr-2 bg-emerald-50 hover:bg-emerald-100 px-2 py-1 rounded transition">Resep</button>
                                <button @click="openEditModal({{ $menu->toJson() }})" class="text-blue-600 hover:text-blue-800 font-bold text-xs mr-2 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</button>
                                <button @click="deleteMenu({{ $menu->id }})" class="text-red-600 hover:text-red-800 font-bold text-xs bg-red-50 hover:bg-red-100 px-2 py-1 rounded transition">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- ================= MODAL MENU ================= -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isModalOpen = false">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-slate-900" x-text="isEdit ? 'Edit Menu' : 'Tambah Menu Baru'"></h2>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-700"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Menu</label>
                    <input type="text" x-model="form.name" placeholder="Contoh: NASI GORENG" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                        <select x-model="form.category" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="JUICE">JUICE</option>
                            <option value="FOOD">FOOD</option>
                            <option value="SNACK">SNACK</option>
                            <option value="COFFEE & TEA">COFFEE & TEA</option>
                            <option value="SOFT DRINK">SOFT DRINK</option>
                            <option value="ROKOK">ROKOK</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga (Rp)</label>
                        <input type="number" x-model="form.price" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 shrink-0">
                <button @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                <button @click="submitForm()" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">Simpan</button>
            </div>
        </div>
    </div>

    <!-- ================= MODAL RESEP ================= -->
    <div x-show="isRecipeModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isRecipeModalOpen = false">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Resep: <span x-text="recipeMenuName"></span></h2>
                    <p class="text-xs text-slate-500">Atur bahan baku yang dipotong saat menu ini terjual.</p>
                </div>
                <button @click="isRecipeModalOpen = false" class="text-slate-400 hover:text-slate-700"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            
            <div class="p-6">
                <!-- Form Tambah Bahan -->
                <div class="flex gap-2 mb-4">
                    <select x-model="newRecipe.stock_item_id" class="flex-1 px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                        <option value="">-- Pilih Bahan Baku --</option>
                        @foreach(\App\Models\StockItem::all() as $stock)
                            <option value="{{ $stock->id }}">{{ $stock->name }} (Sisa: {{ $stock->qty }} {{ $stock->unit }})</option>
                        @endforeach
                    </select>
                    <input type="number" step="0.01" x-model="newRecipe.qty_needed" placeholder="Qty" class="w-24 px-3 py-2 border border-slate-300 rounded-lg text-sm">
                    <button @click="addRecipe()" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-bold transition">Tambah</button>
                </div>

                <!-- List Bahan -->
                <div class="border border-slate-200 rounded-lg overflow-hidden">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50 border-b border-slate-200">
                            <tr>
                                <th class="p-3 font-bold text-slate-600">Bahan Baku</th>
                                <th class="p-3 font-bold text-slate-600">Qty Dibutuhkan</th>
                                <th class="p-3 text-right"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-if="currentRecipes.length === 0">
                                <tr><td colspan="3" class="p-4 text-center text-slate-400 italic">Belum ada resep.</td></tr>
                            </template>
                            <template x-for="r in currentRecipes" :key="r.id">
                                <tr class="border-b border-slate-100">
                                    <td class="p-3 font-semibold text-slate-800" x-text="r.stock_item.name"></td>
                                    <td class="p-3 text-slate-600"><span x-text="r.qty_needed"></span> <span x-text="r.stock_item.unit"></span></td>
                                    <td class="p-3 text-right">
                                        <button @click="deleteRecipe(r.id)" class="text-red-500 hover:text-red-700 text-xs font-bold">Hapus</button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function menuApp() {
    return {
        // State Menu
        isModalOpen: false, 
        isEdit: false,
        form: { id: null, name: '', category: 'FOOD', price: 0 },

        // State Resep
        isRecipeModalOpen: false,
        recipeMenuId: null,
        recipeMenuName: '',
        currentRecipes: [],
        newRecipe: { stock_item_id: '', qty_needed: 1 },

        // Fungsi Menu
        openAddModal() { 
            this.isEdit = false; 
            this.form = { id: null, name: '', category: 'FOOD', price: 0 }; 
            this.isModalOpen = true; 
        },
        
        openEditModal(menu) { 
            this.isEdit = true; 
            this.form = { id: menu.id, name: menu.name, category: menu.category, price: menu.price }; 
            this.isModalOpen = true; 
        },
        
        async submitForm() {
            if (!this.form.name || !this.form.price) return alert('Nama dan Harga wajib diisi!');

            const url = this.isEdit ? `/admin/menus/${this.form.id}` : '/admin/menus';
            const method = this.isEdit ? 'PUT' : 'POST';
            
            try {
                const res = await fetch(url, { 
                    method: method, 
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }, 
                    body: JSON.stringify(this.form) 
                });
                const json = await res.json();
                if (json.success) { alert(json.message); location.reload(); } 
                else { alert('Gagal: ' + (json.message || 'Validasi Error')); }
            } catch (e) { console.error(e); alert('Error koneksi ke server'); }
        },
        
        async deleteMenu(id) {
            if (!confirm('Hapus menu ini?')) return;
            try {
                const res = await fetch(`/admin/menus/${id}`, { 
                    method: 'DELETE', 
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } 
                });
                const json = await res.json();
                if (json.success) location.reload(); 
                else alert(json.message);
            } catch (e) { console.error(e); }
        },
        
        async toggle86(id) {
            try {
                const res = await fetch(`/admin/menus/${id}/toggle-86`, { 
                    method: 'POST', 
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } 
                });
                const json = await res.json();
                if (json.success) location.reload(); 
                else alert(json.message);
            } catch (e) { console.error(e); }
        },

        // Fungsi Resep
        async openRecipeModal(id, name) {
            this.recipeMenuId = id;
            this.recipeMenuName = name;
            this.currentRecipes = [];
            this.newRecipe = { stock_item_id: '', qty_needed: 1 };
            this.isRecipeModalOpen = true;

            try {
                const res = await fetch(`/admin/menus/${id}/recipes`);
                const json = await res.json();
                if (json.success) this.currentRecipes = json.data;
            } catch (e) { console.error(e); }
        },

        async addRecipe() {
            if (!this.newRecipe.stock_item_id || !this.newRecipe.qty_needed) return alert('Pilih bahan dan isi Qty!');
            
            try {
                const res = await fetch(`/admin/menus/${this.recipeMenuId}/recipes`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                    body: JSON.stringify(this.newRecipe)
                });
                const json = await res.json();
                if (json.success) {
                    this.newRecipe = { stock_item_id: '', qty_needed: 1 };
                    this.openRecipeModal(this.recipeMenuId, this.recipeMenuName); // Refresh list
                } else { alert(json.message); }
            } catch (e) { console.error(e); }
        },

        async deleteRecipe(id) {
            if (!confirm('Hapus bahan ini dari resep?')) return;
            try {
                const res = await fetch(`/admin/recipes/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                const json = await res.json();
                if (json.success) this.openRecipeModal(this.recipeMenuId, this.recipeMenuName); // Refresh list
            } catch (e) { console.error(e); }
        }
    }
}
</script>
@endpush