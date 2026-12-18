<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OutgoingTransactionController;
use App\Http\Controllers\IncomingTransactionController;
use App\Http\Controllers\BankBalanceController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('home'))->name('home');

Route::get('/admin/login', [AuthController::class, 'showLogin'])->defaults('panel', 'admin')->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->defaults('panel', 'admin')->name('admin.login.submit');
Route::post('/admin/logout', [AuthController::class, 'logout'])->defaults('panel', 'admin')->middleware('auth:admin')->name('admin.logout');
Route::get('/customer/login', [AuthController::class, 'showLogin'])->defaults('panel', 'customer')->name('customer.login');
Route::post('/customer/login', [AuthController::class, 'login'])->defaults('panel', 'customer')->name('customer.login.submit');
Route::post('/customer/logout', [AuthController::class, 'logout'])->defaults('panel', 'customer')->middleware('auth:customer')->name('customer.logout');
Route::get('/customer/register', [AuthController::class, 'showRegister'])->name('customer.register');
Route::post('/customer/register', [AuthController::class, 'register'])->name('customer.register.submit');
Route::prefix('admin')->name('admin.')->middleware(['auth:admin', 'role:1'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/bank-balance', [BankBalanceController::class, 'edit'])->name('bank-balance.edit');
    Route::put('/bank-balance', [BankBalanceController::class, 'update'])->name('bank-balance.update');
    Route::get('/transactions/outgoing', [OutgoingTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/outgoing/create', [OutgoingTransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions/outgoing', [OutgoingTransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/outgoing/{transaction}/edit', [OutgoingTransactionController::class, 'edit'])->name('transactions.edit');
    Route::put('/transactions/outgoing/{transaction}', [OutgoingTransactionController::class, 'update'])->name('transactions.update');
    Route::delete('/transactions/outgoing/{transaction}', [OutgoingTransactionController::class, 'destroy'])->name('transactions.destroy');
    Route::get('/transactions/outgoing/{transaction}/file', [OutgoingTransactionController::class, 'download'])->name('transactions.download');
    Route::get('/transactions/outgoing/{transaction}/image', [OutgoingTransactionController::class, 'preview'])->name('transactions.preview');
    Route::get('/transactions/incoming', [IncomingTransactionController::class, 'index'])->name('incoming-transactions.index');
    Route::get('/transactions/incoming/create', [IncomingTransactionController::class, 'create'])->name('incoming-transactions.create');
    Route::post('/transactions/incoming', [IncomingTransactionController::class, 'store'])->name('incoming-transactions.store');
    Route::get('/transactions/incoming/{transaction}/edit', [IncomingTransactionController::class, 'edit'])->name('incoming-transactions.edit');
    Route::put('/transactions/incoming/{transaction}', [IncomingTransactionController::class, 'update'])->name('incoming-transactions.update');
    Route::delete('/transactions/incoming/{transaction}', [IncomingTransactionController::class, 'destroy'])->name('incoming-transactions.destroy');
    Route::get('/transactions/incoming/{transaction}/file', [IncomingTransactionController::class, 'download'])->name('incoming-transactions.download');
    Route::get('/transactions/incoming/{transaction}/image', [IncomingTransactionController::class, 'preview'])->name('incoming-transactions.preview');
});
Route::prefix('customer')->name('customer.')->middleware(['auth:customer', 'role:0'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'customer'])->name('dashboard');
    Route::get('/transactions/outgoing', [DashboardController::class, 'customerOutgoingTransactions'])->name('transactions.outgoing');
    Route::get('/transactions/incoming', [DashboardController::class, 'customerIncomingTransactions'])->name('transactions.incoming');
    Route::get('/transactions/outgoing/{transaction}/image', [OutgoingTransactionController::class, 'customerPreview'])->name('transactions.outgoing.preview');
    Route::get('/transactions/incoming/{transaction}/image', [IncomingTransactionController::class, 'customerPreview'])->name('transactions.incoming.preview');
});
