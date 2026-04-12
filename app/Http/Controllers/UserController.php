<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;

class UserController extends Controller
{
    public function dashboard()
    {
        $userId = auth()->id();

        // 🔥 AMBIL SEMUA DATA
        $data = Pengajuan::where('user_id', $userId)
            ->latest()
            ->get();

        // 🔥 HITUNG STATUS (SESUAI UI LO)
        $proses = Pengajuan::where('user_id', $userId)
            ->where('status', 'diproses')
            ->count();

        $ditolak = Pengajuan::where('user_id', $userId)
            ->where('status', 'ditolak')
            ->count();

        $selesai = Pengajuan::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->count();

        return view('pages.dashboard.index', compact(
            'data',
            'proses',
            'ditolak',
            'selesai'
        ));
    }
}