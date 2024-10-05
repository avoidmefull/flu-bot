<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">Made by <a href="https://t.me/anadem">Kirill</a> with <a href="https://laravel.com/docs/11.x">Laravel Framework 11.x</a></p>

## Installation

Install vendor via composer:
```bash
composer install --optimize-autoloader --no-dev
```

Configure the project `.env` (environment) file. If the `APP_KEY` variable is not specified, then generate it using the artisan command:
```bash
php artisan key:generate
```

Run the migrations:
```bash
php artisan migrate
```

Create storage symlinks:
```bash
php artisan storage:link
```

Configure Telegram Bot:
```bash
php artisan telegraph:new-bot
```

Set up Filament assets:
```bash
php artisan filament:assets
```

Optimize the configuration:
```bash
php artisan optimize
```
```bash
php artisan filament:optimize
```

Finally, configure cron for Laravel scheduler
```bash
* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1
```

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
