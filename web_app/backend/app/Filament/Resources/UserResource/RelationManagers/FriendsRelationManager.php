<?php

namespace App\Filament\Resources\UserResource\RelationManagers;

use App\Filament\Resources\UserResource;
use App\Models\Friend;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Support\Carbon;

class FriendsRelationManager extends RelationManager
{
    protected static string $relationship = 'friends';

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(
                fn(Builder $query) => $query
                    ->leftJoin('users', function (JoinClause $join) {
                        $join->on('users.id', '=', 'friends.user_id');
                    })
                    ->leftJoin('logins', function (JoinClause $join) {
                        $join->on('logins.user_id', '=', 'friends.user_id');
                    })
                    ->select([
                        'friends.user_id',
                        'friends.total_earnings',
                        'users.telegram_id',
                        'users.username',
                        'users.avatar_uuid as avatar',
                        'users.created_at',
                        'logins.last_logged_at',
                    ])
            )
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('Avatar')
                    ->circular()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('telegram_id')
                    ->label('Telegram ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('username')
                    ->label('Username')
                    ->searchable()
                    ->url(fn(Friend $record) => "https://t.me/{$record->username}", true),
                Tables\Columns\TextColumn::make('total_earnings')
                    ->label('Earnings')
                    ->numeric()
                    ->sortable()
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total')
                            ->numeric(),
                    ]),
                Tables\Columns\TextColumn::make('last_logged_at')
                    ->label('Login Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Creation Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->paginated([10, 25, 50, 100])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->maxDate(fn(Forms\Get $get) => $get('created_until') ?: now())
                            ->live(),
                        Forms\Components\DatePicker::make('created_until')
                            ->minDate(fn(Forms\Get $get) => $get('created_from') ?: null)
                            ->maxDate(now())
                            ->live(),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereDate('users.created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereDate('users.created_at', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {

                        $indicators = [];

                        if ($data['created_from'] ?? null) {
                            $indicators['created_from'] = 'Created from ' . Carbon::parse($data['created_from'])->toFormattedDateString();
                        }
                        if ($data['created_until'] ?? null) {
                            $indicators['created_until'] = 'Created until ' . Carbon::parse($data['created_until'])->toFormattedDateString();
                        }

                        return $indicators;
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->url(fn(Friend $record) => UserResource::getUrl('view', ['record' => $record->user_id])),
                Tables\Actions\EditAction::make()
                    ->url(fn(Friend $record) => UserResource::getUrl('edit', ['record' => $record->user_id])),
            ])
            ->groups([
                Tables\Grouping\Group::make('last_logged_at')
                    ->label('Login Date')
                    ->date()
                    ->getTitleFromRecordUsing(function (Friend $record): ?string {
                        return
                            $record->last_logged_at
                            ? Carbon::createFromTimestamp($record->last_logged_at, config('app.timezone'))->format('M d, Y')
                            : null;
                    })
                    ->collapsible(),
                Tables\Grouping\Group::make('created_at')
                    ->label('Creation Date')
                    ->date()
                    ->getTitleFromRecordUsing(function (Friend $record): ?string {
                        return
                            $record->created_at
                            ? Carbon::createFromTimestamp($record->created_at, config('app.timezone'))->format('M d, Y')
                            : null;
                    })
                    ->collapsible(),
            ]);
    }

    public function getTableRecordKey(Model $record): string
    {
        return $record->getAttribute('user_id');
    }
}
