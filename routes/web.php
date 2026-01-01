<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

use App\Models\User;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\JasaController;
use App\Http\Controllers\DonasiUangController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminUserController;

/*
|--------------------------------------------------------------------------
| HALAMAN AWAL
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('home');
})->name('home');

/*
|--------------------------------------------------------------------------
| LOGIN & REGISTER (VIEW)
|--------------------------------------------------------------------------
*/
Route::view('/login', 'login')->name('login');
Route::view('/register', 'register')->name('register');

/*
|--------------------------------------------------------------------------
| PROSES LOGIN
|--------------------------------------------------------------------------
*/
Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah',
    ]);
})->name('login.proses');

/*
|--------------------------------------------------------------------------
| PROSES REGISTER
|--------------------------------------------------------------------------
*/
Route::post('/register', function (Request $request) {
    $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',
    ]);

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->route('login')->with('success', 'Akun berhasil dibuat');
})->name('register.submit');

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect()->route('home');
})->name('logout');

/*
|--------------------------------------------------------------------------
| DASHBOARD (WAJIB LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| SEMUA FITUR YANG WAJIB LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

   Route::middleware('auth')->group(function () {

    
    // BARANG
    Route::resource('barang', BarangController::class)
        ->only(['index', 'store', 'create', 'edit', 'update', 'destroy']);

    // DONASI UANG
    Route::resource('uang', DonasiUangController::class)->only([
        'index', 'create', 'store','edit','update'
    ]);

    // JASA
    Route::resource('jasa', JasaController::class)->only(['index']);
    Route::resource('jasa', JasaController::class);

    
    // USER
    Route::get('/user', [UserController::class, 'index'])
        ->name('user.index');
});

    Route::middleware(['auth'])->group(function () {
    Route::get('/uang', [DonasiUangController::class, 'index'])->name('uang.index');
    Route::get('/uang/create', [DonasiUangController::class, 'create'])->name('uang.create');
    Route::post('/uang', [DonasiUangController::class, 'store'])->name('uang.store');

    Route::get('/uang/{id}/edit', [DonasiUangController::class, 'edit'])->name('uang.edit');
    Route::put('/uang/{id}', [DonasiUangController::class, 'update'])->name('uang.update');
    Route::delete('/uang/{id}', [DonasiUangController::class, 'destroy'])->name('uang.destroy');
});
    //qris
    Route::get('/uang/{id}/qris', function ($id) {
    $donasi = \App\Models\DonasiUang::findOrFail($id);
    return view('Donasi.qris', compact('donasi'));
    })->name('uang.qris');

  
    //jasa
    Route::middleware('auth')->group(function () {
    Route::resource('jasa', JasaController::class);
});



});

// UNTUK HALAMAN PROFIL

use App\Http\Controllers\ProfileController;

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


//role admin
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index'])->name('admin.users');
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit']);
    Route::put('/users/{user}', [AdminUserController::class, 'update']);
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy']);
});

    Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
    });


    Route::middleware(['auth'])->group(function () {
    Route::get('/admin/users', [AdminUserController::class, 'index'])
        ->name('admin.users.index');

    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])
        ->name('admin.users.destroy');

    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])
        ->name('admin.users.update');
});



    



