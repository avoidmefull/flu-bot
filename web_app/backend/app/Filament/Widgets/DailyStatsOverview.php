<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Filament\Widgets\StatsOverviewWidget\Concerns\HasTrends;
use App\Models\Friend;
use App\Models\Login;
use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DailyStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters, HasTrends;

    protected static ?int $sort = 2;

    protected static ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        $count = count($this->getCachedStats());

        if ($count < 3) {
            return $count;
        }

        return 3;
    }

    protected function getStats(): array
    {
        $this->initializeFilters();

        $this->endDate ??= now();
        $this->startDate =
            $this->startDate
            ? $this->endDate->copy()->subMonth()->max($this->startDate)
            : $this->endDate->copy()->subMonth();

        $lastDay = $this->endDate->format('M d, Y');

        $usersLast24Trend = $this->getUsersLast24Trend();
        $referralsLast24Trend = $this->getReferralsLast24Trend();

        $usersLast24Count = end($usersLast24Trend);
        $referralsLast24Count = end($referralsLast24Trend);
        $loginsLast24Count = $this->getLoginsLast24Count();

        $usersLast24TrendInfo = $this->getTrendInfo($usersLast24Trend);
        $referralsLast24TrendInfo = $this->getTrendInfo($referralsLast24Trend);

        $stats = [
            Stat::make('Users for ' . $lastDay, $usersLast24Count)
                ->description($usersLast24TrendInfo['description'])
                ->descriptionIcon($usersLast24TrendInfo['icon'], $usersLast24TrendInfo['icon_position'] ?? null)
                ->chart($usersLast24TrendInfo['chart'])
                ->color($usersLast24TrendInfo['color']),

            Stat::make('Referrals for ' . $lastDay, $referralsLast24Count)
                ->description($referralsLast24TrendInfo['description'])
                ->descriptionIcon($referralsLast24TrendInfo['icon'], $referralsLast24TrendInfo['icon_position'] ?? null)
                ->chart($referralsLast24TrendInfo['chart'])
                ->color($referralsLast24TrendInfo['color']),
        ];

        if ($this->endDate->diffInDays(today()) < 1) {
            $stats[] = Stat::make('Logins for today', $loginsLast24Count)
                ->description('Only today\'s data is available')
                ->descriptionIcon('heroicon-m-information-circle', IconPosition::Before)
                ->color('gray');
        }

        return $stats;
    }

    protected function getUsersLast24Trend(): array
    {
        $trend = User::selectRaw('COUNT(*) as count, DATE(created_at) as date')
            ->whereDate('created_at', '>=', $this->startDate->toDateString())
            ->whereDate('created_at', '<=', $this->endDate->toDateString())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        return
            $trend
            ? $this->fillTrend($trend, 'Y-m-d', $this->startDate, $this->endDate)
            : [$this->endDate->format('Y-m-d') => 0];
    }

    protected function getReferralsLast24Trend(): array
    {
        $trend = Friend::selectRaw('COUNT(*) as count, DATE(created_at) as date')
            ->whereDate('created_at', '>=', $this->startDate->toDateString())
            ->whereDate('created_at', '<=', $this->endDate->toDateString())
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date')
            ->toArray();

        return
            $trend
            ? $this->fillTrend($trend, 'Y-m-d', $this->startDate, $this->endDate)
            : [$this->endDate->format('Y-m-d') => 0];
    }

    protected function getLoginsLast24Count(): int
    {
        return Login::whereDate('last_logged_at', '>=', today()->toDateString())->count();
    }
}
