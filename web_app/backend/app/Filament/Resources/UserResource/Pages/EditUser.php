<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Pages\Concerns\HasCustomNotifications;
use App\Filament\Resources\UserResource;
use Filament\Actions\DeleteAction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class EditUser extends EditRecord
{
    use HasCustomNotifications;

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
                Forms\Components\Section::make('User Information')
                    ->schema([
                        Forms\Components\Split::make([
                            Forms\Components\Grid::make(2)
                                ->schema([
                                    Forms\Components\Group::make([
                                        Forms\Components\TextInput::make('telegram_id')
                                            ->label('Telegram ID')
                                            ->disabled(),
                                        Forms\Components\TextInput::make('username')
                                            ->label('Username')
                                            ->required()
                                            ->rules([
                                                fn(): \Closure => function (string $attribute, $value, \Closure $fail) {
                                                    if (!preg_match('/^\w{5,32}$/iu', $value)) {
                                                        $fail('The :attribute format is invalid.');
                                                    }
                                                },
                                            ]),
                                        Forms\Components\TextInput::make('referral_token')
                                            ->label('Referral token')
                                            ->disabled(),
                                    ]),
                                    Forms\Components\Group::make([
                                        Forms\Components\DateTimePicker::make('created_at')
                                            ->label('Creation Date')
                                            ->disabled(),
                                        Forms\Components\DateTimePicker::make('updated_at')
                                            ->label('Update Date')
                                            ->disabled(),
                                    ])
                                ]),
                            Forms\Components\FileUpload::make('avatar')
                                ->label('Avatar')
                                ->disk(config('livewire.temporary_file_upload.disk'))
                                ->storeFiles(false)
                                ->avatar()
                                ->acceptedFileTypes(['image/png', 'image/jpeg'])
                                ->grow(false),
                        ])
                    ])
                    ->footerActions([
                        Forms\Components\Actions\Action::make('submitEditUserForm')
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
                Forms\Components\Section::make('Login Information')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\DateTimePicker::make('last_logged_at')
                                    ->label('Login Date')
                                    ->required()
                                    ->maxDate(now()),
                                Forms\Components\TextInput::make('days')
                                    ->label('Days')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->live(),
                                Forms\Components\TextInput::make('days_in_row')
                                    ->label('Days streak')
                                    ->required()
                                    ->numeric()
                                    ->minValue(1)
                                    ->maxValue(fn (Forms\Get $get) => $get('days')),
                            ]),
                    ])
                    ->footerActions([
                        Forms\Components\Actions\Action::make('submitEditUserLoginForm')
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
                Forms\Components\Section::make('Balance Information')
                    ->schema([
                        Forms\Components\Grid::make([
                            'sm' => 2
                        ])
                            ->schema([
                                Forms\Components\TextInput::make('amount')
                                    ->label('Points')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0),
                                Forms\Components\TextInput::make('game_tickets')
                                    ->label('Tickets')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0),
                            ]),
                    ])
                    ->footerActions([
                        Forms\Components\Actions\Action::make('submitEditUserBalanceForm')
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
                Forms\Components\Section::make('Farming Information')
                    ->schema([
                        Forms\Components\Grid::make([
                            'sm' => 2
                        ])
                            ->schema([
                                Forms\Components\Group::make([
                                    Forms\Components\TextInput::make('count')
                                        ->label('Count')
                                        ->numeric()
                                        ->readOnly(function (Forms\Get $get, Forms\Set $set) {

                                            $startTime = $get('start_time') ? Carbon::parse($get('start_time')) : null;

                                            if ($this->record->farming) {

                                                $count = $this->record->farming->count;

                                                $set(
                                                    'count',
                                                    $this->record->farming->start_time
                                                    ? ($startTime ? $count : $count - 1)
                                                    : ($startTime ? $count + 1 : $count)
                                                );
                                            }

                                            return true;
                                        }),
                                    Forms\Components\TextInput::make('total_earnings')
                                        ->label('Total points')
                                        ->numeric()
                                        ->disabled(),
                                ]),
                                Forms\Components\Group::make([
                                    Forms\Components\DateTimePicker::make('start_time')
                                        ->label('Start Date')
                                        ->maxDate(now())
                                        ->nullable()
                                        ->live(),
                                    Forms\Components\DateTimePicker::make('end_time')
                                        ->label('End Date')
                                        ->disabled()
                                        ->hidden(function (Forms\Get $get, Forms\Set $set) {

                                            if ($get('start_time')) {

                                                if ($this->record->farming) {
                                                    $set(
                                                        'end_time',
                                                        Carbon::parse($get('start_time'))
                                                            ->addSeconds($this->record->farming->duration)
                                                            ->toDateTimeString()
                                                    );
                                                }

                                                return false;
                                            }

                                            $set('end_time', null);

                                            return true;
                                        }),
                                ]),
                            ]),
                    ])
                    ->footerActions([
                        Forms\Components\Actions\Action::make('submitEditUserFarmingForm')
                            ->label('Save changes')
                            ->submit('editUserFarmingForm'),
                    ]),
            ])
            ->statePath('userFarmingData');
    }

    protected function fillForms(): void
    {
        foreach ($this->getForms() as $form) {
            $this->{$form}->fill(
                match ($form) {
                    'editUserForm' => $this->getUserDataForFill(),
                    'editUserLoginForm' => $this->getUserLoginDataForFill(),
                    'editUserBalanceForm' => $this->getUserBalanceDataForFill(),
                    'editUserFarmingForm' => $this->getUserFarmingDataForFill(),
                    default => []
                }
            );
        }
    }

    protected function getUserDataForFill(): array
    {
        $userData = [
            'telegram_id' => $this->record->telegram_id,
            'username' => $this->record->username,
            'referral_token' => $this->record->referral_token,
            'created_at' => $this->record->created_at,
            'updated_at' => $this->record->updated_at
        ];

        $avatars = Storage::disk('avatars');
        $avatar =
            $avatars->exists($this->record->avatar_uuid)
            ? $avatars->get($this->record->avatar_uuid)
            : $avatars->get('default');

        if ($avatar) {
            $tmpUpload = Storage::disk(config('livewire.temporary_file_upload.disk'));
            $tmpUploadPath = $this->record->avatar_uuid . '.png';
            $tmpUpload->put($tmpUploadPath, $avatar);
            $userData['avatar'] = [$tmpUploadPath];
        }

        return $userData;
    }

    protected function getUserLoginDataForFill(): array
    {
        return $this->record->login ? [
            'days' => $this->record->login->days,
            'days_in_row' => $this->record->login->days_in_row,
            'last_logged_at' => $this->record->login->last_logged_at,
        ] : [];
    }

    protected function getUserBalanceDataForFill(): array
    {
        return $this->record->balance ? [
            'amount' => $this->record->balance->amount,
            'game_tickets' => $this->record->balance->game_tickets,
        ] : [];
    }

    protected function getUserFarmingDataForFill(): array
    {
        return $this->record->farming ? [
            'count' => $this->record->farming->count,
            'total_earnings' => $this->record->farming->total_earnings,
            'start_time' => $this->record->farming->start_time,
            'end_time' => $this->record->farming->end_time,
        ] : [];
    }

    public function submitEditUserForm(): void
    {
        $data = $this->editUserForm->getState();

        $changes = $this->filterChanges($this->record, [
            'username' => $data['username']
        ]);

        $avatar = $data['avatar'];
        $avatars = Storage::disk('avatars');
        $avatarChanged = false;

        if ($avatar instanceof TemporaryUploadedFile && $avatar->exists()) {
            $avatars->put($this->record->avatar_uuid, $avatar->get());
            $avatar->delete();
            $avatarChanged = true;
        } else if ($avatar === null && $avatars->exists($this->record->avatar_uuid)) {
            $avatars->delete($this->record->avatar_uuid);
            $avatarChanged = true;
        }

        if ($changes || $avatarChanged) {
            $this->record->update($changes);
            $this->successNotification('User information saved successfully.')->send();
        } else {
            $this->failureNotification('Nothing changed in user information.')->send();
        }
    }

    public function submitEditUserLoginForm(): void
    {
        if (!$this->record->login) {
            $this->failureNotification('Problem occurred.')->send();
            return;
        }

        $data = $this->editUserLoginForm->getState();

        $changes = $this->filterChanges($this->record->login, [
            'days' => (int) $data['days'],
            'days_in_row' => (int) $data['days_in_row'],
            'last_logged_at' => Carbon::parse($data['last_logged_at'])
        ]);

        if ($changes) {
            $this->record->login()->update($changes);
            $this->successNotification('Login information saved successfully.')->send();
        } else {
            $this->failureNotification('Nothing changed in login information.')->send();
        }
    }

    public function submitEditUserBalanceForm(): void
    {
        if (!$this->record->balance) {
            $this->failureNotification('Problem occurred.')->send();
            return;
        }

        $data = $this->editUserBalanceForm->getState();

        $changes = $this->filterChanges($this->record->balance, [
            'amount' => round((float) $data['amount'], 3),
            'game_tickets' => (int) $data['game_tickets']
        ]);

        if ($changes) {
            $this->record->balance()->update($changes);
            $this->successNotification('Balance information saved successfully.')->send();
        } else {
            $this->failureNotification('Nothing changed in balance information.')->send();
        }
    }

    public function submitEditUserFarmingForm(): void
    {
        if (!$this->record->farming) {
            $this->failureNotification('Problem occurred.')->send();
            return;
        }

        $data = $this->editUserFarmingForm->getState();

        $startTime = $data['start_time'] ? Carbon::parse($data['start_time']) : null;

        $changes = $this->filterChanges($this->record->farming, [
            'count' => (int) $data['count'],
            'start_time' => $startTime,
            'end_time' => $startTime ? $startTime->copy()->addSeconds($this->record->farming->duration) : null
        ]);

        if ($changes) {
            $this->record->farming()->update($changes);
            $this->successNotification('Farming information saved successfully.')->send();
        } else {
            $this->failureNotification('Nothing changed in farming information.')->send();
        }
    }

    protected function filterChanges(Model $model, array $data): array
    {
        return array_filter($data, function ($value, string $key) use ($model) {

            if (!$model->hasAttribute($key)) {
                return false;
            }

            return ($value instanceof Carbon ? $value->timestamp : $value) !== $model->{$key};

        }, ARRAY_FILTER_USE_BOTH);
    }
}
