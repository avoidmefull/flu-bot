<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">Made by <a href="https://t.me/anadem">Kirill</a> with <a href="https://laravel.com/docs/11.x">Laravel Framework 11.x</a></p>

## Installation

Install vendor via composer:
```bash
composer install --optimize-autoloader --no-dev
```

Edit the project `.env` file:
```bash
nano .env
```

If the `APP_KEY` variable is not specified, then generate it using the artisan command `php artisan key:generate`

Run the migrations:
```bash
php artisan migrate
```

Create storage symlinks:
```bash
php artisan storage:link
```

Configure telegram bot token:
```bash
php artisan telegraph:new-bot
```

Set up Filament assets:
```bash
php artisan filament:assets
```

Finally, optimize the configuration:
```bash
php artisan optimize
```
```bash
php artisan filament:optimize
```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
