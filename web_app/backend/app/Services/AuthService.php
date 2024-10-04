<?php

namespace App\Services;

use App\Models\User;
use DefStudio\Telegraph\Facades\Telegraph;
use DefStudio\Telegraph\Models\TelegraphBot;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection as BaseCollection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthService
{
    protected static ?TelegraphBot $telegraphBot;

    public function loginResponse(string $initData): JsonResponse
    {
        $telegramData = $this->getTelegramData($initData);

        if ($telegramData) {

            $user = $this->getUserFromTelegramData($telegramData);

            $this->storeUserAvatar($user);

            $user->tokens()->delete();

            $token = $user->createToken('access-token')->plainTextToken;

            return response()->json([
                'status' => true,
                'user' => $user,
                'token' => $token
            ], 200);
        }

        return response()->json([
            'status' => false,
            'message' => 'Telegram unauthorized'
        ], 401);
    }

    public static function getTelegraphBot(): ?TelegraphBot
    {
        return self::$telegraphBot ?? (self::$telegraphBot = TelegraphBot::first());
    }

    public function getTelegramData(string $initData): ?BaseCollection
    {
        $bot = $this->getTelegraphBot();

        if (!$bot) {
            return null;
        }

        $token = $bot->token;

        parse_str($initData, $data);

        $hash = $data['hash'];

        unset($data['hash']);

        ksort($data);

        $dataCheckString = urldecode(http_build_query($data, '', "\n"));

        $secretKey = hash_hmac('sha256', $token, 'WebAppData', true);

        if (hash_hmac('sha256', $dataCheckString, $secretKey) === $hash) {
            return new BaseCollection($data);
        }

        return null;
    }

    public function getUserFromTelegramData(BaseCollection $data): User
    {
        $telegramUser = json_decode($data->get('user'), false);

        $user = User::firstOrCreate(
            ['telegram_id' => $telegramUser->id],
            ['username' => $telegramUser->username ?? 'Unknown', 'referral_token' => Str::random(10), 'avatar_uuid' => Str::uuid()]
        );

        if ($user->wasRecentlyCreated) {

            $user->balance()->create();
            $user->farming()->create();
            $user->login()->create();

            /**
             * Referral connection
             */

            if ($start_param = $data->get('start_param')) {

                if (preg_match('/^ref_(\w{10})$/ui', $start_param, $matches)) {

                    $inviter = User::where('referral_token', $matches[1])->first();

                    if ($inviter) {

                        $user->inviter()->create([
                            'inviter_id' => $inviter->id
                        ]);

                        $inviter->balance()->increment('game_tickets', 1);
                    }
                }
            }

        } else {
            if (isset($telegramUser->username)) {
                $user->update(['username' => $telegramUser->username ?? 'Unknown']);
            }
        }

        return $user;
    }

    public function storeUserAvatar(User $user): bool
    {
        $bot = $this->getTelegraphBot();

        if (!$bot) {
            return false;
        }

        $telegraphFacade = Telegraph::bot($bot);

        $userProfilePhotos = $telegraphFacade->userProfilePhotos($user->telegram_id)->send();

        if ($userProfilePhotos->telegraphOk()) {

            $photos = $userProfilePhotos->collect('result')->get('photos');

            if ($photos) {

                $photos = array_shift($photos);

                $photo = array_pop($photos);

                if (isset($photo['file_id'])) {

                    Telegraph::store($photo['file_id'], Storage::disk('avatars')->path(''), $user->avatar_uuid);

                    return true;
                }
            }
        }

        return false;
    }
}
