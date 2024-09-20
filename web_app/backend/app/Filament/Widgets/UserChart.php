<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\ChartWidget;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Illuminate\Support\Carbon;

class UserChart extends ChartWidget
{
    use InteractsWithPageFilters;

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $heading = 'Users Chart';

    protected static string $color = 'warning';

    protected ?Carbon $startDate = null;
    protected ?Carbon $endDate = null;

    protected function getData(): array
    {
        $this->initializeFilterDates();

        $startDate = $this->startDate ? $this->startDate->copy() : now()->startOfMonth();
        $endDate = $this->endDate ? $this->endDate->copy() : now()->endOfMonth();

        $days = abs($startDate->diffInDays($endDate));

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
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => Carbon::parse($value->date)->format($days > 31 ? 'M, Y' : 'M d, Y')),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function initializeFilterDates(): void
    {
        $startDate = $this->filters['start_date'] ?? null;
        $this->startDate =
            ($date = \DateTime::createFromFormat('Y-m-d', $startDate)) && $date->format('Y-m-d') === $startDate
            ? Carbon::parse($startDate)
            : null;

        $endDate = $this->filters['end_date'] ?? null;
        $this->endDate =
            ($date = \DateTime::createFromFormat('Y-m-d', $endDate)) && $date->format('Y-m-d') === $endDate
            ? Carbon::parse($endDate)
            : null;
    }
}
