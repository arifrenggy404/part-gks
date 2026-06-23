<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BpmjController;
use App\Http\Controllers\JadwalPartController;
use App\Http\Controllers\JemaatController;
use App\Http\Controllers\PelayanFirmanController;
use App\Http\Controllers\PendampingController;
use App\Http\Controllers\ProfilGerejaController;
use App\Http\Controllers\UserController;
use App\Models\Bpmj;
use App\Models\JadwalPart;
use App\Models\Jemaat;
use App\Models\PelayanFirman;
use App\Models\Pendamping;
use App\Models\ProfilGereja;
use App\Models\User;
use Illuminate\Http\Request;

// Dashboard Umum
Route::get('/', function (Request $request) {

    $jumlahJemaat = Jemaat::count();
    $jumlahPelayan = PelayanFirman::count();
    $jumlahJadwal = JadwalPart::count();
    $profil = ProfilGereja::first();
    $bpmj = Bpmj::all();

    $query = JadwalPart::with([
        'jemaat',
        'pelayanFirman',
        'pendamping'
    ]);

    if ($request->tanggal) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    // Filter Jemaat
    if ($request->jemaat) {
        $query->whereHas('jemaat', function ($q) use ($request) {
            $q->where('nama_jemaat', 'like', '%' . $request->jemaat . '%');
        });
    }

    // Filter Pelayan
    if ($request->pelayan) {
        $query->whereHas('pelayanFirman', function ($q) use ($request) {
            $q->where('nama', 'like', '%' . $request->pelayan . '%');
        });
    }

    $jadwals = $query
        ->orderBy('tanggal', 'desc')
        ->paginate(6);

    return view('home', compact(
        'jumlahJemaat',
        'jumlahPelayan',
        'jumlahJadwal',
        'jadwals',
        'profil',
        'bpmj',
    ));
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

// Dashboard Admin/Sekretaris
Route::get('/dashboard', function (Request $request) {

    if (!session()->has('user_id')) {
        return redirect('/login');
    }

    $jumlahUser = User::count();
    $jumlahJemaat = Jemaat::count();
    $jumlahPelayan = PelayanFirman::count();
    $jumlahPendamping = Pendamping::count();
    $jumlahJadwal = JadwalPart::count();

    $query = JadwalPart::with([
        'jemaat',
        'pelayanFirman',
        'pendamping'
    ]);

    // Filter Tanggal
    if ($request->tanggal) {
        $query->whereDate('tanggal', $request->tanggal);
    }

    // Filter Nama Jemaat
    if ($request->jemaat) {
        $query->whereHas('jemaat', function ($q) use ($request) {
            $q->where(
                'nama_jemaat',
                'like',
                '%' . $request->jemaat . '%'
            );
        });
    }

    // Filter Nama Pelayan
    if ($request->pelayan) {
        $query->whereHas('pelayanFirman', function ($q) use ($request) {
            $q->where(
                'nama',
                'like',
                '%' . $request->pelayan . '%'
            );
        });
    }

    $jadwalTerbaru = $query
        ->orderBy('tanggal', 'desc')
        ->take(6)
        ->get();

    return view('dashboard', compact(
        'jumlahUser',
        'jumlahJemaat',
        'jumlahPelayan',
        'jumlahPendamping',
        'jumlahJadwal',
        'jadwalTerbaru'
    ));

})->name('dashboard');

Route::resource('jemaat', JemaatController::class)
    ->except('show');

Route::resource('jadwal-part', JadwalPartController::class)
    ->except('show');

Route::resource('pelayan-firman', PelayanFirmanController::class)
    ->except('show');


Route::resource('pendamping', PendampingController::class)
    ->except('show');

Route::resource('user', UserController::class)
    ->except('show');

Route::resource('profil-gereja', ProfilGerejaController::class)
    ->except('show');

Route::resource('bpmj', BpmjController::class)
    ->except('show');

// Logout
Route::get('/logout', [AuthController::class, 'logout']);

Route::get('/jemaat/cetak', [JemaatController::class, 'cetak'])
    ->name('jemaat.cetak');

Route::get('/jadwal-part/cetak', [JadwalPartController::class, 'cetak'])
    ->name('jadwal-part.cetak');