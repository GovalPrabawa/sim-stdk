<?php

use App\Livewire\Auth\Login;
use App\Livewire\Users\Home;
use Illuminate\Http\Request;
use App\Livewire\Users\Berita;

// Dashboard
use App\Livewire\Users\Galeri;

// Anggota
use App\Livewire\Auth\Register;
use App\Livewire\Users\Kegiatan;
use App\Livewire\Users\Keuangan;
use App\Livewire\Users\BeritaDetail;


// Kegiatan
use Illuminate\Support\Facades\Route;


// Absensi
use App\Livewire\Absensi\Index as AbsensiIndex;
use App\Livewire\Absensi\Create as AbsensiCreate;
use App\Livewire\Absensi\Edit as Absensiedit;
use App\Livewire\Absensi\Show as AbsensiShow;
use App\Livewire\Auth\ChangePassword;

// Keuangan
use App\Livewire\Berita\Edit as BeritaEdit;
use App\Livewire\Berita\Show as BeritaShow;
use App\Livewire\Galeri\Edit as GaleriEdit;
use App\Livewire\Galeri\Show as GaleriShow;

// Galeri
use App\Livewire\Anggota\Edit as AnggotaEdit;
use App\Livewire\Anggota\Show as AnggotaShow;
use App\Livewire\Berita\Index as BeritaIndex;
use App\Livewire\Galeri\Index as GaleriIndex;

// Inventaris
use App\Livewire\Profil\Index as ProfilIndex;
use App\Livewire\Anggota\Index as AnggotaIndex;
use App\Livewire\Berita\Create as BeritaCreate;


// Berita
use App\Livewire\Galeri\Create as GaleriCreate;
use App\Livewire\Kegiatan\Edit as KegiatanEdit;
use App\Livewire\Kegiatan\Show as KegiatanShow;
use App\Livewire\Keuangan\Edit as KeuanganEdit;

// Profil
use App\Livewire\Keuangan\Show as KeuanganShow;
use App\Livewire\Profil\Update as ProfilUpdate;


// Users Landing page
use App\Livewire\Anggota\Create as AnggotaCreate;
use App\Livewire\Kegiatan\Index as KegiatanIndex;
use App\Livewire\Keuangan\Index as KeuanganIndex;
use App\Livewire\Dashboard\Index as DashboardIndex;
use App\Livewire\Inventaris\Edit as InventarisEdit;
use App\Livewire\Inventaris\Show as InventarisShow;

use App\Livewire\Kegiatan\Create as KegiatanCreate;
use App\Livewire\Keuangan\Create as KeuanganCreate;
use App\Livewire\Inventaris\Index as InventarisIndex;
use App\Livewire\Inventaris\Create as InventarisCreate;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use App\Livewire\Anggota\Verifikasi as AnggotaVerifikasi;



use App\Livewire\Auth\ForgotPassword;
use App\Livewire\Auth\ResetPassword;
// Route::get('/landingpage', Login::class)->middleware('guest');
// Route::get('/landingpage', function () {
//     return view('layouts.landingpage');
// });


// // halaman notice (minta user cek email)
// Route::get('/email/verify', VerifyEmail::class)->middleware('auth')->name('verification.notice');

// // link verifikasi (yang diklik di email)
// Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
//     $request->fulfill();
//     return redirect()->route('users.beranda')->with('success', 'Email berhasil diverifikasi!');
// })->middleware(['auth', 'signed'])->name('verification.verify');

// // kirim ulang link verifikasi
// Route::post('/email/verification-notification', function (Request $request) {
//     $request->user()->sendEmailVerificationNotification();
//     return back()->with('message', 'Link verifikasi sudah dikirim ulang!');
// })->middleware(['auth', 'throttle:6,1'])->name('verification.send');

use App\Http\Controllers\Auth\SocialController;

Route::get('auth/google/redirect', [SocialController::class, 'redirectToGoogle'])->name('auth.google.redirect');
Route::get('auth/google/callback', [SocialController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::get('/forgot-password', ForgotPassword::class)->name('password.request');
Route::get('/reset-password/{token}', ResetPassword::class)->name('password.reset');



// Notice
Route::get('/email/verify', function () {
    return view('livewire.auth.verify-email');
})->middleware('auth')->name('verification.notice');

// Verify
Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
    $request->fulfill();
    return redirect()->route('users.beranda'); // ganti sesuai route setelah verifikasi
})->middleware(['auth', 'signed'])->name('verification.verify');

// Resend
Route::post('/email/verification-notification', function (Request $request) {
    $request->user()->sendEmailVerificationNotification();
    return back()->with('message', 'Link verifikasi baru sudah dikirim ke email Anda!');
})->middleware(['auth', 'throttle:6,1'])->name('verification.send');





Route::get('/register', Register::class)->name('register')->middleware('guest');

