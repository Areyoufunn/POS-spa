@extends('layouts.app')

@section('title', 'Manajemen Shift Kerja')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="shiftApp()">
    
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
                    <h2 class="text-xl font-bold text-slate-900">Shift Kerja Karyawan</h2>
                    <p class="text-sm text-slate-500">Atur jam masuk dan pulang untuk setiap shift.</p>
                </div>
                <button @click="openAddModal()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Shift
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-sm font-bold text-slate-600">
                            <th class="p-4">Nama Shift</th>
                            <th class="p-4">Jam Masuk</th>
                            <th class="p-4">Jam Pulang</th>
                            <th class="p-4">Tipe Shift</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($shifts as $shift)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold text-slate-800">{{ $shift->shift_name }}</td>
                            <td class="p-4 text-slate-600 font-mono">{{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }}</td>
                            <td class="p-4 text-slate-600 font-mono">{{ \Carbon\Carbon::parse($shift->end_time)->format('H:i') }}</td>
                            <td class="p-4">
                                @if($shift->is_closing_shift)
                                    <span class="text-[10px] uppercase tracking-wider font-extrabold px-2 py-1 rounded border bg-amber-100 text-amber-700 border-amber-200">Closing Shift</span>
                                @else
                                    <span class="text-[10px] uppercase tracking-wider font-extrabold px-2 py-1 rounded border bg-slate-100 text-slate-600 border-slate-300">Reguler</span>
                                @endif
                            </td>
                            <td class="p-4 text-right">
                                <button @click="openEditModal({{ $shift->toJson() }})" class="text-blue-600 hover:text-blue-800 font-bold text-xs mr-3 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</button>
                                <button @click="deleteShift({{ $shift->id }})" class="text-red-600 hover:text-red-800 font-bold text-xs bg-red-50 hover:bg-red-100 px-2 py-1 rounded transition">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- ================= MODAL SHIFT ================= -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-900" x-text="isEdit ? 'Edit Shift' : 'Tambah Shift Baru'"></h2>
                </div>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Shift</label>
                    <input type="text" x-model="form.shift_name" placeholder="Contoh: Shift Pagi" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Masuk</label>
                        <input type="time" x-model="form.start_time" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Jam Pulang (Estimasi)</label>
                        <input type="time" x-model="form.end_time" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                    </div>
                </div>

                <!-- Checkbox Closing Shift -->
                <div class="flex items-start gap-3 p-3 bg-amber-50 border border-amber-200 rounded-lg mt-2">
                    <input type="checkbox" id="is_closing_shift" x-model="form.is_closing_shift" class="w-5 h-5 mt-0.5 text-blue-600 rounded border-gray-300 focus:ring-blue-500 cursor-pointer">
                    <div>
                        <label for="is_closing_shift" class="text-sm font-bold text-slate-800 cursor-pointer block">Shift Closing (Sampai Tamu Terakhir)</label>
                        <p class="text-[10px] text-slate-600 leading-tight mt-1">Jika dicentang, jam pulang bersifat estimasi. Sistem tidak akan menghitung otomatis lembur/denda, murni mencatat jam pulang asli dari mesin absensi.</p>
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
function shiftApp() {
    return {
        isModalOpen: false,
        isEdit: false,
        form: { id: null, shift_name: '', start_time: '', end_time: '', is_closing_shift: false },

        openAddModal() {
            this.isEdit = false;
            this.form = { id: null, shift_name: '', start_time: '08:00', end_time: '16:00', is_closing_shift: false };
            this.isModalOpen = true;
        },

        openEditModal(shift) {
            this.isEdit = true;
            this.form = {
                id: shift.id,
                shift_name: shift.shift_name,
                start_time: shift.start_time.substring(0, 5), // Ambil HH:mm
                end_time: shift.end_time.substring(0, 5),     // Ambil HH:mm
                is_closing_shift: !!shift.is_closing_shift    // Konversi ke boolean
            };
            this.isModalOpen = true;
        },

        async submitForm() {
            if (!this.form.shift_name || !this.form.start_time || !this.form.end_time) {
                return alert('Semua kolom wajib diisi!');
            }

            const url = this.isEdit ? `/admin/shifts/${this.form.id}` : '/admin/shifts';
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
                    return alert(`Terjadi Error ${res.status} di server. Cek tab Console untuk detail.`);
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

        async deleteShift(id) {
            if (!confirm('Yakin ingin menghapus shift ini?')) return;
            try {
                const res = await fetch(`/admin/shifts/${id}`, {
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