<?php

namespace App\Services;

use App\Models\User;
use DefStudio\Telegraph\Models\TelegraphBot;
use Illuminate\Support\Str;

class AuthService
{
    public static function getTelegramData(string $initData): ?array
    {
        $bot = TelegraphBot::first();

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
            return $data;
        }

        return null;
    }

    public static function getUserFromTelegramData(array $data): User
    {
        $telegramUser = json_decode($data['user'], false);

        $user = User::firstOrCreate(
            ['telegram_id' => $telegramUser->id],
            ['username' => $telegramUser->username, 'referral_token' => Str::random(10), 'avatar_uuid' => Str::uuid()]
        );

        if ($user->wasRecentlyCreated) {

            $user->balance()->create();
            $user->farming()->create();
            $user->game()->create();

            /**
             * Referral connection
             */

            if (isset($data['start_param'])) {

                if (preg_match('/^ref_(\w{10})$/ui', $data['start_param'], $matches)) {

                    $inviter = User::where(['referral_token' => $matches[1]])->first();

                    if ($inviter) {
                        $user->inviter()->create(['inviter_id' => $inviter->id]);
                    }
                }
            }

        } else {
            $user->update(['username' => $telegramUser->username]);
        }

        return $user;
    }
}
