<?php

use Illuminate\Support\Facades\Route;

// Route::any('{all}', function () {
//     return view('telegram-app');
// })->where('all', '^(?!api|admin).*$');

Route::fallback( function () {
    return view('telegram-app');
});
