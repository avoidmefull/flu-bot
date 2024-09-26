<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Group;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Forms\Components\Actions\Action;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Support\Carbon;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected static string $view = 'filament.resources.pages.edit-user-record';

    public ?array $userData = [];
    public ?array $userLoginData = [];
    public ?array $userBalanceData = [];
    public ?array $userFarmingData = [];

    public function getTitle(): string|Htmlable
    {
        return $this->record->username;
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        $this->authorizeAccess();

        $this->fillForms();

        $this->previousUrl = url()->previous();
    }

    protected function fillForms(): void
    {
        $userData = $this->getUserDataForFill();
        $userLoginData = $this->getUserLoginDataForFill();
        $userBalanceData = $this->getUserBalanceDataForFill();
        $userFarmingData = $this->getUserFarmingDataForFill();

        foreach ($this->getForms() as $form) {
            $this->{$form}->fill(
                match ($form) {
                    'editUserForm' => $userData,
                    'editUserLoginForm' => $userLoginData,
                    'editUserBalanceForm' => $userBalanceData,
                    'editUserFarmingForm' => $userFarmingData,
                    default => []
                }
            );
        }
    }

    protected function getUserDataForFill(): array
    {
        return [
            'telegram_id' => $this->record->telegram_id,
            'username' => $this->record->username,
            'referral_token' => $this->record->referral_token,
            'created_at' => $this->record->created_at,
            'updated_at' => $this->record->updated_at
        ];

        // $avatars = Storage::disk('avatars');
        // $avatar =
        //     $avatars->exists($this->record->avatar_uuid)
        //     ? $avatars->get($this->record->avatar_uuid)
        //     : $avatars->get('default');

        // if ($avatar) {
        //     $tmpUpload = Storage::disk(config('livewire.temporary_file_upload.disk'));
        //     $tmpUploadPath = $this->record->avatar_uuid . '.png';
        //     $tmpUpload->put($tmpUploadPath, $avatar);
        //     $userData['avatar'] = [$tmpUploadPath];
        // }

        // return $userData;
    }

    protected function getUserLoginDataForFill(): array
    {
        return [
            'days' => $this->record->activity->days,
            'days_in_row' => $this->record->activity->days_in_row,
            'last_joined_at' => $this->record->activity->last_joined_at,
        ];
    }

    protected function getUserBalanceDataForFill(): array
    {
        return [
            'amount' => $this->record->balance->amount,
            'game_tickets' => $this->record->balance->game_tickets,
        ];
    }

    protected function getUserFarmingDataForFill(): array
    {
        return [
            'count' => $this->record->farming->count,
            'total_earnings' => $this->record->farming->total_earnings,
            'start_time' => $this->record->farming->start_time,
            'end_time' => $this->record->farming->end_time,
        ];
    }

    public function getForms(): array
    {
        return [
            'editUserForm',
            'editUserLoginForm',
            'editUserBalanceForm',
            'editUserFarmingForm'
        ];
    }

    public function editUserForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('User Information')
                    ->schema([
                        // Split::make([
                            Grid::make(2)
                                ->schema([
                                    Group::make([
                                        TextInput::make('telegram_id')
                                            ->label('Telegram ID')
                                            ->disabled(),
                                        TextInput::make('username')
                                            ->label('Username')
                                            ->required()
                                            ->rules([
                                                fn(): \Closure => function (string $attribute, $value, \Closure $fail) {
                                                    if (!preg_match('/^\w{5,32}$/iu', $value)) {
                                                        $fail('The :attribute format is invalid.');
                                                    }
                                                },
                                            ])
                                            ->nullable(false),
                                        TextInput::make('referral_token')
                                            ->label('Referral Token')
                                            ->disabled(),
                                    ]),
                                    Group::make([
                                        DateTimePicker::make('created_at')
                                            ->label('Creation Date')
                                            ->disabled(),
                                        DateTimePicker::make('updated_at')
                                            ->label('Update Date')
                                            ->disabled(),
                                    ])
                                ]),
                        //     FileUpload::make('avatar')
                        //         ->label('Avatar')
                        //         ->disk(config('livewire.temporary_file_upload.disk'))
                        //         ->storeFiles(false)
                        //         ->avatar()
                        //         ->acceptedFileTypes(['image/png', 'image/jpeg'])
                        //         ->grow(false),
                        // ])
                    ])
                    ->footerActions([
                        Action::make('submitEditUserForm')
                            ->label('Save changes')
                            ->submit('editUserForm'),
                    ]),
            ])
            ->statePath('userData');
    }

    public function editUserLoginForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Login Information')
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                TextInput::make('days')
                                    ->label('Days')
                                    ->required()
                                    ->numeric(),
                                TextInput::make('days_in_row')
                                    ->label('Days In Row')
                                    ->required()
                                    ->numeric(),
                                DateTimePicker::make('last_joined_at')
                                    ->label('Last Login Date')
                                    ->required()
                                    ->maxDate(now()),
                            ]),
                    ])
                    ->footerActions([
                        Action::make('submitEditUserLoginForm')
                            ->label('Save changes')
                            ->submit('editUserLoginForm'),
                    ]),
            ])
            ->statePath('userLoginData');
    }

    public function editUserBalanceForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Balance Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('amount')
                                    ->label('Points')
                                    ->required()
                                    ->numeric(),
                                TextInput::make('game_tickets')
                                    ->label('Tickets')
                                    ->required()
                                    ->numeric(),
                            ]),
                    ])
                    ->footerActions([
                        Action::make('submitEditUserBalanceForm')
                            ->label('Save changes')
                            ->submit('editUserBalanceForm'),
                    ]),
            ])
            ->statePath('userBalanceData');
    }

    public function editUserFarmingForm(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Farming Information')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Group::make([
                                    TextInput::make('count')
                                        ->label('Count')
                                        ->required()
                                        ->numeric(),
                                    TextInput::make('total_earnings')
                                        ->label('Total Points')
                                        ->required()
                                        ->numeric(),
                                ]),
                                Group::make([
                                    DateTimePicker::make('start_time')
                                        ->label('Start Date')
                                        ->maxDate(now())
                                        ->nullable(),
                                    DateTimePicker::make('end_time')
                                        ->label('End Date')
                                        ->disabled(),
                                ]),
                            ]),
                    ])
                    ->footerActions([
                        Action::make('submitEditUserFarmingForm')
                            ->label('Save changes')
                            ->submit('editUserFarmingForm'),
                    ]),
            ])
            ->statePath('userFarmingData');
    }

    public function submitEditUserForm(): void
    {
        $data = $this->editUserForm->getState();

        $updatable = [
            'username' => $data['username'],
        ];

        // if (($avatar = $data['avatar']) instanceof TemporaryUploadedFile && $avatar->exists()) {
        //     Storage::disk('avatars')->put($this->record->avatar_uuid, $avatar->get());
        //     $avatar->delete();
        // }

        $this->record->update($updatable);

        $this->sendSuccessNotification('User information saved successfully.');
    }

    public function submitEditUserLoginForm(): void
    {
        $data = $this->editUserLoginForm->getState();

        $updatable = [];

        $days = (int) $data['days'];
        if ($days !== $this->record->activity->days) {
            $updatable['days'] = $days;
        }

        $daysInRow = (int) $data['days_in_row'];
        if ($daysInRow !== $this->record->activity->days_in_row) {
            $updatable['days_in_row'] = $daysInRow;
        }

        $lastJoinedAt = Carbon::parse($data['last_joined_at']);
        if ($lastJoinedAt->timestamp !== $this->record->activity->last_joined_at) {
            $updatable['last_joined_at'] = $lastJoinedAt;
        }

        if ($updatable) {
            $this->record->activity()->update($updatable);
        }

        $this->sendSuccessNotification('Login information saved successfully.');
    }

    public function submitEditUserBalanceForm(): void
    {
        $data = $this->editUserBalanceForm->getState();

        $updatable = [];

        $amount = round((float) $data['amount'], 3);
        if ($amount !== (float) $this->record->balance->amount) {
            $updatable['amount'] = $amount;
        }

        $gameTickets = (int) $data['game_tickets'];
        if ($gameTickets !== $this->record->balance->game_tickets) {
            $updatable['game_tickets'] = $gameTickets;
        }

        if ($updatable) {
            $this->record->balance()->update($updatable);
        }

        $this->sendSuccessNotification('Balance information saved successfully.');
    }

    public function submitEditUserFarmingForm(): void
    {
        $data = $this->editUserFarmingForm->getState();

        $updatable = [];

        $count = (int) $data['count'];
        if ($count !== $this->record->farming->count) {
            $updatable['count'] = $count;
        }

        $totalEarnings = round((float) $data['total_earnings'], 3);
        if ($totalEarnings !== (float) $this->record->farming->total_earnings) {
            $updatable['total_earnings'] = $totalEarnings;
        }

        $startTime = $data['start_time'] ? Carbon::parse($data['start_time']) : null;
        if ($startTime?->timestamp !== $this->record->farming->start_time) {
            $updatable['start_time'] = $startTime;
            $updatable['end_time'] = $startTime ? $startTime->copy()->addSeconds($this->record->farming->duration) : null;
            $this->userFarmingData['end_time'] = $updatable['end_time']?->toDateTimeString();
        }

        if ($updatable) {
            $this->record->farming()->update($updatable);
        }

        $this->sendSuccessNotification('Farming information saved successfully.');
    }

    private function sendSuccessNotification(?string $title = null, ?string $body = null): void
    {
        Notification::make()
            ->success()
            ->title($title ?? 'Saved.')
            ->body($body)
            ->send();
    }

    private function sendFailureNotification(?string $title = null, ?string $body = null): void
    {
        Notification::make()
            ->danger()
            ->title($title ?? 'Problem occurred.')
            ->body($body)
            ->send();
    }
}
