<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\WebsiteController;

Route::get('/', [BusinessController::class, 'index'])->name('home');
Route::get('/businesses/create', [BusinessController::class, 'create'])->name('businesses.create');
Route::post('/businesses', [BusinessController::class, 'store'])->name('businesses.store');
Route::get('/businesses/{business}', [BusinessController::class, 'show'])->name('businesses.show');
Route::post('/businesses/{business}/sources', [BusinessController::class, 'upload'])->name('businesses.upload');
Route::post('/businesses/{business}/generate', [WebsiteController::class, 'generate'])->name('websites.generate');
Route::get('/businesses/{business}/editor', [WebsiteController::class, 'edit'])->name('websites.edit');
Route::put('/sections/{section}', [WebsiteController::class, 'updateSection'])->name('sections.update');
Route::post('/sections/{section}/regenerate', [WebsiteController::class, 'regenerateSection'])->name('sections.regenerate');
Route::post('/facts/{fact}/confirm', [WebsiteController::class, 'confirmFact'])->name('facts.confirm');
Route::post('/businesses/{business}/publish', [WebsiteController::class, 'publish'])->name('websites.publish');
Route::get('/site/{slug}', [WebsiteController::class, 'publicShow'])->name('websites.public');
