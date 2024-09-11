<?php

use Illuminate\Support\Facades\Route;

Route::any('{all}', function () {
    return view('welcome');
})->where('all', '^(?!api).*$');

/* Route::fallback( function () {
    return view('welcome');
}); */
