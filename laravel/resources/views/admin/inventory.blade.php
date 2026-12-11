@extends('layouts.app')

@section('title', 'Master Data - Stok Barang')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="invApp()">
    <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-4 sm:px-6 shrink-0 z-30">
        <!-- Copy Header dari Menu -->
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

    <!-- Copy Tab Navigasi dari Menu (Ubah active state ke Stok Barang) -->
    <!-- ================= TAB NAVIGASI ADMIN ================= -->
    @include('admin.partials.nav')

    <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Daftar Stok Barang</h2>
                    <p class="text-sm text-slate-500">Kelola stok bahan baku (HPP).</p>
                </div>
                <button @click="openAddModal()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Stok
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-sm font-bold text-slate-600">
                            <th class="p-4">Nama Barang</th>
                            <th class="p-4">Sisa Stok</th>
                            <th class="p-4">Satuan</th>
                            <th class="p-4">HPP (Rp)</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stocks as $item)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold text-slate-800">{{ $item->name }}</td>
                            <td class="p-4 text-slate-800 font-bold">{{ $item->qty }}</td>
                            <td class="p-4 text-slate-600 text-sm">{{ $item->unit }}</td>
                            <td class="p-4 text-slate-800 font-bold text-sm">Rp {{ number_format($item->current_cogs, 0, ',', '.') }}</td>
                            <td class="p-4 text-right">
                                <button @click="openEditModal({{ $item->toJson() }})" class="text-blue-600 hover:text-blue-800 font-bold text-xs mr-3 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</button>
                                <button @click="deleteItem({{ $item->id }})" class="text-red-600 hover:text-red-800 font-bold text-xs bg-red-50 hover:bg-red-100 px-2 py-1 rounded transition">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- MODAL STOK -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isModalOpen = false">
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <h2 class="text-lg font-bold text-slate-900" x-text="isEdit ? 'Edit Stok' : 'Tambah Stok Baru'"></h2>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-700"><svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg></button>
            </div>
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Barang</label>
                    <input type="text" x-model="form.name" placeholder="Contoh: ES BATU" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jumlah (Qty)</label>
                        <input type="number" x-model="form.qty" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Satuan</label>
                        <input type="text" x-model="form.unit" placeholder="Pcs / Liter" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">HPP / Modal (Rp)</label>
                    <input type="number" x-model="form.current_cogs" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
            </div>
            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 shrink-0">
                <button @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                <button @click="submitForm()" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">Simpan</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function invApp() {
    return {
        isModalOpen: false, isEdit: false,
        form: { id: null, name: '', qty: 0, unit: 'Pcs', current_cogs: 0 },
        openAddModal() { this.isEdit = false; this.form = { id: null, name: '', qty: 0, unit: 'Pcs', current_cogs: 0 }; this.isModalOpen = true; },
        openEditModal(item) { this.isEdit = true; this.form = { id: item.id, name: item.name, qty: item.qty, unit: item.unit, current_cogs: item.current_cogs }; this.isModalOpen = true; },
        
        async submitForm() {
            if (!this.form.name || !this.form.qty) {
                return alert('Nama dan Jumlah wajib diisi!');
            }

            const url = this.isEdit ? `/admin/inventory/${this.form.id}` : '/admin/inventory';
            const method = this.isEdit ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json', // <-- Tambahan penting
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.form)
                });
                
                const text = await res.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error("Server Error:", text);
                    return alert(`Terjadi Error ${res.status} di server. Cek Console (F12) untuk detail.`);
                }
                
                if (json.success) {
                    alert(json.message);
                    location.reload();
                } else {
                    alert('Gagal: ' + (json.message || 'Validation Error'));
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },
    }
}
</script>
@endpush