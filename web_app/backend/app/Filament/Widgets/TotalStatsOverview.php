<?php

namespace App\Filament\Widgets;

use App\Filament\Widgets\Concerns\InteractsWithPageFilters;
use App\Filament\Widgets\StatsOverviewWidget\Concerns\HasTrendSummary;
use App\Models\Friend;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class TotalStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters, HasTrendSummary;

    protected static ?int $sort = 1;

    protected static ?string $pollingInterval = '60s';

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        $this->initializeFilters();

        $this->startDate ??= Carbon::parse(User::min('created_at'))->startOfMonth();
        $this->endDate ??= today()->endOfMonth();

        $usersTrend = $this->getUsersTrend();
        $referralsTrend = $this->getReferralsTrend();

        $usersTrendSummary = $this->getTrendSummary($usersTrend);
        $referralsTrendSummary = $this->getTrendSummary($referralsTrend);

        return [
            Stat::make('Total Users', $usersTrend->sum())
                ->description($usersTrendSummary->get('description'))
                ->descriptionIcon($usersTrendSummary->get('icon'), $usersTrendSummary->get('iconPosition'))
                ->chart($usersTrendSummary->get('chart'))
                ->color($usersTrendSummary->get('color')),
            Stat::make('Total Referrals', $referralsTrend->sum())
                ->description($referralsTrendSummary->get('description'))
                ->descriptionIcon($referralsTrendSummary->get('icon'), $referralsTrendSummary->get('iconPosition'))
                ->chart($referralsTrendSummary->get('chart'))
                ->color($referralsTrendSummary->get('color')),
        ];
    }

    protected function getUsersTrend(): Collection
    {
        return Trend::query(User::query())
            ->between($this->startDate, $this->endDate)
            ->perMonth()
            ->count()
            ->pluck('aggregate', 'date');
    }

    protected function getReferralsTrend(): Collection
    {
        return Trend::query(Friend::query())
            ->between($this->startDate, $this->endDate)
            ->perMonth()
            ->count()
            ->pluck('aggregate', 'date');
    }
}
