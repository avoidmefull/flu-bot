<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use App\Models\Game;
use App\Models\Task;
use App\Models\User;
use App\Models\UserTask;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Group;
use Filament\Infolists\Components\Split;
use Filament\Infolists\Infolist;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\Section;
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
        return $infolist->schema([
            Section::make('User Information')
                ->schema([
                    Split::make([
                        Grid::make(2)
                            ->schema([
                                Group::make([
                                    TextEntry::make('telegram_id')
                                        ->label('Telegram ID'),
                                    TextEntry::make('username')
                                        ->label('Username')
                                        ->url(fn($record) => "https://t.me/{$record->username}", true),
                                    TextEntry::make('referral_token')
                                        ->label('Referral Token'),
                                ]),
                                Group::make([
                                    TextEntry::make('created_at')
                                        ->label('Creation Date')
                                        ->dateTime(),
                                    TextEntry::make('updated_at')
                                        ->label('Update Date')
                                        ->dateTime()
                                ]),
                            ]),
                        ImageEntry::make('avatar')
                            ->hiddenLabel()
                            ->defaultImageUrl(function (User $record): string {
                                $storage = Storage::disk('avatars');
                                return
                                    $storage->exists($record->avatar_uuid)
                                    ? $storage->url($record->avatar_uuid)
                                    : $storage->url('default');
                            })
                            ->circular()
                            ->grow(false),
                    ])
                ]),

            Section::make('Login Information')
                ->schema([
                    Grid::make(3)
                        ->schema([
                            TextEntry::make('activity.days')
                                ->label('Days')
                                ->numeric(),
                            TextEntry::make('activity.days_in_row')
                                ->label('Days In Row')
                                ->numeric(),
                            TextEntry::make('activity.last_joined_at')
                                ->label('Last Login Date')
                                ->dateTime(),
                        ])
                ]),

            Section::make('Balance Information')
                ->schema([
                    Grid::make(3)
                        ->schema([
                            TextEntry::make('balance.amount')
                                ->label('Points')
                                ->numeric(decimalPlaces: 0),
                            TextEntry::make('balance.game_tickets')
                                ->label('Game Tickets')
                                ->numeric(),
                        ])
                ]),

            Section::make('Farming Information')
                ->schema([
                    Grid::make(3)
                        ->schema([
                            Group::make([
                                TextEntry::make('farming.count')
                                    ->label('Count')
                                    ->numeric(),
                                TextEntry::make('farming.total_earnings')
                                    ->label('Total Points')
                                    ->numeric(decimalPlaces: 0),
                            ]),
                            TextEntry::make('farming_status')
                                ->label('Status')
                                ->getStateUsing(function ($record) {
                                    $status = 'Not started';
                                    if ($record->farming->start_time && $record->farming->end_time) {
                                        $status =
                                            now()->lessThan(Carbon::parse($record->farming->end_time))
                                            ? 'Started'
                                            : 'Ready for claim';
                                    }
                                    return $status;
                                })
                                ->badge()
                                ->color(fn (string $state) => match($state) {
                                    'Not started' => 'danger',
                                    'Started' => 'warning',
                                    'Ready for claim' => 'success',
                                    default => 'info'
                                }),
                            Group::make([
                                TextEntry::make('farming.start_time')
                                    ->label('Start Date')
                                    ->dateTime()
                                    ->visible(fn($record) => $record->farming->start_time && $record->farming->end_time),
                                TextEntry::make('farming.end_time')
                                    ->label('End Date')
                                    ->dateTime()
                                    ->visible(fn($record) => $record->farming->start_time && $record->farming->end_time),
                            ]),
                        ])
                ]),

            /* Section::make('Friends Information')
                ->schema([
                    Grid::make(3)
                        ->schema([
                            TextEntry::make('friends_count')
                                ->label('Count')
                                ->getStateUsing(fn($record) => $record->friends()->count()),
                            TextEntry::make('friends_total_points')
                                ->label('Total Points')
                                ->getStateUsing(fn($record) => $record->friends()->sum('total_earnings')),
                        ])
                ]),

            Section::make('Games Information')
                ->schema([
                    Grid::make(3)
                        ->schema([
                            TextEntry::make('games_count')
                                ->label('Count')
                                ->getStateUsing(fn($record) => $record->games()->where('status', Game::STATUS_FINISHED)->count()),
                            TextEntry::make('games_total_score')
                                ->label('Total Score')
                                ->getStateUsing(fn($record) => $record->games()->sum('score')),
                            TextEntry::make('games_max_score')
                                ->label('Max Score')
                                ->getStateUsing(fn($record) => $record->games()->max('score') ?? 0),
                        ])
                ]),

            Section::make('Tasks Information')
                ->schema([
                    TextEntry::make('tasks_finished_count')
                        ->label('Finished Count')
                        ->getStateUsing(
                            fn($record)
                            =>
                            UserTask::where('user_id', $record->id)
                                ->whereIn('status', [Task::STATUS_READY_FOR_CLAIM, Task::STATUS_FINISHED])
                                ->count()
                        ),
                ]), */
        ]);
    }
}
