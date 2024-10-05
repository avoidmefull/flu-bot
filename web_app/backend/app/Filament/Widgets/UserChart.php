<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Models\User;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon;

class UserChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 3;

    protected static ?string $pollingInterval = '60s';

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Users Chart';

    protected static string $color = 'warning';

    protected function getData(): array
    {
        $this->initializeFilters();

        $endDate = $this->endDate ? $this->endDate->copy()->endOfDay() : now()->endOfMonth();
        $startDate =
            $this->startDate
            ? $this->startDate->copy()->startOfDay()
            : ($endDate->isEndOfMonth() ? now()->startOfMonth() : $endDate->copy()->subMonth()->startOfDay());

        $days = floor(abs($startDate->diffInDays($endDate)));

        $per = $days > 31 ? 'perMonth' : 'perDay';

        $data = Trend::query(User::query())
                    ->between(
                        start: $startDate,
                        end: $endDate,
                    )
            ->{$per}()
                ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Users',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
                    'fill' => 'start'
                ],
            ],
            'labels' => $data->map(fn(TrendValue $value) => Carbon::parse($value->date)->format($days > 31 ? 'M, Y' : 'M d, Y')),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
