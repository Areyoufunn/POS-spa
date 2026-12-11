@extends('layouts.app')

@section('title', 'Manajemen Karyawan')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="employeeApp()">
    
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
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">Logout</button>
            </form>
        </div>
    </header>

    <!-- NAVIGASI TAB -->
    @include('admin.partials.nav')

    <!-- ================= MAIN CONTENT ================= -->
    <main class="flex-1 p-4 sm:p-6 overflow-y-auto">
        <div class="max-w-7xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">Daftar Karyawan</h2>
                    <p class="text-sm text-slate-500">Tambah staf baru, atur role, dan profil fingerprint.</p>
                </div>
                <button @click="openAddModal()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Karyawan
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-sm font-bold text-slate-600">
                            <th class="p-4">NIK</th>
                            <th class="p-4">Nama Lengkap</th>
                            <th class="p-4">Role / Jabatan</th>
                            <th class="p-4">Cabang</th>
                            <th class="p-4">UID Fingerprint</th>
                            <th class="p-4">Status</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $emp)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-4 font-mono text-sm text-slate-600">{{ $emp->nik }}</td>
                            <td class="p-4 font-semibold text-slate-800">
                                {{ $emp->name }}
                                @if($emp->user_id) <span class="text-[9px] bg-blue-100 text-blue-700 px-1.5 py-0.5 rounded ml-1">Login</span> @endif
                            </td>
                            <td class="p-4 text-slate-600 text-sm">
                                {{ $emp->role }}
                                @if($emp->therapist_category)
                                    <span class="text-[9px] font-bold text-slate-500 block">({{ $emp->therapist_category }})</span>
                                @endif
                            </td>
                            <td class="p-4 text-slate-600 text-sm">
                                {{ $emp->branch ? $emp->branch->name : '-' }}
                            </td>
                            <td class="p-4 text-slate-500 text-xs font-mono">
                                @if($emp->attendance_uid)
                                    <span class="bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200" title="Attendance UID">F1: {{ $emp->attendance_uid }}</span>
                                @endif
                                @if($emp->room_uid)
                                    <span class="bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 ml-1" title="Room Entry UID">F2: {{ $emp->room_uid }}</span>
                                @endif
                                @if($emp->auth_uid)
                                    <span class="bg-slate-100 px-1.5 py-0.5 rounded border border-slate-200 ml-1" title="Auth UID">F3: {{ $emp->auth_uid }}</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="text-[10px] uppercase tracking-wider font-extrabold px-2 py-1 rounded border 
                                    @if($emp->status === 'AKTIF') bg-emerald-100 text-emerald-700 border-emerald-200 @else bg-rose-100 text-rose-700 border-rose-200 @endif">
                                    {{ $emp->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right">
                                <!-- TOMBOL SYNC FINGERPRINT -->
                                @if($emp->attendance_uid)
                                    <button @click="syncFinger({{ $emp->id }})" :disabled="isSubmitting" class="text-amber-600 hover:text-amber-800 font-bold text-xs mr-2 bg-amber-50 hover:bg-amber-100 px-2 py-1 rounded transition disabled:opacity-50" title="Kirim Ulang ke Mesin Finger">Sync</button>
                                @endif
                                
                                <button @click="openEditModal({{ $emp->toJson() }})" class="text-blue-600 hover:text-blue-800 font-bold text-xs mr-2 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</button>
                                <button @click="deleteEmp({{ $emp->id }})" :disabled="isSubmitting" class="text-red-600 hover:text-red-800 font-bold text-xs bg-red-50 hover:bg-red-100 px-2 py-1 rounded transition disabled:opacity-50">Hapus</button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- ================= MODAL KARYAWAN ================= -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-lg rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center shrink-0">
                <div>
                    <h2 class="text-lg font-bold text-slate-900" x-text="isEdit ? 'Edit Data Karyawan' : 'Tambah Karyawan Baru'"></h2>
                </div>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 space-y-4 max-h-[70vh] overflow-y-auto">
               <!-- Baris 1: NIK & No HP -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">NIK (Otomatis)</label>
                        <input type="text" x-model="form.nik" readonly placeholder="Akan di-generate sistem" class="w-full px-4 py-2.5 bg-slate-100 border border-slate-300 rounded-lg text-sm font-mono text-slate-500 cursor-not-allowed focus:ring-0">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">No HP</label>
                        <input type="text" x-model="form.phone" placeholder="08xxxx" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                    </div>
                </div>

                <!-- Baris 2: Nama & Cabang -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                        <input type="text" x-model="form.name" placeholder="Nama Karyawan" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Cabang (Outlet)</label>
                        <select x-model="form.branch_id" :disabled="isEdit" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-blue-500 disabled:opacity-50">
                            <option value="">-- Pilih Cabang --</option>
                            @foreach(\App\Models\Branch::all() as $branch)
                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Baris 3: Role & Kategori Terapis -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Role / Jabatan</label>
                        <select x-model="form.role" @change="onRoleChange()" :disabled="isEdit" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-blue-500 disabled:opacity-50">
                            <option value="Kasir">Kasir</option>
                            <option value="FO / GRO">FO / GRO</option>
                            <option value="Terapis">Terapis</option>
                            <option value="Bar / KDS">Bar / KDS</option>
                            <option value="OB / Waiters / Kitchen">OB / Waiters / Kitchen</option>
                            <option value="PR">PR (Public Relations)</option>
                            <option value="Accounting">Accounting</option>
                            <option value="Manager">Manager</option>
                            <option value="Admin">Admin</option>
                        </select>
                    </div>
                    <div x-show="form.role === 'Terapis'" style="display: none;">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Kategori Terapis</label>
                        <select x-model="form.therapist_category" :disabled="isEdit" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-blue-500 disabled:opacity-50">
                            <option value="HR">HR (Lokal)</option>
                            <option value="GS">GS</option>
                            <option value="China">China</option>
                            <option value="Reflex">Reflexology</option>
                        </select>
                    </div>
                </div>

                <p class="text-[10px] text-slate-500 italic" x-show="!isEdit">*Sistem akan otomatis membuatkan UID Fingerprint (Absensi, Room, Auth) dan akun login sesuai Role yang dipilih.</p>

                <!-- Field UID (Hanya tampil saat Edit) -->
                <div x-show="isEdit" class="bg-slate-50 border border-slate-200 rounded-lg p-3 mt-2 grid grid-cols-3 gap-2" style="display: none;">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">F1: Absensi</label>
                        <input type="text" x-model="form.attendance_uid" readonly class="w-full px-2 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono text-center text-slate-600">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">F2: Room</label>
                        <input type="text" x-model="form.room_uid" readonly class="w-full px-2 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono text-center text-slate-600">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">F3: Auth</label>
                        <input type="text" x-model="form.auth_uid" readonly class="w-full px-2 py-1.5 bg-white border border-slate-300 rounded text-xs font-mono text-center text-slate-600">
                    </div>
                </div>

                <!-- Status (Hanya saat Edit) -->
                <div x-show="isEdit" style="display: none;">
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Status Kepegawaian</label>
                    <select x-model="form.status" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-blue-500">
                        <option value="AKTIF">AKTIF</option>
                        <option value="NON_AKTIF">NON AKTIF (Resign)</option>
                    </select>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex justify-end gap-3 shrink-0">
                <button @click="isModalOpen = false" class="px-5 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-100 transition">Batal</button>
                <button @click="submitForm()" :disabled="isSubmitting" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 disabled:opacity-50 text-white text-sm font-bold shadow-sm transition">
                    <span x-show="!isSubmitting">Simpan Data</span>
                    <span x-show="isSubmitting">Memproses...</span>
                </button>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function employeeApp() {
    return {
        isModalOpen: false, 
        isEdit: false,
        form: { 
            id: null, nik: '', name: '', role: 'Kasir', phone: '', status: 'AKTIF',
            branch_id: '', therapist_category: '',
            attendance_uid: '', room_uid: '', auth_uid: ''
        },

        openAddModal() { 
            this.isEdit = false; 
            this.form = { 
                id: null, nik: '', name: '', role: 'Kasir', phone: '', status: 'AKTIF',
                branch_id: '', therapist_category: '',
                attendance_uid: '', room_uid: '', auth_uid: ''
            }; 
            this.isModalOpen = true; 
        },

        openEditModal(emp) { 
            this.isEdit = true; 
            this.form = { 
                id: emp.id, nik: emp.nik, name: emp.name, role: emp.role, 
                phone: emp.phone, status: emp.status,
                branch_id: emp.branch_id, therapist_category: emp.therapist_category,
                attendance_uid: emp.attendance_uid, room_uid: emp.room_uid, auth_uid: emp.auth_uid
            }; 
            this.isModalOpen = true; 
        },

        onRoleChange() {
            // Reset kategori terapis jika bukan terapis
            if (this.form.role !== 'Terapis') {
                this.form.therapist_category = '';
            }
        },

        isSubmitting: false,

        async submitForm() {
            if (this.isSubmitting) return; // Cegah klik ganda
            this.isSubmitting = true;

            const url = this.isEdit ? `/admin/employees/${this.form.id}` : '/admin/employees';
            const method = this.isEdit ? 'PUT' : 'POST';

            try {
                const res = await fetch(url, { 
                    method: method, 
                    headers: { 
                        'Content-Type': 'application/json', 
                        'Accept': 'application/json', 
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    }, 
                    body: JSON.stringify(this.form) 
                });

                const text = await res.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error("Server Error (Bukan JSON):", text);
                    this.isSubmitting = false;
                    return alert(`Terjadi Error ${res.status} di server. Buka Console (F12).`);
                }

                if (json.success) { 
                    alert(json.message); 
                    location.reload(); 
                } else { 
                    alert('Gagal: ' + (json.message || 'Validasi Error')); 
                    this.isSubmitting = false;
                }
            } catch (e) {
                console.error("Network Error:", e);
                alert('Error koneksi ke server.');
                this.isSubmitting = false;
            }
        },

        async deleteEmp(id) {
            if (!confirm('Hapus karyawan ini? Akun login/profil terapisnya juga akan terhapus.')) return;
            try {
                const res = await fetch(`/admin/employees/${id}`, { 
                    method: 'DELETE', 
                    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content } 
                });
                
                // Cek apakah response berupa JSON
                const text = await res.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error("Server Error (Bukan JSON):", text);
                    return alert('Terjadi error di server saat menghapus data.');
                }

                if (json.success) {
                    alert(json.message);
                    location.reload(); 
                } else {
                    alert('Gagal: ' + json.message);
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        },
         async syncFinger(id) {
            if (!confirm('Kirim ulang data karyawan ini ke mesin Fingerprint?')) return;
            
            try {
                const res = await fetch(`/admin/employees/${id}/sync-finger`, {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    }
                });
                const json = await res.json();
                
                if (json.success) {
                    alert(json.message);
                } else {
                    alert('Gagal: ' + json.message);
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