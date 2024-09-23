<?php

namespace App\Filament\Pages\Auth;

use App\Models\Admin;
use Filament\Forms\Components\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EditProfile extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static bool $shouldRegisterNavigation = false;

    protected static string $view = 'filament.pages.auth.edit-profile';

    public ?array $profileData = [];
    public ?array $passwordData = [];

    protected function getAdmin(): Authenticatable|Admin
    {
        return Filament::auth()->user();
    }

    public function mount(): void
    {
        foreach ($this->getForms() as $form) {

            if ($form === 'editProfileForm') {
                $this->{$form}->fill($this->getAdmin()->attributesToArray());
            }
        }
    }

    protected function getForms(): array
    {
        return [
            'editProfileForm',
            'editPasswordForm',
        ];
    }

    public function editProfileForm(Form $form): Form
    {
        return $form->schema([
            Section::make('Profile Information')
                ->aside()
                ->description('Update your account\'s profile information.')
                ->schema([
                    TextInput::make('name')
                        ->required()
                        ->minLength(1)
                        ->maxLength(255)
                        ->rules([
                            fn(): \Closure => function (string $attribute, $value, \Closure $fail) {
                                if ($value === $this->getAdmin()->name) {
                                    $fail('The :attribute must be different from the current one.');
                                }
                            },
                        ]),
                    TextInput::make('username')
                        ->disabled()
                ])
                ->footerActions([
                    Action::make('submitEditProfileForm')
                        ->label('Save Profile')
                        ->submit('editProfileForm'),
                ]),
        ])
            ->model($this->getAdmin())
            ->statePath('profileData');
    }

    public function editPasswordForm(Form $form): Form
    {
        return $form->schema([
            Section::make('Update Password')
                ->aside()
                ->description('Ensure your account is using long, random password to stay secure.')
                ->schema([
                    TextInput::make('current_password')
                        ->required()
                        ->password()
                        ->currentPassword(),
                    TextInput::make('password')
                        ->required()
                        ->password()
                        ->confirmed()
                        ->dehydrateStateUsing(fn(string $state): string => Hash::make($state))
                        ->rule(Password::default()),
                    TextInput::make('password_confirmation')
                        ->required()
                        ->password(),
                ])
                ->footerActions([
                    Action::make('submitEditPasswordForm')
                        ->label('Save Password')
                        ->submit('editPasswordForm'),
                ]),
        ])
            ->model($this->getAdmin())
            ->statePath('passwordData');
    }

    public function submitEditProfileForm(): void
    {
        $data = $this->editProfileForm->getState();

        $this->getAdmin()->update([
            'name' => $data['name']
        ]);

        $this->sendSuccessNotification('Profile saved successfully.');
    }

    public function submitEditPasswordForm(): void
    {
        $data = $this->editPasswordForm->getState();

        $this->getAdmin()->update([
            'password' => $data['password']
        ]);

        if (request()->hasSession() && array_key_exists('password', $data)) {
            request()->session()->put(['password_hash_' . Filament::getAuthGuard() => $data['password']]);
        }

        $this->editPasswordForm->fill();

        $this->sendSuccessNotification('Password saved successfully.');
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
