<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\AuthController; // อย่าลืมเพิ่มการ import AuthController

// หน้าแรก
Route::get('/', function () {
    return view('home');
});

// Route สำหรับจัดการ tickets ทั้งหมด โดยไม่ต้องการการล็อกอิน
Route::resource('tickets', TicketController::class);

Route::middleware(['web'])->group(function() {
// Route สำหรับหน้า Login
Route::get('login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('login', [AuthController::class, 'login'])->name('login.submit');

// Route สำหรับหน้า Register
Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('register', [AuthController::class, 'register'])->name('register.submit');
});

// หน้า Home
Route::get('/', function () {
    return view('home');
})->name('home');  // กำหนด route ชื่อ home

// Route สำหรับการออกจากระบบ
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// หน้าอื่น ๆ ที่ต้องการล็อกอินสามารถใช้ middleware 'auth'
Route::middleware('auth')->group(function () {
    Route::resource('tickets', TicketController::class); // ทำให้สามารถเข้าถึง resources/tickets ได้เฉพาะผู้ที่ล็อกอินแล้ว
});
