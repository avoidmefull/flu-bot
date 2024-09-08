<?php

use App\Http\Controllers\Api\v1\{AuthController, DailyController, FarmingController, FriendController, GameController, TaskController, UserController};
use Illuminate\Support\Facades\Route;

Route::post('/auth', [AuthController::class, 'login'])->name('login');

Route::group(['middleware' => 'auth:sanctum'], function () {

    Route::group(['prefix' => 'daily-reward', 'name' => 'daily-reward.'], function () {
        Route::get('/', [DailyController::class, 'index'])->name('index');
        Route::post('/', [DailyController::class, 'claim'])->name('claim');
    });

    Route::group(['prefix' => 'farming', 'name' => 'farming.'], function () {
        Route::post('/start', [FarmingController::class, 'start'])->name('start');
        Route::post('/claim', [FarmingController::class, 'claim'])->name('claim');
    });

    Route::group(['prefix' => 'friends', 'name' => 'friends.'], function () {
        Route::get('/', [FriendController::class, 'index'])->name('index');
        Route::get('/balance', [FriendController::class, 'balance'])->name('balance');
        Route::post('/claim', [FriendController::class, 'claim'])->name('claim');
    });

    Route::group(['prefix' => 'game', 'name' => 'game.'], function () {
        Route::post('/start', [GameController::class, 'start'])->name('start');
        Route::post('/claim', [GameController::class, 'claim'])->name('claim');
    });

    Route::group(['prefix' => 'tasks', 'name' => 'tasks.'], function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::post('/{id}/start', [TaskController::class, 'start'])->whereUuid('id')->name('start');
        Route::post('/{id}/claim', [TaskController::class, 'claim'])->whereUuid('id')->name('claim');
    });

    Route::group(['prefix' => 'user', 'name' => 'user.'], function () {
        Route::get('/me', [UserController::class, 'index'])->name('index');
        Route::get('/balance', [UserController::class, 'balance'])->name('balance');
    });

});
