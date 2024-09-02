<?php

namespace App\Services;

use App\Models\Balance;
use App\Models\Friend;
use App\Models\User;

class BalanceService
{
    public function addEarnings(User $user, float $earnings, bool $referrable = true): void
    {
        $earnings = round($earnings, 3);

        $user->balance()->increment('amount', $earnings);

        /**
         * Add earnings for friends
         */

        if ($referrable) {

            $inviter = $user->inviter()->first();

            if ($inviter) {

                $inviterEarnings = round($earnings * Friend::FRIEND_MULTIPLIER, 3);

                $user->inviter()->update([
                    'earnings' => $inviter->earnings + $inviterEarnings,
                    'total_earnings' => $inviter->total_earnings + $inviterEarnings
                ]);

                $inviterOfInviter = Friend::where('user_id', $inviter->inviter_id)->first();

                if ($inviterOfInviter) {

                    $inviterOfInviterEarnings = round($earnings * Friend::FRIEND_OF_FRIEND_MULTIPLIER, 3);

                    Friend::where('user_id', $inviterOfInviter->user_id)->update([
                        'earnings' => $inviterOfInviter->earnings + $inviterOfInviterEarnings,
                        'total_earnings' => $inviterOfInviter->total_earnings + $inviterOfInviterEarnings
                    ]);
                }
            }
        }
    }

    public function addGameTickets(User $user, int $tickets): void
    {
        $user->balance()->increment('game_tickets', $tickets);
    }
}
