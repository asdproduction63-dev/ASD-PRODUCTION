<?php

use App\Http\Controllers\Api\HomeSummaryController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\ProjectDetailController;
use App\Http\Controllers\Api\ServiceDetailController;
use App\Http\Controllers\Api\ServiceListController;
use App\Http\Controllers\Api\ServiceProjectsController;
use Illuminate\Support\Facades\Route;

// Endpoint publik (tanpa login), dibatasi 60 permintaan per menit per IP.
Route::middleware('throttle:60,1')->group(function () {
    Route::get('/beranda', HomeSummaryController::class)->name('api.home');
    Route::get('/layanan', ServiceListController::class)->name('api.services.index');
    Route::get('/layanan/{service:slug}', ServiceDetailController::class)->name('api.services.show');
    Route::get('/layanan/{service:slug}/karya', ServiceProjectsController::class)->name('api.services.projects');
    Route::get('/karya', PortfolioController::class)->name('api.portfolio.index');
    Route::get('/karya/{project:slug}', ProjectDetailController::class)->name('api.projects.show');
});
