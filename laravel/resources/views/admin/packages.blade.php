@extends('layouts.app')

@section('title', 'Master Data - Paket Treatment')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="packageApp()">
    
    <!-- ================= HEADER ================= -->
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

    <!-- ================= TAB NAVIGASI ADMIN ================= -->
    @include('admin.partials.nav')

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Katalog Paket Treatment</h2>
                    <p class="text-sm text-slate-500">Kelola harga, durasi, dan kategori paket.</p>
                </div>
                <button @click="openAddModal()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Paket
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-sm font-bold text-slate-600">
                            <th class="p-4">Nama Paket</th>
                            <th class="p-4">Kategori</th>
                            <th class="p-4">Tipe</th>
                            <th class="p-4">Durasi</th>
                            <th class="p-4">Harga</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($packages as $pkg)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold text-slate-800">{{ $pkg->name }}</td>
                            <td class="p-4 text-slate-600 text-sm">{{ $pkg->category }}</td>
                            <td class="p-4">
                                <span class="text-[10px] uppercase tracking-wider font-extrabold px-2 py-1 rounded border 
                                    @if($pkg->type === 'TWIN') bg-purple-100 text-purple-700 border-purple-200
                                    @else bg-emerald-100 text-emerald-700 border-emerald-200 @endif">
                                    {{ $pkg->type }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-600 text-sm">{{ $pkg->duration_minutes }} Menit</td>
                            <td class="p-4 text-slate-800 font-bold text-sm">Rp {{ number_format($pkg->price, 0, ',', '.') }}</td>
                            <td class="p-4 text-right">
                                <button @click="openEditModal({{ $pkg->toJson() }})" class="text-blue-600 hover:text-blue-800 font-bold text-xs mr-3 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</button>
                                <button @click="deletePackage({{ $pkg->id }})" class="text-red-600 hover:text-red-800 font-bold text-xs bg-red-50 hover:bg-red-100 px-2 py-1 rounded transition">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- ================= MODAL PAKET ================= -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-900" x-text="isEdit ? 'Edit Paket' : 'Tambah Paket Baru'"></h2>
                </div>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Paket</label>
                    <input type="text" x-model="form.name" placeholder="Contoh: REFLEXY 60" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori</label>
                        <select x-model="form.category" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="REFLEXY">REFLEXY</option>
                            <option value="DELUXE">DELUXE</option>
                            <option value="VIP">VIP</option>
                            <option value="PRINCESS">PRINCESS</option>
                            <option value="EMPEROR">EMPEROR</option>
                            <option value="ADD-ON">ADD-ON</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Tipe</label>
                        <select x-model="form.type" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                            <option value="SINGLE">SINGLE</option>
                            <option value="TWIN">TWIN</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Durasi (Menit)</label>
                        <input type="number" x-model="form.duration_minutes" min="0" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Harga (Rp)</label>
                        <input type="number" x-model="form.price" min="0" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 shrink-0">
                <button @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                <button @click="submitForm()" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold shadow-sm transition">Simpan Data</button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function packageApp() {
    return {
        isModalOpen: false,
        isEdit: false,
        form: { id: null, name: '', category: 'REFLEXY', type: 'SINGLE', duration_minutes: 60, price: 0 },

        openAddModal() {
            this.isEdit = false;
            this.form = { id: null, name: '', category: 'REFLEXY', type: 'SINGLE', duration_minutes: 60, price: 0 };
            this.isModalOpen = true;
        },

        openEditModal(pkg) {
            this.isEdit = true;
            this.form = {
                id: pkg.id,
                name: pkg.name,
                category: pkg.category,
                type: pkg.type,
                duration_minutes: pkg.duration_minutes,
                price: pkg.price
            };
            this.isModalOpen = true;
        },

        async submitForm() {
            if (!this.form.name || !this.form.price) {
                return alert('Nama dan Harga wajib diisi!');
            }

            const url = this.isEdit ? `/admin/packages/${this.form.id}` : '/admin/packages';
            const method = this.isEdit ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(this.form)
                });
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                    location.reload();
                } else {
                    alert('Gagal: ' + (json.message || 'Validation Error'));
                }
            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan pada server.');
            }
        },

        async deletePackage(id) {
            if (!confirm('Yakin ingin menghapus paket ini?')) return;
            try {
                const res = await fetch(`/admin/packages/${id}`, {
                    method: 'DELETE',
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
                });
                const json = await res.json();
                if (json.success) {
                    location.reload();
                } else {
                    alert(json.message);
                }
            } catch (e) {
                console.error(e);
            }
        }
    }
}
</script>
@endpush