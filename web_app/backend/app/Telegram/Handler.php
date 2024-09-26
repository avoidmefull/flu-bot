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
            'Hey @' . $this->message->from()->username() . ', welcome to Flu! 🎉' . PHP_EOL . PHP_EOL .
            '🚀 **Join the revolution of decentralized gaming** on Flu, where blockchain meets fun and rewards! Play, earn, and enjoy captivating P2E (Play-to-Earn) games while collecting rewards that really matter. 🌟' . PHP_EOL . PHP_EOL .
            'Here\'s what you can do with Flu right now: ' . PHP_EOL .
            '🕹 **Play and Earn:** Dive into our exciting nostalgic games and start earning points instantly!' . PHP_EOL .
            '🧑 **Invite Friends:** Bring more friends to level up faster and unlock exclusive rewards.' . PHP_EOL .
            '🎯 **Complete Quests:** Take on challenges, finish tasks, and farm even more points for awesome rewards!' . PHP_EOL . PHP_EOL .
            'Start earning points today and be among the first to discover cool new features coming soon! 👀' . PHP_EOL . PHP_EOL .
            'Stay Flu-tastic! 👾'
        )
            ->photo(
                Storage::disk(config('telegraph.storage.stores.file.disk'))
                    ->path(config('telegraph.storage.stores.file.root') . '/start.png')
            )
            ->keyboard(Keyboard::make()->buttons([
                Button::make('Launch Flu')->webApp(config('app.url')),
                Button::make('Join community')->url('https://t.me/flucrypto')
            ]))
            ->send();
    }
}
