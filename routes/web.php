<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Models\Sale;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Seed Sales Route
|--------------------------------------------------------------------------
*/

Route::get('/seed-sales', function () {

    Sale::create([
        'amount' => 1200,
        'sale_date' => '2026-01-10'
    ]);

    Sale::create([
        'amount' => 2200,
        'sale_date' => '2026-02-12'
    ]);

    Sale::create([
        'amount' => 1800,
        'sale_date' => '2026-03-15'
    ]);

    Sale::create([
        'amount' => 3000,
        'sale_date' => '2026-04-18'
    ]);

    Sale::create([
        'amount' => 2500,
        'sale_date' => '2026-05-20'
    ]);

    return "Sales Added Successfully!";
});

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';