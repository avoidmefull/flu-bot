<?php

namespace App\Services;

use App\Models\User;

class BalanceService
{
    public static function addBalance(User $user, float $amount, bool $referrable = true): void
    {
        $balance = $user->balance()->first();
        $balance->amount += $amount;
        $balance->save();

        /**
         * Add balance for friends
         */


    }
}
