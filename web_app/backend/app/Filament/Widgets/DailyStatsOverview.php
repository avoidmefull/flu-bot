<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Filament\Widgets\StatsOverviewWidget\Concerns\HasTrendSummary;
use App\Models\Friend;
use App\Models\Login;
use App\Models\User;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Illuminate\Support\Collection;

class DailyStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters, HasTrendSummary;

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

        $this->endDate ??= today()->endOfDay();
        $this->startDate = (
            $this->startDate
            ? $this->endDate->copy()->subMonth()->max($this->startDate)
            : $this->endDate->copy()->subMonth()
        )
            ->startOfDay();

        $lastDay = $this->endDate->format('M d, Y');

        $usersLast24Trend = $this->getUsersLast24Trend();
        $referralsLast24Trend = $this->getReferralsLast24Trend();

        $usersLast24TrendSummary = $this->getTrendSummary($usersLast24Trend);
        $referralsLast24TrendSummary = $this->getTrendSummary($referralsLast24Trend);

        $stats = [
            Stat::make('Users for ' . $lastDay, $usersLast24Trend->last())
                ->description($usersLast24TrendSummary->get('description'))
                ->descriptionIcon($usersLast24TrendSummary->get('icon'), $usersLast24TrendSummary->get('iconPosition'))
                ->chart($usersLast24TrendSummary->get('chart'))
                ->color($usersLast24TrendSummary->get('color')),

            Stat::make('Referrals for ' . $lastDay, $referralsLast24Trend->last())
                ->description($referralsLast24TrendSummary->get('description'))
                ->descriptionIcon($referralsLast24TrendSummary->get('icon'), $referralsLast24TrendSummary->get('iconPosition'))
                ->chart($referralsLast24TrendSummary->get('chart'))
                ->color($referralsLast24TrendSummary->get('color')),
        ];

        if (today()->endOfDay()->diffInDays($this->endDate, true) < 1) {
            $stats[] = Stat::make('Logins for today', $this->getLoginsLast24Count())
                ->description('Only today\'s data is available')
                ->descriptionIcon('heroicon-m-information-circle', IconPosition::Before)
                ->color('gray');
        }

        return $stats;
    }

    protected function getUsersLast24Trend(): Collection
    {
        return Trend::query(User::query())
            ->between($this->startDate, $this->endDate)
            ->perDay()
            ->count()
            ->pluck('aggregate', 'date');
    }

    protected function getReferralsLast24Trend(): Collection
    {
        return Trend::query(Friend::query())
            ->between($this->startDate, $this->endDate)
            ->perDay()
            ->count()
            ->pluck('aggregate', 'date');
    }

    protected function getLoginsLast24Count(): int
    {
        return Login::whereDate('last_logged_at', '>=', today()->toDateString())->count();
    }
}
