<?php

use App\Http\Controllers\Api\IncidentApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PedomanTeknisController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', [LandingController::class, 'index'])->name('home');

Route::post('/laporan/kirim', [LandingController::class, 'submit'])->name('community-report.submit');

Route::get('/news/{news}', [LandingController::class, 'showNews'])->name('news.show');
Route::get('/news', [LandingController::class, 'allNews'])->name('news.index');


Route::middleware('guest')->prefix('mk-secure-1a06z')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['admin'])->prefix('mk-secure-8x710-admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('news', NewsController::class)->except(['show']);
    Route::resource('pedoman-teknis', PedomanTeknisController::class)
        ->parameters([
            'pedoman-teknis' => 'pedoman_teknis'
        ])
        ->except(['show'])
        ->whereNumber('pedoman_teknis');

    Route::resource('users', UserController::class)->except(['show'])->whereNumber('user');
});


Route::middleware('api.key')->prefix('api')->group(function () {
    Route::get('/incidents/community', [IncidentApiController::class, 'index']);
    Route::get('/incidents/community/{id}', [IncidentApiController::class, 'show']);
});
