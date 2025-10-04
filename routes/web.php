<?php

use App\Http\Controllers\DishController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::post('/likeDish/{id}', [DishController::class, 'liked'])->name('likeDish');
    Route::get('/formDish', function () {
        return view('formDish');
    })->name('formCreate')->middleware('can:create dishes');
    Route::post('/createDish', [DishController::class, 'createDish'])->name('createDish')->middleware('can:create dishes');
    Route::post('/seeDish/{id}', [DishController::class, 'seeDish'])->name('seeDish');
    Route::post('/updateDish', [DishController::class, 'updateDish'])->name('updateDish')->middleware('can:update dishes');
});
