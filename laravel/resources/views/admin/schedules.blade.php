@extends('layouts.app')

@section('title', 'Jadwal Kerja')

@section('content')
<div class="flex flex-col h-full bg-slate-50" x-data="scheduleApp()">
    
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
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="px-3 py-1.5 text-xs font-bold text-red-600 bg-red-50 border border-red-200 rounded-lg hover:bg-red-100 transition">Logout</button>
            </form>
        </div>
    </header>

    @include('admin.partials.nav')

    <!-- MAIN CONTENT -->
    <main class="flex-1 p-4 sm:p-6 overflow-hidden flex flex-col">
        
        <!-- PANEL AUTO GENERATE -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm shrink-0 mb-4">
            <h2 class="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                Generate Jadwal Otomatis
            </h2>
            <div class="flex flex-wrap items-end gap-3">
                <div class="w-40">
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Pilih Role</label>
                    <select x-model="genRole" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                        <option value="">-- Role --</option>
                        <option value="Kasir">Kasir</option>
                        <option value="Admin">Admin</option>
                        <option value="FO">FO / GRO</option>
                        <option value="PR">PR</option>
                        <option value="OB">OB</option>
                        <option value="Waiters">Waiters</option>
                        <option value="Bar">Bar</option>
                        <option value="Kitchen">Kitchen</option>
                        <option value="Terapis">Terapis</option>
                    </select>
                </div>
                <div class="w-48">
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Pola Kerja</label>
                    <select x-model="genPattern" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                        <option value="6-1">Kerja 6 Hari, Libur 1</option>
                        <option value="5-2">Kerja 5 Hari, Libur 2</option>
                        <option value="7-0">Kerja Terus (No Libur)</option>
                    </select>
                </div>
                <div class="w-56">
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Shift Default</label>
                    <select x-model="genShiftId" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                        <option value="">-- Pilih Shift --</option>
                        @foreach($shifts as $shift)
                            <option value="{{ $shift->id }}">{{ $shift->shift_name }} ({{ \Carbon\Carbon::parse($shift->start_time)->format('H:i') }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="w-40">
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-1">Mulai Tanggal</label>
                    <input type="date" x-model="genStartDate" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm">
                </div>
                <button @click="runGenerate()" :disabled="isGenerating" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-bold rounded-lg shadow-md transition flex items-center gap-2 disabled:opacity-50">
                    <span x-show="!isGenerating">Generate Sekarang</span>
                    <span x-show="isGenerating">Memproses...</span>
                </button>
            </div>
        </div>

        <!-- GRID JADWAL -->
        <div class="flex-1 bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden flex flex-col relative">
            
            <!-- Filter Bulan -->
            <div class="p-3 border-b border-slate-200 flex justify-between items-center bg-slate-50 shrink-0">
                <form action="{{ route('admin.schedules.index') }}" method="GET" class="flex items-center gap-2">
                    <input type="month" name="month" value="{{ $month }}" class="px-3 py-1.5 border border-slate-300 rounded-lg text-sm font-bold" onchange="this.form.submit()">
                </form>
                <div class="flex items-center gap-3 text-[10px] font-bold text-slate-500">
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-blue-500"></span> Pagi</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-amber-400"></span> Sore</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-purple-500"></span> Long</span>
                    <span class="flex items-center gap-1"><span class="w-3 h-3 rounded bg-rose-500"></span> OFF</span>
                </div>
            </div>

            <!-- Scrollable Grid -->
            <div class="flex-1 overflow-auto">
                <table class="w-full text-left border-collapse min-w-max">
                    <thead class="sticky top-0 z-20 bg-slate-100 shadow-sm">
                        <tr>
                            <th class="p-2 border border-slate-200 w-48 sticky left-0 bg-slate-100 z-30 font-bold text-xs text-slate-600">Karyawan (Role)</th>
                            @for($i = 1; $i <= $endOfMonth->day; $i++)
                                @php 
                                    $dateStr = $startOfMonth->copy()->day($i)->format('Y-m-d');
                                    $isWeekend = $startOfMonth->copy()->day($i)->isWeekend();
                                @endphp
                                <th class="p-1 border border-slate-200 w-10 text-center text-[10px] font-bold {{ $isWeekend ? 'text-rose-500 bg-rose-50' : 'text-slate-500' }}">
                                    {{ $i }}<br><span class="font-normal text-[8px]">{{ $startOfMonth->copy()->day($i)->format('D') }}</span>
                                </th>
                            @endfor
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($employees as $emp)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="p-2 border border-slate-200 sticky left-0 bg-white z-10 shadow-[2px_0_5px_rgba(0,0,0,0.05)]">
                                    <p class="font-bold text-xs text-slate-800">{{ $emp->name }}</p>
                                    <p class="text-[9px] font-bold text-slate-500 uppercase">{{ $emp->role }}</p>
                                </td>
                                @for($i = 1; $i <= $endOfMonth->day; $i++)
                                    @php 
                                        $dateStr = $startOfMonth->copy()->day($i)->format('Y-m-d');
                                        
                                        // Cari jadwal berdasarkan user_id atau therapist_id
                                        $schedule = $schedules->first(function($item) use ($emp, $dateStr) {
                                            $isSameDate = \Carbon\Carbon::parse($item->schedule_date)->format('Y-m-d') === $dateStr;
                                            $isSameUser = ($emp->user_id && $item->user_id == $emp->user_id);
                                            $isSameTherapist = ($emp->therapist_id && $item->therapist_id == $emp->therapist_id);
                                            return $isSameDate && ($isSameUser || $isSameTherapist);
                                        });
                                    @endphp
                                    <td class="p-0 border border-slate-200 text-center relative group cursor-pointer"
                                        @click="openCellModal({{ $emp->id }}, '{{ $dateStr }}', {{ $schedule ? $schedule->toJson() : 'null' }})">
                                        
                                        @if($schedule)
                                            @if($schedule->status === 'OFF')
                                                <div class="w-full h-8 bg-rose-500 text-white text-[9px] font-bold flex items-center justify-center">OFF</div>
                                            @elseif($schedule->status === 'IZIN_MENDADAK')
                                                <div class="w-full h-8 bg-orange-400 text-white text-[9px] font-bold flex items-center justify-center">IZIN</div>
                                            @else
                                                @php 
                                                    $shiftName = $schedule->shift->shift_name ?? '-';
                                                    $color = 'bg-blue-500'; // Default
                                                    if(str_contains(strtolower($shiftName), 'sore')) $color = 'bg-amber-400';
                                                    if(str_contains(strtolower($shiftName), 'long')) $color = 'bg-purple-500';
                                                @endphp
                                                <div class="w-full h-8 {{ $color }} text-white text-[9px] font-bold flex items-center justify-center truncate px-1">
                                                    {{ substr($shiftName, 0, 4) }}
                                                </div>
                                            @endif
                                        @else
                                            <div class="w-full h-8 bg-slate-50 text-slate-300 text-xs font-bold flex items-center justify-center group-hover:bg-slate-200 transition">-</div>
                                        @endif
                                    </td>
                                @endfor
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- MINI MODAL UPDATE CELL -->
        <div x-show="isCellModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/60 backdrop-blur-sm" style="display: none;" x-transition>
            <div class="bg-white w-full max-w-sm rounded-2xl shadow-2xl overflow-hidden flex flex-col p-6" @click.away="isCellModalOpen = false">
                <h3 class="text-lg font-bold text-slate-900 mb-1">Atur Jadwal</h3>
                <p class="text-xs text-slate-500 mb-4" x-text="cellForm.date"></p>

                <div class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Shift</label>
                        <select x-model="cellForm.shift_id" class="w-full px-3 py-2 border border-slate-300 rounded-lg text-sm bg-white">
                            <option value="">-- Pilih Shift --</option>
                            @foreach($shifts as $shift)
                                <option value="{{ $shift->id }}">{{ $shift->shift_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Atau Set Status Libur/Izin</label>
                        <div class="flex gap-2">
                            <button @click="setCellStatus('OFF')" :class="cellForm.status === 'OFF' ? 'bg-rose-600 text-white border-rose-600' : 'bg-white text-slate-600 border-slate-300'" class="flex-1 py-2 border rounded-lg text-xs font-bold transition">LIBUR (OFF)</button>
                            <button @click="setCellStatus('IZIN_MENDADAK')" :class="cellForm.status === 'IZIN_MENDADAK' ? 'bg-orange-500 text-white border-orange-500' : 'bg-white text-slate-600 border-slate-300'" class="flex-1 py-2 border rounded-lg text-xs font-bold transition">IZIN</button>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button @click="isCellModalOpen = false" class="px-4 py-2 rounded-lg border border-slate-300 text-slate-600 text-sm font-semibold">Tutup</button>
                    <button @click="saveCell()" class="px-4 py-2 rounded-lg bg-blue-600 text-white text-sm font-bold">Simpan</button>
                </div>
            </div>
        </div>

    </main>
</div>
@endsection

@push('scripts')
<script>
function scheduleApp() {
    return {
        // Auto Generate Form
        genRole: '',
        genPattern: '6-1',
        genShiftId: '',
        genStartDate: '{{ $startOfMonth->format("Y-m-d") }}',
        isGenerating: false,

        // Cell Modal Form
        isCellModalOpen: false,
        cellForm: { employee_id: null, date: '', shift_id: '', status: 'HADIR' },

        async runGenerate() {
            if (!this.genRole || !this.genShiftId) {
                return alert('Pilih Role dan Shift default terlebih dahulu sebelum Generate!');
            }

            this.isGenerating = true;
            try {
                const res = await fetch('{{ route("admin.schedules.auto") }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'Accept': 'application/json', // Tambahkan ini
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    },
                    body: JSON.stringify({
                        role: this.genRole,
                        pattern: this.genPattern,
                        shift_id: this.genShiftId,
                        start_date: this.genStartDate
                    })
                });
                
                const text = await res.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error("Server Error:", text);
                    return alert(`Terjadi Error ${res.status} di server. Cek console.`);
                }

                if (json.success) {
                    alert(json.message);
                    location.reload();
                } else {
                    alert('Gagal: ' + (json.message || 'Validasi Error'));
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            } finally {
                this.isGenerating = false;
            }
        },

        openCellModal(empId, date, schedule) {
            this.cellForm = {
                employee_id: empId,
                date: date,
                shift_id: schedule && schedule.shift_id ? schedule.shift_id : '',
                status: schedule ? schedule.status : 'HADIR'
            };
            this.isCellModalOpen = true;
        },

        setCellStatus(status) {
            this.cellForm.status = status;
            this.cellForm.shift_id = ''; // Reset shift jika libur/izin
        },

        async saveCell() {
            try {
                const res = await fetch('{{ route("admin.schedules.update-single") }}', {
                    method: 'POST',
                    headers: { 
                        'Content-Type': 'application/json', 
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content 
                    },
                    body: JSON.stringify(this.cellForm)
                });
                
                const text = await res.text();
                let json;
                try {
                    json = JSON.parse(text);
                } catch (e) {
                    console.error("Server Error:", text);
                    return alert(`Terjadi Error ${res.status} di server.`);
                }

                if (json.success) {
                    location.reload();
                } else {
                    alert('Gagal: ' + (json.message || 'Validasi Error'));
                }
            } catch (e) {
                console.error(e);
                alert('Error koneksi ke server');
            }
        }
    }
}
</script>
@endpush