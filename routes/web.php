<?php

use App\Http\Controllers\ArchiveController;
use App\Http\Controllers\ArchiveHistoryController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClassificationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

Route::middleware('auth')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/archives/public', [ArchiveController::class, 'publicIndex'])->name('archives.public');
    Route::get('/archives/confidential', [ArchiveController::class, 'confidentialIndex'])->name('archives.confidential');
    Route::post('/documents/{document}/archive', [ArchiveController::class, 'archive'])->name('documents.archive');
    Route::post('/documents/{document}/restore', [ArchiveController::class, 'restore'])->name('documents.restore');

    Route::resource('documents', DocumentController::class);
    Route::get('/documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');

    Route::get('/histories', [ArchiveHistoryController::class, 'index'])->name('histories.index');
    Route::get('/tracker', [ArchiveHistoryController::class, 'tracker'])->name('tracker.index');
    Route::post('/tracker/{document}/review', [ArchiveHistoryController::class, 'markReviewed'])->name('tracker.review');

    Route::middleware('role:admin')->group(function (): void {
        Route::resource('categories', CategoryController::class);
        Route::resource('classifications', ClassificationController::class);
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/print', [ReportController::class, 'print'])->name('reports.print');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/reports/csv', [ReportController::class, 'exportCsv'])->name('reports.csv');
    });
});
