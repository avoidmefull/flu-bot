<?php

namespace App\Services;

use App\Models\User;
use DefStudio\Telegraph\Facades\Telegraph as TelegraphFacade;
use DefStudio\Telegraph\Models\TelegraphBot;
use Illuminate\Support\Facades\Storage;

class StoreService
{
    public static function storeUserAvatar(User $user): bool
    {

        $bot = TelegraphBot::first();

        if (!$bot) {
            return false;
        }

        $telegraphFacade = TelegraphFacade::bot($bot);

        $userProfilePhotos = $telegraphFacade->userProfilePhotos($user->telegram_id)->send();

        if ($userProfilePhotos->telegraphOk()) {

            $photos = $userProfilePhotos->collect('result')->get('photos');

            if ($photos) {

                $photos = array_shift($photos);

                $photo = array_pop($photos);

                if (isset($photo['file_id'])) {

                    TelegraphFacade::store($photo['file_id'], Storage::disk('avatars')->path(''), $user->avatar_uuid);

                    return true;
                }
            }
        }

        return false;
    }
}
