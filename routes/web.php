<?php

use App\Http\Controllers\Admin\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('app'));

Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\AdminBasicAuth::class)->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/conversations', [DashboardController::class, 'conversations'])->name('conversations');
    Route::get('/conversations/{conversation}', [DashboardController::class, 'showConversation'])->name('conversations.show');
});
