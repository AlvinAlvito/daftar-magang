<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserProfile;

/*
|--------------------------------------------------------------------------
| Landing
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('index'); // landing page, tampilkan feedback disini
})->name('index');

/*
|--------------------------------------------------------------------------
| Halaman Auth (Login & Register di satu halaman)
|--------------------------------------------------------------------------
*/
Route::get('/login', function () {
    return view('login'); // 1 halaman berisi modal login & form register (template kamu)
})->name('login');

/*
|--------------------------------------------------------------------------
| Proses Login (Admin statis / User email+password)
|--------------------------------------------------------------------------
*/
Route::post('/', function (Request $request) {
    $username = $request->username;
    $password = $request->password;

    // ===== Admin manual (statis) =====
    if ($username === 'admin' && $password === 'admin') {
        session([
            'role'     => 'admin',
            'is_admin' => true,
            'user_id'  => 0,
        ]);
        return redirect('/admin');
    }

    // ===== User: login dengan email + password =====
    $user = User::where('email', $username)->first();

    if ($user && Hash::check($password, $user->password)) {
        session([
            'role'    => 'user',
            'is_user' => true,
            'user_id' => $user->id,
        ]);
        return redirect('/user');
    }

    return back()->withErrors(['login' => 'Email atau Password salah!']);
})->name('login.proses');

/*
|--------------------------------------------------------------------------
| Proses Register (nama, email, password)
|--------------------------------------------------------------------------
*/
Route::post('/register', function (Request $request) {
    $request->validate([
        'name'     => 'required|string|max:255',
        'email'    => 'required|email:rfc,dns|unique:users,email',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name'     => $request->name,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role'     => 'user',
    ]);

    UserProfile::create([
        'user_id'     => $user->id,
        'birth_date'  => null,
        'gender'      => null,
        'institution' => null,
        'whatsapp'    => null,
    ]);

    // flash message ke session
    session()->flash('registered', true);

    // redirect ke login agar modal tampil
    return redirect('/login');
})->name('register.proses');

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/
Route::get('/logout', function () {
    session()->forget(['role', 'is_admin', 'is_user', 'user_id']);
    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Dashboard Admin (contoh)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\AkunPegawaiController;
use App\Http\Controllers\Admin\AkunPimpinanController;
use App\Http\Controllers\Admin\SuratAdminController;


/*
|--------------------------------------------------------------------------
| Dashboard User (placeholder)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\User\DashboardController as UserDashboardController;

Route::get('/user', function () {
    if (!session('is_user')) return redirect('/login');
    return app(UserDashboardController::class)->index(request());
})->name('user.index');

Route::get('/user/dashboard', fn() => redirect()->route('user.index'))->name('user.dashboard');

use App\Http\Controllers\User\ApplicationController;

// Form pengajuan magang
Route::get('/user/apply', [ApplicationController::class, 'create'])
    ->name('user.apply.form');

// Simpan pengajuan magang
Route::post('/user/apply', [ApplicationController::class, 'store'])
    ->name('user.apply.store');

use App\Http\Controllers\User\ProfileController;

Route::get('/user/profile', [ProfileController::class, 'show'])
    ->name('user.profile');

Route::put('/user/profile', [ProfileController::class, 'update'])
    ->name('user.profile.update');


use App\Http\Controllers\User\FeedbackController as UserFeedbackController;
use App\Http\Controllers\Admin\FeedbackController as AdminFeedbackController;

/* =========================
|  USER: Feedback
|========================= */
Route::get('/user/feedback', [UserFeedbackController::class, 'create'])
    ->name('user.feedback.form');

Route::post('/user/feedback', [UserFeedbackController::class, 'store'])
    ->name('user.feedback.store');

/* =========================
|  ADMIN: Moderasi Feedback
|========================= */
use App\Http\Controllers\Admin\FeedbackController;

Route::get('/admin/feedback', [FeedbackController::class, 'index'])->name('admin.feedback.index');
Route::put('/admin/feedback/{id}/approve', [FeedbackController::class, 'approve'])->name('admin.feedback.approve');
Route::put('/admin/feedback/{id}/reject', [FeedbackController::class, 'reject'])->name('admin.feedback.reject');
Route::delete('/admin/feedback/{id}', [FeedbackController::class, 'destroy'])->name('admin.feedback.destroy');


Route::get('/admin', function () {
    if (!session('is_admin')) return redirect('/');
    return app(\App\Http\Controllers\Admin\DashboardController::class)->index(request());
})->name('admin.index');

use App\Http\Controllers\Admin\ApplicantController as AdminApplicantController;

Route::get('/admin/pendaftar', [AdminApplicantController::class, 'index'])
    ->name('admin.applicants.index');

Route::put('/admin/pendaftar/{id}/status', [AdminApplicantController::class, 'updateStatus'])
    ->name('admin.applicants.status');

Route::delete('/admin/pendaftar/{id}', [AdminApplicantController::class, 'destroy'])
    ->name('admin.applicants.destroy');
