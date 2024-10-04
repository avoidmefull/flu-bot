<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Enums\FarmingStatus;
use App\Filament\Resources\UserResource;
use App\Models\User;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    public function getTitle(): string|Htmlable
    {
        return $this->record->username;
    }

    protected function getActions(): array
    {
        return [];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->columns(3)
            ->schema([

                Infolists\Components\Section::make('User Information')
                    ->schema($this->getUserSectionComponents())
                    ->columnSpan([
                        'md' => 3,
                        'lg' => 2
                    ]),

                Infolists\Components\Section::make('Login Information')
                    ->schema($this->getLoginSectionComponents())
                    ->columnSpan([
                        'md' => 2,
                        'lg' => 1
                    ]),

                Infolists\Components\Section::make('Balance Information')
                    ->schema($this->getBalanceSectionComponents())
                    ->columnSpan([
                        'md' => 1
                    ]),

                Infolists\Components\Section::make('Farming Information')
                    ->schema($this->getFarmingSectionComponents())
                    ->columnSpan([
                        'md' => 3,
                        'lg' => 2
                    ]),
            ]);
    }

    protected function getUserSectionComponents(): array
    {
        return [
            Infolists\Components\Split::make([
                Infolists\Components\Grid::make([
                    'sm' => 2
                ])
                    ->schema([
                        Infolists\Components\Group::make([
                            Infolists\Components\TextEntry::make('telegram_id')
                                ->label('Telegram ID'),
                            Infolists\Components\TextEntry::make('username')
                                ->label('Username')
                                ->url(fn(User $record) => "https://t.me/{$record->username}", true),
                            Infolists\Components\TextEntry::make('referral_token')
                                ->label('Referral Token'),
                        ]),
                        Infolists\Components\Group::make([
                            Infolists\Components\TextEntry::make('created_at')
                                ->label('Creation Date')
                                ->dateTime(),
                            Infolists\Components\TextEntry::make('updated_at')
                                ->label('Update Date')
                                ->dateTime()
                        ]),
                    ]),
                Infolists\Components\ImageEntry::make('avatar')
                    ->hiddenLabel()
                    ->defaultImageUrl(function (User $record): string {
                        $storage = Storage::disk('avatars');
                        return
                            $storage->exists($record->avatar_uuid)
                            ? $storage->url($record->avatar_uuid)
                            : $storage->url('default');
                    })
                    ->circular()
                    // ->extraAttributes([
                    //     'style' => 'background-color: rgba(24, 24, 27, 1); border-radius: 9999px;',
                    // ])
                    ->grow(false),
            ])
        ];
    }

    protected function getLoginSectionComponents(): array
    {
        return [
            Infolists\Components\Grid::make([
                'sm' => 2,
                'lg' => 1
            ])
                ->schema([
                    Infolists\Components\TextEntry::make('login.last_logged_at')
                        ->label('Login Date')
                        ->dateTime(),
                    Infolists\Components\Group::make([
                        Infolists\Components\TextEntry::make('login.days')
                            ->label('Days')
                            ->numeric(),
                        Infolists\Components\TextEntry::make('login.days_in_row')
                            ->label('Days Streak')
                            ->numeric(),
                    ])
                ]),
        ];
    }

    protected function getBalanceSectionComponents(): array
    {
        return [
            Infolists\Components\Grid::make([
                'sm' => 2,
                'md' => 1
            ])
                ->schema([
                    Infolists\Components\TextEntry::make('balance.amount')
                        ->label('Points')
                        ->numeric(),
                    Infolists\Components\TextEntry::make('balance.game_tickets')
                        ->label('Tickets')
                        ->numeric(),
                ]),
        ];
    }

    protected function getFarmingSectionComponents(): array
    {
        return [
            Infolists\Components\Grid::make([
                'sm' => 3
            ])
                ->schema([
                    Infolists\Components\Group::make([
                        Infolists\Components\TextEntry::make('farming.count')
                            ->label('Count')
                            ->numeric(),
                        Infolists\Components\TextEntry::make('farming.total_earnings')
                            ->label('Total Points')
                            ->numeric(),
                    ]),
                    Infolists\Components\TextEntry::make('farming.status')
                        ->label('Status')
                        ->getStateUsing(function (User $record) {
                            return
                                $record->farming && $record->farming->start_time && $record->farming->end_time
                                ? (now()->lessThan(Carbon::parse($record->farming->end_time)) ? FarmingStatus::STARTED : FarmingStatus::READY_FOR_CLAIM)
                                : FarmingStatus::NOT_STARTED;
                        })
                        ->badge(),
                    Infolists\Components\Group::make([
                        Infolists\Components\TextEntry::make('farming.start_time')
                            ->label('Start Date')
                            ->dateTime()
                            ->visible(fn(User $record) => $record->farming && $record->farming->start_time && $record->farming->end_time),
                        Infolists\Components\TextEntry::make('farming.end_time')
                            ->label('End Date')
                            ->dateTime()
                            ->visible(fn(User $record) => $record->farming && $record->farming->start_time && $record->farming->end_time),
                    ]),
                ])
        ];
    }
}
