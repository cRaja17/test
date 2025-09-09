<?php

use App\Http\Controllers;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', action: [Controllers\UserController::class, 'index'])->name('index');
Route::get('statistics', action: [Controllers\OrderController::class, 'statistics'])->name('statistics');
// Crawl routes
Route::get('/crawl', [Controllers\CrawlController::class, 'index'])->name('crawl.index');
Route::post('/crawl', [Controllers\CrawlController::class, 'crawl'])->name('crawl.process');

Route::get('/trino/nations', [Controllers\TrinoDemoController::class, 'nations']);

