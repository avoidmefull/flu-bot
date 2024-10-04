<?php

namespace App\Filament\Pages\Concerns;

use Filament\Notifications\Notification;

trait HasCustomNotifications
{
    protected function successNotification(string $title, ?string $body = null): Notification
    {
        return Notification::make()
            ->success()
            ->title($title)
            ->body($body);
    }

    protected function failureNotification(string $title, ?string $body = null): Notification
    {
        return Notification::make()
            ->danger()
            ->title($title)
            ->body($body);
    }
}
