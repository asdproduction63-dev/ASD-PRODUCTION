<?php

use App\Http\Controllers\BrandStoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ServiceController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/layanan', [ServiceController::class, 'index'])->name('services.index');
Route::get('/layanan/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/karya', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/karya/{project:slug}', [ProjectController::class, 'show'])->name('projects.show');

Route::get('/cerita-brand', [BrandStoryController::class, 'show'])->name('brand.story');
