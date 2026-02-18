<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route catch-all pour Vue.js SPA (exclut les routes API)
Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '^(?!api).*$');
