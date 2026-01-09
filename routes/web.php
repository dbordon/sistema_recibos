<?php

use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
   // return view('welcome');
    return redirect()->route('receipts.index');

});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('receipts/{receipt}/pdf', [\App\Http\Controllers\ReceiptController::class, 'pdf'])
    ->name('receipts.pdf');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('receipts', ReceiptController::class)->only(['index','create','store','show','edit','update','destroy']);
    Route::post('receipts/{receipt}/duplicate', [\App\Http\Controllers\ReceiptController::class, 'duplicate'])
    ->name('receipts.duplicate');
});

require __DIR__.'/auth.php';
