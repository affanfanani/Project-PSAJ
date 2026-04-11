<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // 🔥 REGISTER
    public function register(Request $request)
    {
        // ✅ VALIDASI
                    $request->validate([
                'nama' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'password' => 'required|min:6',
                'status' => 'required',
                'file_permohonan' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048'
        ]);

        // HANDLE FILE
        $filePath = null;

       if ($request->hasFile('file_permohonan')) {
        $filePath = $request->file('file_permohonan')->store('permohonan', 'public');
    }

        //  FIX: SAMAKAN FIELD DATABASE
            User::create([
                'nama' => $request->nama, // sesuaikan DB
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status' => $request->status,
                'file_permohonan' => $filePath,
                'role' => 'user'
        ]);


       return redirect('/login')->with('success', 'Menunggu persetujuan admin');
}

    // 🔥 LOGIN
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $email = $request->input('email');
        $password = $request->input('password');

        $user = User::where('email', $email)->first();

        if (! $user) {
            return back()->with('error', 'Email / password salah');
        }

        $stored = $user->password;
        $is_verified = false;

        // Try to verify using the framework hasher when possible.
        try {
            // If the stored value looks like a common hash prefix, attempt Hash::check
            if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$argon') || str_starts_with($stored, '$argon2')) {
                if (Hash::check($password, $stored)) {
                    $is_verified = true;
                }
            } else {
                // possible legacy/plaintext password: compare raw and rehash on success
                if (hash_equals((string) $stored, (string) $password)) {
                    // rehash into current driver
                    $user->password = Hash::make($password);
                    $user->save();
                    $is_verified = true;
                }
            }
        } catch (\Throwable $e) {
            // If hasher threw, fall back to safe direct compare (no rehash)
            if (hash_equals((string) $stored, (string) $password)) {
                $user->password = Hash::make($password);
                $user->save();
                $is_verified = true;
            }
        }

     if (!Hash::check($password, $user->password)) {
    return back()->with('error', 'Email / password salah');
}

Auth::login($user);
$request->session()->regenerate();

        // CEK STATUS
        if ($user->is_verified == 0) {
            Auth::logout();
            return back()->with('verif', 'Akun belum di ACC admin');
        }

        // ROLE REDIRECT
        if ($user->role === 'admin') {
           return redirect()->intended('/admin/dashboard');
        }

        return redirect('/dashboard');
    }

    // 🔥 LOGOUT
    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}