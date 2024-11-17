<?php

use App\Http\Controllers\Api\v1\{AuthController, DailyRewardController, FarmingController, FriendController, GameController, TaskController, UserController, WalletController};
use Illuminate\Support\Facades\Route;

Route::post('/auth', [AuthController::class, 'login'])->name('login');

Route::get('/wallet/manifest', [WalletController::class, 'manifest'])->name('wallet.manifest');

Route::group(['middleware' => 'auth:sanctum'], function () {

    Route::group(['prefix' => 'daily-reward', 'as' => 'daily-reward.'], function () {
        Route::get('/', [DailyRewardController::class, 'index'])->name('index');
    });

    Route::group(['prefix' => 'farming', 'as' => 'farming.'], function () {
        Route::post('/start', [FarmingController::class, 'start'])->name('start');
        Route::post('/claim', [FarmingController::class, 'claim'])->name('claim');
    });

    Route::group(['prefix' => 'friends', 'as' => 'friends.'], function () {
        Route::get('/', [FriendController::class, 'index'])->name('index');
        Route::get('/balance', [FriendController::class, 'balance'])->name('balance');
        Route::post('/claim', [FriendController::class, 'claim'])->name('claim');
    });

    Route::group(['prefix' => 'game', 'as' => 'game.'], function () {
        Route::post('/start', [GameController::class, 'start'])->name('start');
        Route::post('/claim', [GameController::class, 'claim'])->name('claim');
    });

    Route::group(['prefix' => 'tasks', 'as' => 'tasks.'], function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::post('/{id}/start', [TaskController::class, 'start'])->whereUuid('id')->name('start');
        Route::post('/{id}/claim', [TaskController::class, 'claim'])->whereUuid('id')->name('claim');
    });

    Route::group(['prefix' => 'user', 'as' => 'user.'], function () {
        Route::get('/me', [UserController::class, 'index'])->name('index');
        Route::get('/balance', [UserController::class, 'balance'])->name('balance');
    });

});
