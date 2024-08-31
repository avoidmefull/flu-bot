<?php

namespace App\Telegram;

use DefStudio\Telegraph\Facades\Telegraph;
use DefStudio\Telegraph\Handlers\WebhookHandler;
use DefStudio\Telegraph\Keyboard\{Button, Keyboard};

class Handler extends WebhookHandler
{
    public function start()
    {
        $this->chat->message('Россия ZoVет, играй в нашу игру и поднимай экономику РФ, стань настоящим патриотом')
            ->photo('https://s0.rbk.ru/v6_top_pics/media/img/1/79/347091966166791.jpeg')
            ->keyboard(Keyboard::make()->buttons([
                Button::make('Начать игру')->webApp('https://avoidmefull.ru')
            ]))
            ->send();
    }
}
