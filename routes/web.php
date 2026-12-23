<?php

use Illuminate\Support\Facades\Route;



Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');
    $paths = [
        '/',
        '/keys',
    ];

    $urls = collect($paths)->map(fn ($path) => ['loc' => $baseUrl . $path]);

    $xml = view('sitemap', ['urls' => $urls])->render();

    return response(ltrim($xml), 200)
        ->header('Content-Type', 'application/xml; charset=UTF-8');
});

Route::view('/', 'welcome');
Route::view('/keys', 'welcome');
Route::redirect('/keys.html', '/keys', 301);
Route::fallback(fn () => response()->view('welcome', [], 404));
