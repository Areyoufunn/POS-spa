<!-- ================= TAB NAVIGASI ADMIN (DROPDOWN) ================= -->
<div class="bg-white border-b border-slate-200 px-4 sm:px-6 shrink-0 relative z-40" x-data="{ openSdm: false, openMaster: false }">
    <div class="flex items-center gap-2 py-3">
        
        <!-- Dashboard -->
        <a href="{{ route('admin.dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-bold transition whitespace-nowrap {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100' }}">
            Dashboard
        </a>

        <!-- History Transaksi -->
        <a href="{{ route('admin.transactions.index') }}" class="px-4 py-2 rounded-lg text-sm font-bold transition whitespace-nowrap {{ request()->routeIs('admin.transactions.*') ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100' }}">
            History Transaksi
        </a>

        <!-- Dropdown SDM & Akses -->
        <div class="relative" @click.away="openSdm = false">
            <button @click="openSdm = !openSdm" class="px-4 py-2 rounded-lg text-sm font-bold transition whitespace-nowrap flex items-center gap-1.5 {{ request()->routeIs('admin.employees.*', 'admin.shifts.*', 'admin.schedules.*', 'admin.users.*', 'admin.therapists.*') ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100' }}">
                SDM & Akses
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openSdm}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            
            <!-- Isi Dropdown SDM -->
            <div x-show="openSdm" class="absolute left-0 mt-1 w-48 bg-white border border-slate-200 rounded-xl shadow-lg py-1 z-50" style="display: none;" x-transition.opacity>
                <a href="{{ route('admin.employees.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Data Karyawan</a>
                <a href="{{ route('admin.shifts.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Master Shift</a>
                <a href="{{ route('admin.schedules.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Jadwal Kerja</a>
                <div class="border-t border-slate-100 my-1"></div>
                <a href="{{ route('admin.users.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Akun User (Login)</a>
                <a href="{{ route('admin.therapists.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Profil Terapis</a>
            </div>
        </div>

        <!-- Dropdown Master Data -->
        <div class="relative" @click.away="openMaster = false">
            <button @click="openMaster = !openMaster" class="px-4 py-2 rounded-lg text-sm font-bold transition whitespace-nowrap flex items-center gap-1.5 {{ request()->routeIs('admin.rooms.*', 'admin.packages.*', 'admin.menus.*', 'admin.inventory.*') ? 'bg-blue-600 text-white shadow-md' : 'bg-white text-slate-600 border border-slate-300 hover:bg-slate-100' }}">
                Master Data
                <svg class="w-4 h-4 transition-transform" :class="{'rotate-180': openMaster}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
            </button>
            
            <!-- Isi Dropdown Master Data -->
            <div x-show="openMaster" class="absolute left-0 mt-1 w-48 bg-white border border-slate-200 rounded-xl shadow-lg py-1 z-50" style="display: none;" x-transition.opacity>
                <a href="{{ route('admin.rooms.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Kamar (Room)</a>
                <a href="{{ route('admin.packages.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Paket Treatment</a>
                <a href="{{ route('admin.menus.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Menu F&B</a>
                <a href="{{ route('admin.inventory.index') }}" class="block px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-blue-50 hover:text-blue-600">Stok Barang</a>
            </div>
        </div>

    </div>
</div>