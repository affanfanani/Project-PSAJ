<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Pengajuan;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminController extends Controller
{
    // 🔥 DASHBOARD
    public function dashboard()
    {
        $user = auth()->user()->nama;

        // 🔥 PENGAJUAN
        $totalPengajuan = \App\Models\Pengajuan::count();
        $proses = \App\Models\Pengajuan::where('status', 'diproses')->count();
        $selesai = \App\Models\Pengajuan::where('status', 'disetujui')->count();
        $ditolak = \App\Models\Pengajuan::where('status', 'ditolak')->count();

        // 🔥 USER (VERIFIKASI)
        $totalUser = \App\Models\User::where('role', 'user')->count();
        $pendingUser = \App\Models\User::where('status', 'pending')->count();
        $aktifUser = \App\Models\User::where('status', 'aktif')->count();

        // 🔥 DATA TABLE
        $pengajuan = \App\Models\Pengajuan::with('user')->latest()->take(5)->get();
        $verif = \App\Models\User::where('role', 'user')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'user',
            'totalPengajuan',
            'proses',
            'selesai',
            'ditolak',
            'totalUser',
            'pendingUser',
            'aktifUser',
            'pengajuan',
            'verif'
        ));
    }

    public function verifikasi(Request $request)
    {
        $query = \App\Models\User::where('role', 'user');

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $users = $query->latest()->get();

        return view('admin.verifadmin.verif', compact('users'));
    }
    // 🔥 LIST USER (UNTUK APPROVAL)
    public function users()
    {
        $users = User::where('role', 'user')
            ->latest()
            ->get();

        return view('admin.index', compact('users'));
    }


    // 🔥 APPROVE USER
    public function approveUser($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'verif' => true
        ]);

        return back()->with('success', 'User berhasil diaktifkan');
    }


    // 🔥 REJECT USER
    public function rejectUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect('/admin/verifadmin')->with('success', 'User dihapus');
    }
    // verif admin
    public function verifAdmin(Request $request)
    {
        $query = \App\Models\User::where('role', 'user')->where('verif', 0);

        if ($request->search) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->date) {
            $query->whereDate('created_at', $request->date);
        }

        $users = $query->latest()->get();

        return view('admin.verifadmin.verif', compact('users'));
    }

    // identitas admin
    public function identitas($id)
    {

        // ambil pengajuan milik user
        $user = User::where('id', $id)->firstOrFail();

        return view('admin.verifadmin.identitas', compact('user'));
    }

    /**
     * Stream or display the user's uploaded berkas inline (image/pdf) if possible.
     */
    public function viewBerkas($id)
    {
        $user = User::findOrFail($id);

        if (! $user->file_permohonan) abort(404);

        $path = $user->file_permohonan;
        $disk = 'public';

        if (! Storage::disk($disk)->exists($path)) abort(404);

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $map = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf'
        ];

        $mime = $map[$ext] ?? 'application/octet-stream';

        $inline = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf']);

        return response()->stream(function () use ($disk, $path) {
            $stream = Storage::disk($disk)->readStream($path);
            if ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => ($inline ? 'inline' : 'attachment') . '; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Force download the user's berkas.
     */
    public function downloadBerkas($id)
    {
        $user = User::findOrFail($id);

        if (! $user->file_permohonan) abort(404);

        $path = $user->file_permohonan;
        $disk = 'public';

        if (! Storage::disk($disk)->exists($path)) abort(404);

        return response()->stream(function () use ($disk, $path) {
            $stream = Storage::disk($disk)->readStream($path);
            if ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Stream/display a berkas attached to a Pengajuan (permohonan).
     */
    public function viewBerkasPengajuan($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (! $pengajuan->file_permohonan && ! $pengajuan->berkas) abort(404);

        // prefer primary file_permohonan on pengajuan, fallback to berkas->path_file
        $path = $pengajuan->file_permohonan ?? ($pengajuan->berkas->path_file ?? null);
        $disk = 'public';

        if (! $path || ! Storage::disk($disk)->exists($path)) abort(404);

        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $map = [
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'webp' => 'image/webp',
            'pdf' => 'application/pdf'
        ];

        $mime = $map[$ext] ?? 'application/octet-stream';

        $inline = in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf']);

        return response()->stream(function () use ($disk, $path) {
            $stream = Storage::disk($disk)->readStream($path);
            if ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) fclose($stream);
            }
        }, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => ($inline ? 'inline' : 'attachment') . '; filename="' . basename($path) . '"',
        ]);
    }

    public function downloadBerkasPengajuan($id)
    {
        $pengajuan = Pengajuan::findOrFail($id);

        if (! $pengajuan->file_permohonan && ! $pengajuan->berkas) abort(404);

        $path = $pengajuan->file_permohonan ?? ($pengajuan->berkas->path_file ?? null);
        $disk = 'public';

        if (! $path || ! Storage::disk($disk)->exists($path)) abort(404);

        return response()->stream(function () use ($disk, $path) {
            $stream = Storage::disk($disk)->readStream($path);
            if ($stream) {
                fpassthru($stream);
                if (is_resource($stream)) fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/octet-stream',
            'Content-Disposition' => 'attachment; filename="' . basename($path) . '"',
        ]);
    }
    // 🔥 LIST PENGAJUAN
    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required',
            'status' => 'required',
            'file_permohonan' => 'required|file|mimes:jpg,png,pdf|max:2048'
        ]);
        // HANDLE FILE
        if ($request->hasFile('file_permohonan')) {
            $filePath = $request->file('file_permohonan')->store('dokumen', 'public');
        } else {
            $filePath = null;
        }

        User::create([
            'name' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'status' => $request->status,
            'file_permohonan' => $filePath,
            'role' => 'user'
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil');
    }

    // 🔥 UPDATE STATUS PENGAJUAN (APPROVE / REJECT)public function updateStatus(Request $request, $id)
    public function updateStatus(Request $request, $id)
    {
        $pengajuan = Pengajuan::findOrFail($id);
        if ($request->catatan_admin) {
            $pengajuan->update([
                'catatan_admin' => $request->catatan_admin
            ]);
        }
        $pengajuan->update([
            'status' => 'disetujui'
        ]);

        return back()->with('success', 'Status permohonan diperbarui');
    }

    public function rejectStatus(Request $request, $id)
        {
        $pengajuan = Pengajuan::findOrFail($id);

        if ($request->catatan_admin) {
            $pengajuan->update([
                'catatan_admin' => $request->catatan_admin
            ]);
        }
        $pengajuan->update([
            'status' => 'ditolak'
        ]);

        return back()->with('success', 'Status permohonan diperbarui');
    }
}