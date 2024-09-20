<?php

namespace App\Console\Commands;

use Filament\Facades\Filament;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Console\Command;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Hash;

use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

class MakeAdminCommand extends Command
{
    protected $name = 'make:filament-user';

    protected $description = 'Create a new admin user';

    protected $signature = 'make:filament-user';

    protected $aliases = 'make:admin-user';

    /**
     * @return array{'name': string, 'username': string, 'role': string, 'password': string}
     */
    protected function getUserData(): array
    {
        return [
            'name' => text(
                label: 'Name',
                required: true,
            ),

            'username' => text(
                label: 'Username',
                required: true,
                validate: fn(string $username): ?string => match (true) {
                    !preg_match('/^[a-z0-9_]{5,32}$/iu', $username) => 'The username must be valid.',
                    static::getUserModel()::where('username', $username)->exists() => 'A user with this username already exists',
                    default => null,
                },
            ),

            'role' => strtoupper(select(
                label: 'Role',
                options: [
                    'admin',
                    'superadmin'
                ],
                default: 'admin',
            )),

            'password' => Hash::make(password(
                label: 'Password',
                required: true,
            )),
        ];
    }

    protected function createUser(): Authenticatable
    {
        return static::getUserModel()::create($this->getUserData());
    }

    protected function sendSuccessMessage(Authenticatable $user): void
    {
        $loginUrl = Filament::getLoginUrl();

        $this->components->info('Success! ' . ($user->getAttribute('email') ?? $user->getAttribute('username') ?? 'You') . " may now log in at {$loginUrl}");
    }

    protected function getAuthGuard(): Guard
    {
        return Filament::auth();
    }

    protected function getUserProvider(): UserProvider
    {
        return $this->getAuthGuard()->getProvider();
    }

    protected function getUserModel(): string
    {
        /** @var EloquentUserProvider $provider */
        $provider = $this->getUserProvider();

        return $provider->getModel();
    }

    public function handle(): int
    {
        $this->options = $this->options();

        if (!Filament::getCurrentPanel()) {
            $this->error('Filament has not been installed yet: php artisan filament:install --panels');

            return static::INVALID;
        }

        $user = $this->createUser();
        $this->sendSuccessMessage($user);

        return static::SUCCESS;
    }
}