Route::get('/', Login::class)->name('login')->middleware('guest');
Route::get('/login', Login::class)->name('login')->middleware('guest');

Route::get('/', Home::class)->name('users.beranda');
Route::get('/kegiatan-stt', Kegiatan::class)->name('users.kegiatan');
Route::get('/keuangan-stt', Keuangan::class)->name('users.keuangan');
Route::get('/galeri-stt', Galeri::class)->name('users.galeri');

Route::prefix('beritastt')->group(function () {
    Route::get('/berita-stt', Berita::class)->name('beritastt.index');
    Route::get('/berita-stt/show/{id}', BeritaDetail::class)->name('beritastt.show');
});


Route::middleware(['auth', 'profil', 'verified'])->group(function () {
    Route::prefix('profil')->group(function () {
        Route::get('/', ProfilIndex::class)->name('profil.index');
        Route::get('/update', ProfilUpdate::class)->name('profil.update');
        Route::get('/password', ChangePassword::class)->name('profil.password');
        // Route::get('/create', ProfilCreate::class)->name('profil.create');
        // Route::get('/edit/{id}', ProfilEdit::class)->name('profil.edit');
        // Route::get('/show/{id}', ProfilShow::class)->name('profil.show');

    });
});

Route::middleware(['auth'])->group(function () {
    // Route::get('/profil/password', ChangePassword::class)->name('profil.password');
});


Route::middleware(['auth', 'admin', 'verified'])->group(function () {
    // dashboard
    Route::get('/dashboard', DashboardIndex::class)->name('dashboard.index');

    // anggota
    Route::prefix('anggota')->group(function () {
        Route::get('/', AnggotaIndex::class)->name('anggota.index');
        Route::get('/create', AnggotaCreate::class)->name('anggota.create');
        Route::get('/verifikasi', AnggotaVerifikasi::class)->name('anggota.verifikasi');
        Route::get('/edit/{id}', AnggotaEdit::class)->name('anggota.edit');
        Route::get('/show/{id}', AnggotaShow::class)->name('anggota.show');
    });

    // kegiatan 
    Route::prefix('kegiatan')->group(function () {
        Route::get('/', KegiatanIndex::class)->name('kegiatan.index');
        Route::get('/create', KegiatanCreate::class)->name('kegiatan.create');
        Route::get('/edit/{id}', KegiatanEdit::class)->name('kegiatan.edit');
        Route::get('/show/{id}', KegiatanShow::class)->name('kegiatan.show');
    });

    // Absensi
    Route::prefix('absensi')->group(function () {
        Route::get('/', AbsensiIndex::class)->name('absensi.index');
        Route::get('/create', AbsensiCreate::class)->name('absensi.create');
        Route::get('/edit/{activity_id}', AbsensiEdit::class)->name('absensi.edit');
        Route::get('/show/{activity_id}', AbsensiShow::class)->name('absensi.show');
    });

    // keuangan
    Route::prefix('keuangan')->group(function () {
        Route::get('/', KeuanganIndex::class)->name('keuangan.index');
        Route::get('/create', KeuanganCreate::class)->name('keuangan.create');
        Route::get('/edit/{id}', KeuanganEdit::class)->name('keuangan.edit');
        Route::get('/show/{id}', KeuanganShow::class)->name('keuangan.show');
    });

    // galeri 
    Route::prefix('galeri')->group(function () {
        Route::get('/', GaleriIndex::class)->name('galeri.index');
        Route::get('/create', GaleriCreate::class)->name('galeri.create');
        Route::get('/edit/{id}', GaleriEdit::class)->name('galeri.edit');
        Route::get('/show/{id}', GaleriShow::class)->name('galeri.show');
    });

    // inventaris
    Route::prefix('inventaris')->group(function () {
        Route::get('/', InventarisIndex::class)->name('inventaris.index');
        Route::get('/create', InventarisCreate::class)->name('inventaris.create');
        Route::get('/edit/{id}', InventarisEdit::class)->name('inventaris.edit');
        Route::get('/show/{id}', InventarisShow::class)->name('inventaris.show');
    });

    // berita
    Route::prefix('berita')->group(function () {
        Route::get('/', BeritaIndex::class)->name('berita.index');
        Route::get('/create', BeritaCreate::class)->name('berita.create');
        Route::get('/edit/{id}', BeritaEdit::class)->name('berita.edit');
        Route::get('/show/{id}', BeritaShow::class)->name('berita.show');
    });

    Route::prefix('berita')->group(function () {
        Route::get('/', BeritaIndex::class)->name('berita.index');
        Route::get('/create', BeritaCreate::class)->name('berita.create');
        Route::get('/edit/{id}', BeritaEdit::class)->name('berita.edit');
        Route::get('/show/{id}', BeritaShow::class)->name('berita.show');
    });
});
