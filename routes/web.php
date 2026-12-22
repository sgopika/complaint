<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ComplaintController;
Route::get('/', function () {
    return view('welcome');
});



Route::get('/login', function () {
    return view('auth/login');
})->name('login');

Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');


Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
    Route::get('/admin/complaints', [ComplaintController::class, 'admin_complaintlist'])->name('admin_complaintlist');
    Route::get('/admin/assign_officer/{id}', [ComplaintController::class, 'assign_officer'])->name('assign_officer');


});

Route::middleware(['auth', 'role:officer'])->group(function () {

    Route::get('/officer/dashboard', function () {
        return view('officer.dashboard');
    })->name('officer.dashboard');
    Route::get('/officer/complaints', [ComplaintController::class, 'officer_complaintlist'])->name('officer_complaintlist');
    Route::get('/officer/check_complaint/{id}', [ComplaintController::class, 'check_complaint'])->name('check_complaint');
    Route::post('/officer/remarks_added/{complaint}', [ComplaintController::class, 'remarks_added'])->name('remarks_added');

});

Route::middleware(['auth', 'role:citizen'])->group(function () {

    Route::get('/citizen/dashboard', function () {
        return view('citizen.dashboard');
    })->name('citizen.dashboard');

    Route::resource('complaints', ComplaintController::class);

});