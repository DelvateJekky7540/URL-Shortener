<?php

use App\Http\Controllers\UrlManage;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/short-url', [UrlManage::class, 'createShortUrl'])->name('url.short');

Route::get('/{code}', [UrlManage::class, 'redirectToOriginalUrl'])->name('url.redirect');

Route::get('/stats{code}', [UrlManage::class, 'stats'])->name('url.stats');