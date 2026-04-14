<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengajuan;
use App\Models\Berkas;

class PengajuanController extends Controller
{
    // Untuk admin (list permohonan)
    public function indexAdmin()
    {
        $pengajuan = Pengajuan::with('user')->latest()->get();
        return view('admin.permoadmin.permohonan', compact('pengajuan'));
    }

    // Untuk admin (detail permohonan)
    public function showAdmin($id)
    {
        $pengajuan = Pengajuan::with('user')->findOrFail($id);
        $berkas = Berkas::where('pengajuan_id', $id)->firstOrFail();
        return view('admin.permoadmin.detail', compact('pengajuan', 'berkas'));
    }


    // 🔥 INDEX (LIST DATA USER)
    public function index(Request $request)
    {
        if (!auth()->check()) abort(403);

        $data = Pengajuan::where('user_id', auth()->user()->id)->get();

        if ($request->filled('status')) {
            $data->where('status', $request->status);
        }


        return view('pages.permohonan.index', compact('data'));
    }

    // 🔥 FORM
    public function create()
    {
        return view('pages.permohonan.create');
    }

    // 🔥 STORE
    public function store(Request $request)
    {
        if (!auth()->check()) abort(403);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nisn' => 'required|string|max:20',
            'email' => 'required|string|max:20',
            'jenis_surat' => 'required|string',
            'alasan' => 'required|string',
            'file_permohonan' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048'
        ]);

        $pengajuan = Pengajuan::create([
            'user_id' => auth()->id(),
            'nama' => $request->nama,
            'nisn' => $request->nisn,
            'jenis_surat' => $request->jenis_surat,
            'alasan' => $request->alasan,
            'status' => 'diproses'
        ]);

        if ($request->hasFile('file_permohonan')) {
            $file = $request->file('file_permohonan');
            $namaFile = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('berkas', $namaFile, 'public');

            Berkas::create([
                'pengajuan_id' => $pengajuan->id,
                'nama_file' => $namaFile,
                'path_file' => $filePath
            ]);
        }

        return redirect()->route('permohonan.index')->with('success', 'Pengajuan berhasil dikirim');
    }

    // 🔥 DETAIL USER
  public function show($id)
    {
        $berkas = Berkas::with('pengajuan')->findOrFail($id);
        return view('pages.permohonan.detail', compact('berkas'));
    }
}