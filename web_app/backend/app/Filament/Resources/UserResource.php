<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Pages\SubNavigationPosition;
use Filament\Resources\Pages\Page;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $recordTitleAttribute = 'username';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Users Management';

    protected static SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Top;

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('avatar')
                    ->label('Avatar')
                    ->defaultImageUrl(function (User $record): string {
                        $storage = Storage::disk('avatars');
                        return
                            $storage->exists($record->avatar_uuid)
                            ? $storage->url($record->avatar_uuid)
                            : $storage->url('default');
                    })
                    ->circular()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('telegram_id')
                    ->label('Telegram ID')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('username')
                    ->label('Username')
                    ->searchable()
                    ->url(fn(User $record) => "https://t.me/{$record->username}", true),
                Tables\Columns\TextColumn::make('balance.amount')
                    ->label('Points')
                    ->numeric()
                    ->sortable()
                    ->summarize([
                        Tables\Columns\Summarizers\Sum::make()
                            ->label('Total')
                            ->numeric(),
                    ]),
                Tables\Columns\TextColumn::make('balance.game_tickets')
                    ->label('Tickets')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('friends_count')
                    ->label('Referrals')
                    ->counts('friends')
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('login.last_logged_at')
                    ->label('Login Date')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('login.days')
                    ->label('Days')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('login.days_in_row')
                    ->label('Days streak')
                    ->numeric()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'] ?? null,
                                fn(Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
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
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ])
            ->groups([
                Tables\Grouping\Group::make('login.last_logged_at')
                    ->label('Login Date')
                    ->date()
                    ->getTitleFromRecordUsing(function (User $record): ?string {
                        return
                            $record->login?->last_logged_at
                            ? Carbon::createFromTimestamp($record->login->last_logged_at, config('app.timezone'))->format('M d, Y')
                            : null;
                    })
                    ->collapsible(),
                Tables\Grouping\Group::make('created_at')
                    ->label('Creation Date')
                    ->date()
                    ->getTitleFromRecordUsing(function (User $record): ?string {
                        return
                            $record->created_at
                            ? Carbon::createFromTimestamp($record->created_at, config('app.timezone'))->format('M d, Y')
                            : null;
                    })
                    ->collapsible(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\FriendsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUser::route('/'),
            'view' => Pages\ViewUser::route('/{record}'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }

    public static function getRecordSubNavigation(Page $page): array
    {
        return $page->generateNavigationItems([
            Pages\ViewUser::class,
            Pages\EditUser::class
        ]);
    }
}
