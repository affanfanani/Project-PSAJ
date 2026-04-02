<?php

use Illuminate\Support\Facades\Route;



//iki user
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('auth.login');
});

Route::get('/logout', function () {
    session()->flush(); 
    return redirect('/login');
})->name('logout');

Route::post('/login', function () {
    session(['login' => true]);
    return redirect('/dashboard');
});

Route::get('/register', function () {
    return view('auth.register');
});

Route::post('/register', function () {
    return redirect('/login'); 
});

Route::get('/dashboard', function () {
    if (!session('login')) return redirect('/login');
    return view('pages.dashboard.index');
});


Route::get('/permohonan', function () {
    return redirect()->route('permohonan.create');
});


Route::get('/permohonan/create', function () {
    if (!session('login')) return redirect('/login');
    return view('pages.permohonan.create');
})->name('permohonan.create');

Route::get('/permohonan/detail', function () {
    if (!session('login')) return redirect('/login');
    return view('pages.permohonan.detail');
})->name('permohonan.detail');

Route::get('/permohonan', function () {
    if (!session('login')) return redirect('/login');

    return view('pages.permohonan.index');
})->name('permohonan.index');

//iki gantien
Route::get('/profile', function () {
    if (!session('login')) return redirect('/login');

    return view('pages.profile.index', [
        'nama' => 'Dewa Maulana Rizz',
        'username' => 'Dewzyzyz',
        'kelas' => 'XII RPL 2'
    ]);
});



//admine 
Route::post('/admin', function () {
    return redirect('/admin');
});

Route::get('/login-admin', function () {
    return view('auth.adminlog');
});

Route::post('/login-admin', function () {
    return redirect('/admin');
});

Route::get('/admin', function () {
    return view('admin.dahsadmin.index');
});

Route::get('/admin/verifadmin', function () {
    // if (!session('admin')) return redirect('/');

    return view('admin.verifadmin.verif'); 
})->name('admin.verif');

Route::get('/admin/identitas', function () {
    return view('admin.verifadmin.identitas');
})->name('admin.identitas');

Route::get('/admin/permohonan', function () {
    return view('admin.permoadmin.permohonan');
})->name('admin.permohonan.index');

Route::get('/admin/permohonan/detail', function () {
    return view('admin.permoadmin.detail');
})->name('admin.permohonan.detail');