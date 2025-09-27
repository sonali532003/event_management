<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Ye file aapke saare web routes define karti hai. Ye routes 
| RouteServiceProvider dwara load hote hain aur sab par 
| "web" middleware group apply hota hai.
|--------------------------------------------------------------------------
*/

// 🏠 Home / Welcome Page
Route::get('/', function () {
    return view('welcome');
});

// 👤 Custom Registration Routes (agar aap apna registration override karna chahte ho)
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

// 🔐 Auth Routes (Breeze / Jetstream dwara generate)
require __DIR__ . '/auth.php';

// ✅ Protected Routes (Authenticated & Verified Users only)
Route::middleware(['auth', 'verified'])->group(function () {

    // 📊 Dashboard (Admin + User dono ke liye EventController@index)
    Route::get('/dashboard', [EventController::class, 'index'])->name('dashboard');

    // 👤 Profile Routes
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'edit'])->name('edit');
        Route::patch('/', [ProfileController::class, 'updateProfile'])->name('update');
        Route::patch('/password', [ProfileController::class, 'updatePassword'])->name('password');
        Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
    });

    // 🎉 Event Routes
    Route::prefix('events')->name('events.')->group(function () {

        // ➕ Create & Store Event (User)
        Route::get('/create', [EventController::class, 'create'])->name('create');
        Route::post('/', [EventController::class, 'store'])->name('store');

        // 👀 View Event (Admin or Owner only)
        Route::get('/{event}', [EventController::class, 'view'])->name('view');

        // ✏️ Edit & Update Event (Admin or Owner only)
        Route::get('/{event}/edit', [EventController::class, 'edit'])->name('edit');
        Route::put('/{event}', [EventController::class, 'update'])->name('update');

        // ✅ Approve Event (Admin only)
        Route::post('/{event}/approve', [EventController::class, 'approve'])->name('approve');

        // 🗑️ Delete Event (Admin or Owner only)
        Route::delete('/{event}', [EventController::class, 'destroy'])->name('destroy');
    });
});
