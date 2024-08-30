<?php

namespace App\Telegram;

use DefStudio\Telegraph\Facades\Telegraph;
use DefStudio\Telegraph\Handlers\WebhookHandler;
use DefStudio\Telegraph\Keyboard\{Button, Keyboard};
use Illuminate\Support\Facades\Storage;
use DefStudio\Telegraph\DTO\User;

class Handler extends WebhookHandler
{
    public function start()
    {

        $user_id = $this->message->from()->id();

        Telegraph::message('Россия ZoVет, играй в нашу игру и поднимай экономику РФ, стань настоящим патриотом')
            ->photo('https://s0.rbk.ru/v6_top_pics/media/img/1/79/347091966166791.jpeg')
            ->keyboard(Keyboard::make()->buttons([
                Button::make('Начать игру')->webApp('https://5044-80-234-72-47.ngrok-free.app')
            ]))
            ->send();

        $userProfilePhotos = Telegraph::userProfilePhotos($user_id)->send();

        if ($userProfilePhotos->telegraphOk()) {

            $photos = $userProfilePhotos->collect('result')->get('photos')[0];

            $photo = array_pop($photos);

            $photo_id = $photo['file_id'];

            $path = Storage::disk('local')->path('telegram/photos');

            dd(Telegraph::store($photo_id, $path, $user_id . '.jpg'));
        }
    }
}
