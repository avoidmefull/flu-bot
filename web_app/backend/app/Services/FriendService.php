<?php

namespace App\Services;

use App\Models\Friend;
use App\Models\User;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\CursorPaginator;
use Illuminate\Support\Facades\DB;

class FriendService
{
    public function indexResponse(User $user, int $pageSize, ?string $cursor = null): JsonResponse
    {
        $userFriendsPagination = $this->getUserFriendsPagination($user, $pageSize, $cursor);

        $userFriendsPagination->each(fn(Friend $friend) => $friend->mergeCasts([
            'balance' => 'float'
        ]));

        $bodyResponse = [
            'status' => true,
            'referral_token' => $user->referral_token,
            'total_friends' => $user->friends()->count(),
            'friends' => $userFriendsPagination->items()
        ];

        if ($nextCursor = $userFriendsPagination->nextCursor()) {
            $bodyResponse['next_page'] = $nextCursor->encode();
        }

        if ($previousCursor = $userFriendsPagination->previousCursor()) {
            $bodyResponse['prev_page'] = $previousCursor->encode();
        }

        return response()->json($bodyResponse, 200);
    }

    public function balanceResponse(User $user): JsonResponse
    {
        $claimEarnings = (float) $user->friends()->sum('earnings');

        return response()->json([
            'status' => true,
            'claim_earnings' => $claimEarnings,
            'friend_percent' => Friend::FRIEND_MULTIPLIER * 100,
            'friend_of_friend_percent' => Friend::FRIEND_OF_FRIEND_MULTIPLIER * 100
        ], 200);
    }

    public function claimResponse(User $user): JsonResponse
    {
        $claimEarnings = $user->friends()->sum('earnings');

        if ($claimEarnings > 0) {

            $user->friends()->update([
                'earnings' => 0
            ]);

            (new BalanceService)->addEarnings($user, $claimEarnings, referrable: false);

            return response()->json(['status' => true], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Zero earnings can not be claimed'
        ], 200);
    }

    public function getUserFriendsPagination(User $user, int $pageSize, ?string $cursor = null): CursorPaginator
    {

        $friends = $user->friends();

        return $friends
            ->leftJoin('friends as fof', function (JoinClause $join) {
                $join->on('fof.inviter_id', '=', 'friends.user_id');
            })
            ->leftJoin('users', function (JoinClause $join) {
                $join->on('users.id', '=', 'friends.user_id');
            })
            ->leftJoin('balances', function (JoinClause $join) {
                $join->on('balances.user_id', '=', 'friends.user_id');
            })
            ->groupBy('friends.user_id')
            ->orderBy('users.username')
            ->select([
                'users.username',
                DB::raw('count(`fof`.`user_id`) as `total_friends`'),
                DB::raw('any_value(`balances`.`amount`) as `balance`'),
                'users.avatar_uuid as avatar'
            ])
            ->cursorPaginate($pageSize, cursorName: 'page', cursor: $cursor);
    }

}
