<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\FoodRequestController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect()->route('dashboard') : view('welcome'))->name('home');
Route::middleware('guest')->group(function () {
    Route::get('login',[AuthenticatedSessionController::class,'create'])->name('login'); Route::post('login',[AuthenticatedSessionController::class,'store']);
    Route::get('registro',[RegisteredUserController::class,'create'])->name('register'); Route::post('registro',[RegisteredUserController::class,'store']);
    Route::get('olvide-contrasena',[PasswordResetLinkController::class,'create'])->name('password.request'); Route::post('olvide-contrasena',[PasswordResetLinkController::class,'store'])->name('password.email');
    Route::get('restablecer-contrasena/{token}',[NewPasswordController::class,'create'])->name('password.reset'); Route::post('restablecer-contrasena',[NewPasswordController::class,'store'])->name('password.store');
});
Route::middleware('auth')->group(function () {
    Route::post('logout',[AuthenticatedSessionController::class,'destroy'])->name('logout');
    Route::get('dashboard',[DashboardController::class,'index'])->name('dashboard');
    Route::resource('donaciones',DonationController::class)->parameters(['donaciones'=>'donation'])->names('donations');
    Route::get('donaciones/{donation}/solicitar',[FoodRequestController::class,'create'])->name('requests.create'); Route::post('donaciones/{donation}/solicitar',[FoodRequestController::class,'store'])->name('requests.store');
    Route::get('solicitudes',[FoodRequestController::class,'index'])->name('requests.index'); Route::patch('solicitudes/{foodRequest}',[FoodRequestController::class,'update'])->name('requests.update');
    Route::get('perfil',[ProfileController::class,'edit'])->name('profile.edit'); Route::put('perfil',[ProfileController::class,'update'])->name('profile.update');
    Route::get('configuracion',[SettingsController::class,'edit'])->name('settings.edit'); Route::put('configuracion/contrasena',[SettingsController::class,'updatePassword'])->name('settings.password');
    Route::middleware('role:admin')->group(function () {
        Route::get('usuarios',[UserController::class,'index'])->name('users.index'); Route::patch('usuarios/{user}',[UserController::class,'update'])->name('users.update');
        Route::resource('donantes',DonorController::class)->except('show')->parameters(['donantes'=>'donor'])->names('donors');
        Route::resource('organizaciones',OrganizationController::class)->except('show')->parameters(['organizaciones'=>'organization'])->names('organizations');
        Route::get('categorias',[CategoryController::class,'index'])->name('categories.index'); Route::post('categorias',[CategoryController::class,'store'])->name('categories.store'); Route::put('categorias/{category}',[CategoryController::class,'update'])->name('categories.update'); Route::delete('categorias/{category}',[CategoryController::class,'destroy'])->name('categories.destroy');
        Route::get('reportes',[ReportController::class,'index'])->name('reports.index');
    });
});
