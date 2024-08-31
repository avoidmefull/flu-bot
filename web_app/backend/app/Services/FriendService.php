<?php

namespace App\Services;

use App\Models\Friend;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\Cursor;
use Illuminate\Pagination\CursorPaginator;

class FriendService
{
    public function indexResponse(User $user, int $pageSize, ?string $cursor = null): JsonResponse
    {
        $userFriendsPagination = $this->getUserFriendsPagination($user, $pageSize, $cursor);

        $bodyResponse = [
            'status' => true,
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
        $friends = $user->friends()->selectRaw('SUM(earnings) as claim_earnings')->first();

        return response()->json([
            'status' => true,
            'claim_earnings' => round($friends->claim_earnings, 3),
            'referral_token' => $user->referral_token,
            'friends_percent' => Friend::FRIENDS_MULTIPLIER * 100,
            'friends_of_friends_percent' => Friend::FRIENDS_OF_FRIENDS_MULTIPLIER * 100
        ], 200);
    }

    public function claimResponse(User $user): JsonResponse
    {
        return response()->json(['status' => true], 200);
    }

    public function getUserFriendsPagination(User $user, int $pageSize, ?string $cursor = null): CursorPaginator
    {

        $friends = $user->friends();

        return $friends
            ->leftJoin('friends as fof', function (JoinClause $join) {
                $join->on('friends.user_id', '=', 'fof.inviter_id');
            })
            ->leftJoin('users', function (JoinClause $join) {
                $join->on('friends.user_id', '=', 'users.id');
            })
            ->leftJoin('balances', function (JoinClause $join) {
                $join->on('friends.user_id', '=', 'balances.user_id');
            })
            ->groupBy('friends.user_id')
            ->orderBy('users.username')
            ->selectRaw('ANY_VALUE(users.username) AS username, COUNT(fof.user_id) AS total_friends, ANY_VALUE(balances.amount) as balance, ANY_VALUE(users.avatar_uuid) as avatar')
            ->cursorPaginate($pageSize, cursorName: 'page', cursor: $cursor);
    }

}
