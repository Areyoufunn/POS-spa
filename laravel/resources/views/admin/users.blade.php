@extends('layouts.app')

@section('title', 'Manajemen User')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="userApp()">
    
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
                    <h2 class="text-xl font-bold text-slate-900">Daftar Staf & User</h2>
                    <p class="text-sm text-slate-500">Kelola akses Kasir, GRO, Bar, dan Manager.</p>
                </div>
                <button @click="openAddModal()" class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-bold shadow-md transition flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah User
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-sm font-bold text-slate-600">
                            <th class="p-4">Nama Lengkap</th>
                            <th class="p-4">Username</th>
                            <th class="p-4">Role Akses</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="border-b border-slate-100 hover:bg-slate-50 transition">
                            <td class="p-4 font-semibold text-slate-800">{{ $user->name }}</td>
                            <td class="p-4 text-slate-600 font-mono text-sm">{{ $user->username }}</td>
                            <td class="p-4">
                                @foreach($user->roles as $role)
                                    <span class="bg-blue-100 text-blue-700 text-[10px] uppercase tracking-wider font-extrabold px-2 py-1 rounded border border-blue-200">{{ $role->name }}</span>
                                @endforeach
                            </td>
                            <td class="p-4 text-right">
                                <button @click="openEditModal({{ $user->toJson() }})" class="text-blue-600 hover:text-blue-800 font-bold text-xs mr-3 bg-blue-50 hover:bg-blue-100 px-2 py-1 rounded transition">Edit</button>
                                @if($user->id !== auth()->id())
                                <button @click="deleteUser({{ $user->id }})" class="text-red-600 hover:text-red-800 font-bold text-xs bg-red-50 hover:bg-red-100 px-2 py-1 rounded transition">Hapus</button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- ================= MODAL USER ================= -->
    <div x-show="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
        <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl overflow-hidden flex flex-col" @click.away="isModalOpen = false">
            
            <div class="px-6 py-4 bg-slate-50 border-b border-slate-200 flex justify-between items-center">
                <div>
                    <h2 class="text-lg font-bold text-slate-900" x-text="isEdit ? 'Edit User' : 'Tambah User Baru'"></h2>
                    <p class="text-xs text-slate-500">Pastikan data sudah benar.</p>
                </div>
                <button @click="isModalOpen = false" class="text-slate-400 hover:text-slate-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Nama Lengkap</label>
                    <input type="text" x-model="form.name" placeholder="Contoh: Budi Santoso" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Username</label>
                    <input type="text" x-model="form.username" placeholder="Contoh: budi_kasir" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Password <span x-show="isEdit" class="text-slate-400 font-normal italic">(Kosongkan jika tidak diubah)</span></label>
                    <input type="password" x-model="form.password" placeholder="Minimal 6 karakter" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Role Akses (Hak Akses)</label>
                    <select x-model="form.role" class="w-full px-4 py-2.5 border border-slate-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih Role --</option>
                        @foreach($roles as $role)
                            <option value="{{ $role->name }}">{{ $role->name }}</option>
                        @endforeach
                    </select>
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
function userApp() {
    return {
        isModalOpen: false,
        isEdit: false,
        form: { id: null, name: '', username: '', password: '', role: '' },

        openAddModal() {
            this.isEdit = false;
            this.form = { id: null, name: '', username: '', password: '', role: '' };
            this.isModalOpen = true;
        },

        openEditModal(user) {
            this.isEdit = true;
            this.form = {
                id: user.id,
                name: user.name,
                username: user.username,
                password: '', // Kosongkan password saat edit
                role: user.roles.length > 0 ? user.roles[0].name : ''
            };
            this.isModalOpen = true;
        },

        async submitForm() {
            if (!this.form.name || !this.form.username || !this.form.role) {
                return alert('Nama, Username, dan Role wajib diisi!');
            }
            if (!this.isEdit && !this.form.password) {
                return alert('Password wajib diisi untuk user baru!');
            }

            const url = this.isEdit ? `/admin/users/${this.form.id}` : '/admin/users';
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
                    alert('Gagal: ' + (json.message || 'Periksa kembali inputan Anda.'));
                }
            } catch (e) {
                console.error(e);
                alert('Terjadi kesalahan pada server.');
            }
        },

        async deleteUser(id) {
            if (!confirm('Yakin ingin menghapus user ini secara permanen?')) return;
            try {
                const res = await fetch(`/admin/users/${id}`, {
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