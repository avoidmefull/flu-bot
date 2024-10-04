<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Filament\Widgets\StatsOverviewWidget\Concerns\HasTrends;
use App\Models\Friend;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;

class TotalStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters, HasTrends;

    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        $this->initializeFilters();

        $usersTrend = $this->getUsersTrend();
        $referralsTrend = $this->getReferralsTrend();

        $usersCount = array_sum($usersTrend);
        $referralsCount = array_sum($referralsTrend);

        $usersTrendInfo = $this->getTrendInfo($usersTrend);
        $referralsTrendInfo = $this->getTrendInfo($referralsTrend);

        return [
            Stat::make('Total Users', $usersCount)
                ->description($usersTrendInfo['description'])
                ->descriptionIcon($usersTrendInfo['icon'], $usersTrendInfo['icon_position'] ?? null)
                ->chart($usersTrendInfo['chart'])
                ->color($usersTrendInfo['color']),
            Stat::make('Total Referrals', $referralsCount)
                ->description($referralsTrendInfo['description'])
                ->descriptionIcon($referralsTrendInfo['icon'], $referralsTrendInfo['icon_position'] ?? null)
                ->chart($referralsTrendInfo['chart'])
                ->color($referralsTrendInfo['color']),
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
            ? $this->fillTrend($trend, 'Y-m', $this->startDate, $this->endDate)
            : [now()->format('Y-m') => 0];
    }

    protected function getReferralsTrend(): array
    {
        $trend = Friend::selectRaw('COUNT(*) as count, DATE_FORMAT(created_at, \'%Y-%m\') as date')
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
            ? $this->fillTrend($trend, 'Y-m', $this->startDate, $this->endDate)
            : [now()->format('Y-m') => 0];
    }
}
