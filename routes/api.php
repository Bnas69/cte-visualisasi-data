<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard-summary', [DashboardController::class, 'summaryApi'])->name('api.dashboard.summary');
