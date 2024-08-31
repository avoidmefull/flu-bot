<?php

namespace App\Services;

use App\Models\User;

class BalanceService
{
    public function addBalance(User $user, float $amount, bool $referrable = true): void
    {

        $balance = $user->balance()->first();
        $balance->update([
            'amount' => $balance->amount + round($amount, 3)
        ]);

        /**
         * Add earnings for friends
         */



    }
}
