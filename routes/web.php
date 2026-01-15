<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

// ================= PUBLIC ROUTES =================
Route::get('/', function () {
    return view('home');
});

Route::get('/program', function () {
    return view('program');
});

Route::get('/fasilitas/', function () {
    return view('member.fasilitas');
});

Route::get('/login', function () {
    return view('login');
});

// TEST ROUTE (boleh dihapus nanti)
Route::get('/tes', function () {
    return "Laravel Gymfit Jalan!";
});

// ================= ADMIN ROUTES =================
// tampilkan form login
Route::get('/admin/login', function () {
    return view('admin.login');
});

// proses login admin
Route::post('/admin/login', function (Request $request) {
    // akun admin (hardcode)
    if ($request->username === 'admin' && $request->password === 'admin123') {
        session(['admin' => true]);
        return redirect('/admin/dashboard');
    }

    return back()->with('error', 'Username atau Password salah');
});

// dashboard admin (protected)
Route::get('/admin/dashboard', function () {
    if (!session('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.dashboard');
});

// logout admin
Route::get('/admin/logout', function () {
    session()->forget('admin');
    return redirect('/admin/login');
});
// Kelola Kelas (protected)
Route::get('/admin/kelas', function () {
    if (!session('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.kelas');
});
// Kelola Fasilitas (protected)
Route::get('/admin/fasilitas', function () {
    if (!session('admin')) {
        return redirect('/admin/login');
    }
    return view('admin.fasilitas');
});

// ================= MEMBER ROUTES =================

// tampilkan form login member
Route::get('/member/login', function () {
    return view('member.login');
});

// proses login member
Route::post('/member/login', function (Request $request) {
    // akun member (hardcode)
    if ($request->username === 'member' && $request->password === 'member123') {
        session(['member' => true]);
        return redirect('/member/dashboard');
    }

    return back()->with('error', 'Username atau Password salah');
});

// dashboard member (protected)
Route::get('/member/dashboard', function () {
    if (!session('member')) {
        return redirect('/member/login');
    }
    return view('member.dashboard');
});

// logout member
Route::get('/member/logout', function () {
    session()->forget('member');
    return redirect('/member/login');
});
// Lihat Program (member)
Route::get('/member/program', function () {
    if (!session('member')) {
        return redirect('/member/login');
    }
    return view('member.program');
});

// Lihat Fasilitas (member)
Route::get('/member/fasilitas', function () {
    if (!session('member')) {
        return redirect('/member/login');
    }
    return view('member.fasilitas');
});


// Lihat Fasilitas (member)
Route::get('/member/daftar', function () {
    if (!session('member')) {
        return redirect('/member/login');
    }
    return view('member.daftar');
});
// Riwayat Member
Route::get('/member/riwayat', function () {
    if (!session('member')) {
        return redirect('/member/login');
    }
    return view('member.riwayat');
});


