<?php

namespace App\Telegram;

use DefStudio\Telegraph\Handlers\WebhookHandler;
use DefStudio\Telegraph\Keyboard\{Button, Keyboard};
use Illuminate\Support\Facades\Storage;

class Handler extends WebhookHandler
{
    public function start()
    {
        $this->chat->message(
            'Hey @' . $this->message->from()->username() . ', it\'s Flu! 🌟 ' . PHP_EOL . PHP_EOL .
            'Now we\'re rolling out our Telegram mini app! Start farming points now, and who knows what cool stuff you\'ll snag with them soon! 🚀'
        )
            ->photo(Storage::path('public/telegram-bot/logo_2048.png'))
            ->keyboard(Keyboard::make()->buttons([
                Button::make('Launch Flu')->webApp(env('APP_URL'))
            ]))
            ->send();
    }
}
