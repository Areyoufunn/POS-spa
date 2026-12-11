<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use App\Models\Therapist;
use App\Models\UidRange;
use App\Models\EmployeeSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http; // <-- WAJIB DITAMBAHKAN
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with(['user', 'therapist', 'branch'])->orderBy('name')->get();
        return view('admin.employees', compact('employees'));
    }

    private function generateNik($role)
    {
        $prefix = 'EMP-';
        if ($role === 'Terapis') $prefix = 'TR-';
        elseif ($role === 'Kasir') $prefix = 'KSR-';
        elseif ($role === 'FO / GRO') $prefix = 'FO-';
        elseif ($role === 'Bar / KDS') $prefix = 'BAR-';
        elseif (in_array($role, ['OB / Waiters / Kitchen'])) $prefix = 'STF-';
        elseif ($role === 'PR') $prefix = 'PR-';
        elseif ($role === 'Accounting') $prefix = 'ACC-';
        elseif ($role === 'Manager') $prefix = 'MGR-';
        elseif ($role === 'Admin') $prefix = 'ADM-';

        $maxEmp = Employee::where('nik', 'like', $prefix . '%')
            ->selectRaw("MAX(CAST(SUBSTRING(nik, ?) AS UNSIGNED)) as max_num", [strlen($prefix) + 1])
            ->value('max_num');
            
        $maxTr = Therapist::withTrashed()->where('therapist_code', 'like', $prefix . '%')
            ->selectRaw("MAX(CAST(SUBSTRING(therapist_code, ?) AS UNSIGNED)) as max_num", [strlen($prefix) + 1])
            ->value('max_num');

        $nextNumber = max($maxEmp ?? 0, $maxTr ?? 0) + 1;
        
        do {
            $newNik = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            $exists = Employee::where('nik', $newNik)->exists() 
                   || Therapist::withTrashed()->where('therapist_code', $newNik)->exists();
            if ($exists) {
                $nextNumber++;
            }
        } while ($exists);

        return $newNik;
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string',
            'branch_id' => 'required|exists:branches,id',
        ]);

        $nik = $this->generateNik($request->role);
        $employeeType = ($request->role === 'Terapis') ? 'THERAPIST' : 'STAFF';
        $canAuthorize = in_array($request->role, ['PR', 'Manager', 'Admin', 'Accounting']);

        // ====================================================
        // MODE TESTING: ABAIKAN ROLE, GUNAKAN UID 9910 KE ATAS
        // ====================================================
        $attendanceUid = null;
        $maxTestUid = Employee::where('attendance_uid', '>=', 9910)->max('attendance_uid');
        
        if ($maxTestUid) {
            $attendanceUid = $maxTestUid + 1;
        } else {
            $attendanceUid = 9910; 
        }
        
        while (Employee::where('attendance_uid', $attendanceUid)->exists()) {
            $attendanceUid++;
        }
        // ====================================================

        DB::beginTransaction();
        try {
            $employee = Employee::create([
                'nik' => $nik, 
                'name' => $request->name, 
                'employee_type' => $employeeType,
                'can_authorize' => $canAuthorize, 
                'role' => $request->role, 
                'phone' => $request->phone,
                'branch_id' => $request->branch_id, 
                'therapist_category' => $request->role === 'Terapis' ? ($request->therapist_category ?? 'HR') : null,
                'attendance_uid' => $attendanceUid,
                'room_uid' => $employeeType === 'THERAPIST' ? $attendanceUid : null,
                'auth_uid' => $canAuthorize ? $attendanceUid : null,
                'status' => 'AKTIF',
            ]);

            if ($employeeType === 'THERAPIST') {
                $therapist = Therapist::create(['therapist_code' => $nik, 'name' => $request->name, 'status' => 'STANDBY']);
                $employee->update(['therapist_id' => $therapist->id]);
            } 
            else if (in_array($request->role, ['Kasir', 'FO / GRO', 'Bar / KDS', 'Admin', 'Manager', 'Accounting'])) {
                $baseUsername = strtolower(str_replace([' ', '/'], '', $request->name));
                $username = $baseUsername . rand(10, 99);
                while (User::where('username', $username)->exists()) { $username = $baseUsername . rand(10, 99); }

                $user = User::create(['name' => $request->name, 'username' => $username, 'password' => Hash::make('password123'), 'role' => strtolower($request->role)]);
                if (Role::where('name', $request->role)->exists()) $user->assignRole($request->role);
                $employee->update(['user_id' => $user->id]);
            }

            DB::commit();

            // SINKRONISASI KE MESIN FINGERPRINT (Python API)
            if ($attendanceUid) {
                try {
                    $response = Http::timeout(3)->post('http://127.0.0.1:5001/api/zk/add', [
                        'uid' => (int) $attendanceUid,
                        'name' => $request->name,
                    ]);
                    
                    if (!$response->successful()) {
                        \Log::warning('Gagal sinkron ke mesin Fingerprint: ' . $response->body());
                    }
                } catch (\Exception $e) {
                    \Log::error('Koneksi ke Python API Fingerprint gagal: ' . $e->getMessage());
                }
            }

            return response()->json(['success' => true, 'message' => "Berhasil! NIK: {$nik} | UID: {$attendanceUid}"]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'DB Error: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $employee = Employee::findOrFail($id);
            $request->validate(['name' => 'required|string', 'role' => 'required|string', 'status' => 'required|in:AKTIF,NON_AKTIF']);

            $employee->update(['name' => $request->name, 'role' => $request->role, 'phone' => $request->phone, 'status' => $request->status]);
            
            if ($employee->therapist_id) Therapist::where('id', $employee->therapist_id)->update(['name' => $request->name]);
            if ($employee->user_id) User::where('id', $employee->user_id)->update(['name' => $request->name]);

            return response()->json(['success' => true, 'message' => 'Data diperbarui.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()], 500);
        }
    }
    
    public function syncFingerprint($id)
    {
        $employee = Employee::findOrFail($id);

        if (!$employee->attendance_uid) {
            return response()->json(['success' => false, 'message' => 'Karyawan ini belum memiliki UID Fingerprint.'], 422);
        }

        try {
            $response = Http::timeout(3)->post('http://127.0.0.1:5001/api/zk/add', [
                'uid' => (int) $employee->attendance_uid,
                'name' => $employee->name,
            ]);

            if ($response->successful()) {
                return response()->json(['success' => true, 'message' => 'Berhasil sinkron ulang ke mesin Fingerprint!']);
            } else {
                return response()->json(['success' => false, 'message' => 'Mesin menolak data: ' . $response->body()], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Gagal terhubung ke Python API/Mesin: ' . $e->getMessage()], 500);
        }
    }
    public function destroy($id)
    {
        DB::beginTransaction();
        try {
            $employee = Employee::findOrFail($id);
            
            // 1. Hapus di Mesin Fingerprint (Python API)
            if ($employee->attendance_uid) {
                try {
                    Http::timeout(3)->delete('http://127.0.0.1:5001/api/zk/delete/' . $employee->attendance_uid);
                } catch (\Exception $e) {
                    \Log::error('Gagal hapus di mesin Fingerprint: ' . $e->getMessage());
                }
            }

            // 2. Hapus jadwal kerja
            EmployeeSchedule::where('user_id', $employee->user_id)->orWhere('therapist_id', $employee->therapist_id)->delete();
            
            // 3. Hapus akun User 
            if ($employee->user_id) {
                User::where('id', $employee->user_id)->delete();
            }

            // 4. Paksa hapus profil Terapis 
            if ($employee->therapist_id) {
                $therapist = Therapist::withTrashed()->find($employee->therapist_id);
                if ($therapist) { 
                    $therapist->treatmentSessions()->detach(); 
                    $therapist->forceDelete(); 
                }
            }
            
            // 5. Hapus Employee
            $employee->delete();
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Karyawan dan data Fingerprint berhasil dihapus permanen.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => 'Gagal menghapus: ' . $e->getMessage()], 500);
        }
    }
}