<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EmployeeSchedule;
use App\Models\Employee;
use App\Models\Shift;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ScheduleController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->input('month', date('Y-m'));
        $startOfMonth = Carbon::parse($month . '-01')->startOfMonth();
        $endOfMonth = Carbon::parse($month . '-01')->endOfMonth();

        $employees = Employee::where('status', 'AKTIF')
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        $shifts = Shift::orderBy('start_time')->get();

        // AMBIL SEMUA DATA TANPA GROUP BY (Karena tidak ada kolom employee_id)
        $schedules = EmployeeSchedule::whereBetween('schedule_date', [$startOfMonth, $endOfMonth])->get();

        return view('admin.schedules', compact('employees', 'shifts', 'month', 'startOfMonth', 'endOfMonth', 'schedules'));
    }

    public function autoGenerate(Request $request)
    {
        $request->validate([
            'role' => 'required|string',
            'shift_id' => 'required|exists:shifts,id',
            'pattern' => 'required|in:6-1,5-2,7-0',
            'start_date' => 'required|date'
        ]);

        DB::beginTransaction();
        try {
            $startDate = Carbon::parse($request->start_date);
            $endDate = $startDate->copy()->endOfMonth(); 
            
            // PERBAIKAN: Gunakan trim() dan LIKE agar pencocokan lebih longgar
            $roleName = trim($request->role);
            $employees = Employee::where('status', 'AKTIF')
                ->where('role', 'LIKE', '%' . $roleName . '%')
                ->get();

            if ($employees->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'Tidak ada karyawan aktif dengan role ' . $roleName], 404);
            }

            $workDays = (int) explode('-', $request->pattern)[0];
            $cycle = $workDays + (int) explode('-', $request->pattern)[1];

            foreach ($employees as $emp) {
                $currentDate = $startDate->copy();
                $dayCounter = 0; 
                
                while ($currentDate->lte($endDate)) {
                    $isOff = ($dayCounter % $cycle) >= $workDays;

                    // Hapus jadwal lama untuk tanggal ini (jika ada)
                    EmployeeSchedule::where('user_id', $emp->user_id)
                        ->where('therapist_id', $emp->therapist_id)
                        ->whereDate('schedule_date', $currentDate->format('Y-m-d'))
                        ->delete();

                    // Simpan jadwal baru
                    EmployeeSchedule::create([
                        'user_id' => $emp->user_id,
                        'therapist_id' => $emp->therapist_id,
                        'shift_id' => $isOff ? null : $request->shift_id,
                        'schedule_date' => $currentDate->format('Y-m-d'),
                        'status' => $isOff ? 'OFF' : 'HADIR',
                    ]);

                    $currentDate->addDay();
                    $dayCounter++;
                }
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Jadwal berhasil digenerate untuk ' . $employees->count() . ' karyawan!']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function updateSingle(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'shift_id' => 'nullable|exists:shifts,id',
            'status' => 'required|in:HADIR,OFF,IZIN_MENDADAK'
        ]);

        $emp = Employee::findOrFail($request->employee_id);

        EmployeeSchedule::updateOrCreate(
            [
                'user_id' => $emp->user_id,
                'therapist_id' => $emp->therapist_id,
                'schedule_date' => $request->date
            ],
            [
                'shift_id' => $request->status === 'HADIR' ? $request->shift_id : null,
                'status' => $request->status
            ]
        );

        return response()->json(['success' => true, 'message' => 'Jadwal diperbarui.']);
    }
}