<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminLostController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\LostController;
use App\Http\Controllers\User\FoundController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\NotificationAdminController;

Route::get('/auth/redirect-google', [AuthController::class, 'redirectToGoogle'])->name('redirect.google');
Route::get('/oauthcallback', [AuthController::class, 'handleGoogleCallback']);

/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('landing');
})->name('landing');


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (Protected by islogin)
|--------------------------------------------------------------------------
*/
Route::middleware(['islogin','role:admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    // Manajemen Akun User
    Route::resource('/admin/users', UserManagementController::class)
        ->names('admin.users');

    //Profile Admin
    Route::get('/profile', [AdminProfileController::class, 'index'])
        ->name('admin.profile.index');

    Route::get('/profile/edit', [AdminProfileController::class, 'edit'])
        ->name('admin.profile.edit');

    Route::post('/profile/update', [AdminProfileController::class, 'update'])
        ->name('admin.profile.update');


        // 🔔 Notifications Admin
    Route::get('/notification', [NotificationAdminController::class, 'index'])
        ->name('admin.notification.index');

    /*
    |--------------------------------------------------------------------------
    | DAFTAR KEHILANGAN (ADMIN)
    |--------------------------------------------------------------------------
    */
    Route::prefix('admin/losts')->name('admin.losts.')->group(function () {

        Route::get('/', [AdminLostController::class, 'index'])
            ->name('index');

        Route::post('/{id}/accept', [AdminLostController::class, 'accept'])
            ->name('accept');

        Route::post('/{id}/reject', [AdminLostController::class, 'reject'])
            ->name('reject');
    });
});


/*
|--------------------------------------------------------------------------
| USER ROUTES (Protected by islogin)
|--------------------------------------------------------------------------
*/
Route::middleware(['islogin','role:user'])->group(function () {

    // Dashboard User
    Route::get('/user/dashboard', [UserDashboardController::class, 'dashboard'])
        ->name('user.dashboard');


    /*
    |--------------------------------------------------------------------------
    | CRUD LAPORAN KEHILANGAN
    |--------------------------------------------------------------------------
    */
    Route::get('/lost',              [LostController::class, 'index'])->name('lost.index');
    Route::get('/lost/create',       [LostController::class, 'create'])->name('lost.create');
    Route::post('/lost',             [LostController::class, 'store'])->name('lost.store');
    Route::get('/lost/{id}/edit',    [LostController::class, 'edit'])->name('lost.edit');
    Route::put('/lost/{id}',         [LostController::class, 'update'])->name('lost.update');
    Route::delete('/lost/{id}',      [LostController::class, 'destroy'])->name('lost.destroy');


    /*
    |--------------------------------------------------------------------------
    | CRUD LAPORAN PENEMUAN BARANG
    |--------------------------------------------------------------------------
    */
    Route::get('/found',             [FoundController::class, 'index'])->name('found.index');
    Route::get('/found/create',      [FoundController::class, 'create'])->name('found.create');
    Route::post('/found',            [FoundController::class, 'store'])->name('found.store');
    Route::get('/found/{id}/edit',   [FoundController::class, 'edit'])->name('found.edit');
    Route::put('/found/{id}',        [FoundController::class, 'update'])->name('found.update');
    Route::delete('/found/{id}',     [FoundController::class, 'destroy'])->name('found.destroy');


    /*
    |--------------------------------------------------------------------------
    | USER SETTINGS
    |--------------------------------------------------------------------------
    */
    Route::get('/settings',                              [UserController::class, 'settings'])
        ->name('user.settings');

    Route::post('/settings/profile/update',              [UserController::class, 'updateProfile'])
        ->name('user.settings.update');

    Route::post('/settings/password/update',             [UserController::class, 'updatePassword'])
        ->name('user.settings.password');


    /*
    |--------------------------------------------------------------------------
    | NOTIFIKASI USER
    |--------------------------------------------------------------------------
    */
    Route::get('/user/notifications', [NotificationController::class, 'index'])
        ->name('user.notifications');
});
