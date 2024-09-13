<?php

use Illuminate\Support\Facades\Route;

Route::any('{all}', function () {
    return view('telegram-app');
})->where('all', '^(?!api).*$');

/* Route::fallback( function () {
    return view('welcome');
}); */
