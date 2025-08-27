<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\EventController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (for all users)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('events', EventController::class);
});

// ✅ User routes (for registration/unregistration)
// Route::middleware(['auth', 'role:user'])->group(function () {
//     Route::get('/my-events', [\App\Http\Controllers\EventController::class, 'myEvents'])->name('my-events');
//     Route::post('/events/{event}/register', [\App\Http\Controllers\EventController::class, 'register'])->name('events.register');
//     Route::delete('/events/{event}/unregister', [\App\Http\Controllers\EventController::class, 'unregister'])->name('events.unregister');
// });
Route::middleware(['auth', 'role:user'])->prefix('user')->name('user.')->group(function () {
    Route::get('events', [\App\Http\Controllers\EventController::class, 'index'])->name('events.index');
    Route::get('my-events', [\App\Http\Controllers\EventController::class, 'myEvents'])->name('events.my-events');
    Route::post('events/{event}/register', [\App\Http\Controllers\EventController::class, 'register'])->name('events.register');
});
require __DIR__.'/auth.php';
