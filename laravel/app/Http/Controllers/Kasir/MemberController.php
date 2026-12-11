<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Member;
use App\Models\Wristband;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    // Cari member berdasarkan nomor atau nama
    public function search(Request $request)
    {
        $query = $request->input('q');
        if (!$query) return response()->json(['success' => true, 'data' => []]);

        $members = Member::where('member_number', 'like', "%{$query}%")
                         ->orWhere('name', 'like', "%{$query}%")
                         ->limit(5)
                         ->get();

        return response()->json(['success' => true, 'data' => $members]);
    }

    // Daftarkan member baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'phone' => 'nullable|string',
        ]);

        $memberNumber = 'M-' . rand(10000, 99999);

        $member = Member::create([
            'member_number' => $memberNumber,
            'name' => $request->name,
            'phone' => $request->phone,
            'status' => 'ACTIVE'
        ]);

        return response()->json(['success' => true, 'message' => 'Member berhasil didaftarkan.', 'data' => $member]);
    }
    // Fungsi untuk menerima kiriman ID dari mesin HID 5200 / Bridge
    public function verifyFingerprint(Request $request)
    {
        $request->validate([
            'fingerprint_id' => 'required|string'
        ]);

        $member = \App\Models\Member::where('fingerprint_id', $request->fingerprint_id)->first();

        if (!$member) {
            return response()->json([
                'success' => false, 
                'message' => 'Sidik jari tidak terdaftar sebagai Member.'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $member
        ]);
    }

    public function assignToWristband(Request $request)
    {
        $request->validate([
            'wristband_id' => 'required|exists:wristbands,id',
            'member_id' => 'required|exists:members,id',
        ]);

        $wristband = \App\Models\Wristband::find($request->wristband_id);
        $wristband->update(['member_id' => $request->member_id]);

        return response()->json(['success' => true, 'message' => 'Member berhasil diterapkan ke Gelang ini.']);
    }
}
