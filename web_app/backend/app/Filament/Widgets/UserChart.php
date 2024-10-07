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

        $this->endDate ??= today()->endOfDay();
        $this->startDate = (
            $this->startDate
            ? $this->endDate->copy()->subMonth()->max($this->startDate)
            : $this->endDate->copy()->subMonth()
        )
            ->startOfDay();

        $months = $this->startDate->copy()->setTime(0, 0)->diffInMonths(
            $this->endDate->copy()->setTime(0, 0),
            true
        );

        $data = Trend::query(User::query())
            ->between($this->startDate, $this->endDate)
            ->interval(
                $months > 1
                ? 'month'
                : ($this->startDate->diffInDays($this->endDate, true) > 1 ? 'day' : 'hour')
            )
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Users',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
                    'fill' => 'start'
                ],
            ],
            'labels' => $data->map(
                fn(TrendValue $value) => Carbon::parse($value->date)
                    ->format(
                        $months > 1
                        ? 'M, Y'
                        : ($this->startDate->diffInDays($this->endDate, true) > 1 ? 'M d, Y' : 'M d, Y H:i')
                    )
            ),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
