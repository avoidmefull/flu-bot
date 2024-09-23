<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Traits\HasStatTrend;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class UserStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters, HasStatTrend;

    protected static ?int $sort = 1;

    protected ?Carbon $startDate = null;
    protected ?Carbon $endDate = null;

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        $this->initializeFilterDates();

        $usersTrend = $this->getUsersTrend();
        $usersLast24Trend = $this->getUsersLast24Trend();

        $usersCount = array_sum($usersTrend);
        $usersLast24Count = end($usersLast24Trend);

        $usersTrendInfo = $this->getTrendInfo($usersTrend);
        $usersLast24TrendInfo = $this->getTrendInfo($usersLast24Trend);

        return [
            Stat::make('Total Users', $usersCount)
                ->description($usersTrendInfo['description'])
                ->descriptionIcon($usersTrendInfo['icon'])
                ->chart($usersTrendInfo['chart'])
                ->color($usersTrendInfo['color']),

            Stat::make('Users Last 24 Hours', $usersLast24Count)
                ->description($usersLast24TrendInfo['description'])
                ->descriptionIcon($usersLast24TrendInfo['icon'])
                ->chart($usersLast24TrendInfo['chart'])
                ->color($usersLast24TrendInfo['color'])
        ];
    }

    protected function getUsersTrend(): array
    {
        $trend = User::selectRaw('COUNT(*) as count, DATE_FORMAT(created_at, \'%Y-%m\') as date')
            ->when(
                $this->startDate,
                fn(Builder $query) => $query->whereDate('created_at', '>=', $this->startDate->toDateString())
            )
            ->when(
                $this->endDate,
                fn(Builder $query) => $query->whereDate('created_at', '<=', $this->endDate->toDateString())
            )
            ->groupByRaw('date')
            ->orderByRaw('date')
            ->pluck('count', 'date')
            ->toArray();

        return
            $trend
            ? $this->fillTrendWithDates($trend, 'Y-m', $this->startDate, $this->endDate)
            : [now()->format('Y-m') => 0];
    }

    protected function getUsersLast24Trend(): array
    {
        $endDate = $this->endDate ? $this->endDate->copy() : now();
        $startDate = $endDate->copy()->subMonth();

        if ($this->startDate) {
            $startDate = $startDate->max($this->startDate->copy());
        }

        $trend = User::selectRaw('COUNT(*) as count, DATE(created_at) as date')
            ->whereDate('created_at', '>=', $startDate->toDateString())
            ->whereDate('created_at', '<=', $endDate->toDateString())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        return
            $trend
            ? $this->fillTrendWithDates($trend, 'Y-m-d', $startDate, $endDate)
            : [$endDate->format('Y-m-d') => 0];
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
