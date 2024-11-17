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

    protected static ?string $title = 'Referrals';

    public function table(Table $table): Table
    {
        return $table
            ->modelLabel('referral')
            ->columns([
                Tables\Columns\ImageColumn::make('user.avatar')
                    ->label('Avatar')
                    ->circular()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('user.telegram_id')
                    ->label('Telegram ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('user.username')
                    ->label('Username')
                    ->searchable()
                    ->url(
                        fn(Friend $record) => $record->username !== 'Unknown' ? "https://t.me/{$record->username}" : null,
                        true
                    ),
                Tables\Columns\TextColumn::make('total_earnings')
                    ->label('Earnings')
                    ->numeric()
                    ->sortable()
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total')
                            ->numeric(),
                    ]),
                Tables\Columns\TextColumn::make('earnings')
                    ->label('Earnings for claim')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total')
                            ->numeric(),
                    ]),
                Tables\Columns\TextColumn::make('user.login.last_logged_at')
                    ->label('Login Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('user.created_at')
                    ->label('Creation Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
            ])
            ->paginated([10, 25, 50, 100])
            ->defaultSort('user.created_at', 'desc')
            ->filters([
                Tables\Filters\Filter::make('user.created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->maxDate(fn(Forms\Get $get) => $get('created_until') ?: now())
                            ->live(),
                        Forms\Components\DatePicker::make('created_until')
                            ->minDate(fn(Forms\Get $get) => $get('created_from') ?: null)
                            ->maxDate(now())
                            ->live(),
                    ])
                    ->modifyBaseQueryUsing(function (Builder $query, Table $table) {
                        return
                            $table->isFiltered()
                            ? $query
                                ->leftJoin('users', function (JoinClause $join) {
                                    $join->on('users.id', '=', 'friends.user_id');
                                })
                                ->select('friends.*')
                            : $query;
                    })
                    ->modifyQueryUsing(function (Builder $query, array $data): Builder {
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
                Tables\Grouping\Group::make('user.login.last_logged_at')
                    ->label('Login Date')
                    ->date()
                    ->getTitleFromRecordUsing(function (Friend $record): ?string {
                        return
                            $record->user?->login?->last_logged_at
                            ? Carbon::createFromTimestamp($record->user->login->last_logged_at, config('app.timezone'))->format('M d, Y')
                            : null;
                    })
                    ->collapsible(),
                Tables\Grouping\Group::make('user.created_at')
                    ->label('Creation Date')
                    ->date()
                    ->getTitleFromRecordUsing(function (Friend $record): ?string {
                        return
                            $record->user?->created_at
                            ? Carbon::createFromTimestamp($record->user->created_at, config('app.timezone'))->format('M d, Y')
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
