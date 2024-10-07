<?php

namespace App\Filament\Pages\Auth;

use App\Filament\Pages\Concerns\HasCustomNotifications;
use App\Models\Admin;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Pages\Page;
use Filament\Facades\Filament;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class EditProfile extends Page implements HasForms
{
    use InteractsWithForms, HasCustomNotifications;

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
            Forms\Components\Section::make('Profile Information')
                ->aside()
                ->description('Update your account\'s profile information.')
                ->schema([
                    Forms\Components\TextInput::make('name')
                        ->required()
                        ->minLength(1)
                        ->maxLength(255)
                        ->regex('/^[\w\-\s]{1,255}$/iu')
                        ->rules([
                            fn(): \Closure => function (string $attribute, ?string $value, \Closure $fail) {
                                if ($value === $this->getAdmin()->name) {
                                    $fail('The :attribute must be different from the current one.');
                                }
                            },
                        ])
                        ->afterStateUpdated(function (?string $state, Forms\Set $set) {
                            $set('name', trim($state ?? ''));
                        }),
                    Forms\Components\TextInput::make('username')
                        ->disabled()
                ])
                ->footerActions([
                    Forms\Components\Actions\Action::make('submitEditProfileForm')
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
            Forms\Components\Section::make('Password')
                ->aside()
                ->description('Ensure your account is using long, random password to stay secure.')
                ->schema([
                    Forms\Components\TextInput::make('current_password')
                        ->required()
                        ->password()
                        ->currentPassword(),
                    Forms\Components\TextInput::make('password')
                        ->required()
                        ->password()
                        ->confirmed()
                        ->rule(Password::default())
                        ->dehydrateStateUsing(fn(string $state): string => Hash::make($state)),
                    Forms\Components\TextInput::make('password_confirmation')
                        ->required()
                        ->password(),
                ])
                ->footerActions([
                    Forms\Components\Actions\Action::make('submitEditPasswordForm')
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

        $this->successNotification('Profile saved successfully.')->send();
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

        $this->successNotification('Password saved successfully.')->send();
    }
}
