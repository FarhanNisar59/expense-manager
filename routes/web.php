<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    
    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    
    // Expense routes
    Route::resource('expenses', ExpenseController::class);
    Route::get('expenses/daily/summary', [ExpenseController::class, 'dailySummary'])->name('expenses.daily-summary');
    
    // Loan routes
    Route::resource('loans', LoanController::class);
    Route::post('loans/{loan}/payment', [LoanController::class, 'addPayment'])->name('loans.add-payment');
});