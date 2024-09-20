<?php

namespace App\Filament\Widgets;

use App\Models\Friend;
use App\Traits\HasStatTrend;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;

class ReferralStatsOverview extends BaseWidget
{
    use InteractsWithPageFilters, HasStatTrend;

    protected static ?int $sort = 2;

    protected ?Carbon $startDate = null;
    protected ?Carbon $endDate = null;

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        $this->initializeFilterDates();

        $referralsTrend = $this->getReferralsTrend();
        $referralsLast24Trend = $this->getReferralsLast24Trend();

        $referralsCount = array_sum($referralsTrend);
        $referralsLast24Count = end($referralsLast24Trend);

        $referralsTrendInfo = $this->getTrendInfo($referralsTrend);
        $referralsLast24TrendInfo = $this->getTrendInfo($referralsLast24Trend);

        return [
            Stat::make('Total Referrals', $referralsCount)
                ->description($referralsTrendInfo['description'])
                ->descriptionIcon($referralsTrendInfo['icon'])
                ->chart($referralsTrendInfo['chart'])
                ->color($referralsTrendInfo['color']),

            Stat::make('Referrals Last 24 Hours', $referralsLast24Count)
                ->description($referralsLast24TrendInfo['description'])
                ->descriptionIcon($referralsLast24TrendInfo['icon'])
                ->chart($referralsLast24TrendInfo['chart'])
                ->color($referralsLast24TrendInfo['color'])
        ];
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
            ? $this->fillTrendWithDates($trend, 'Y-m', $this->startDate, $this->endDate)
            : [now()->format('Y-m') => 0];
    }

    protected function getReferralsLast24Trend(): array
    {
        $endDate = $this->endDate ? $this->endDate->copy() : now();
        $startDate = $endDate->copy()->subMonth();

        if ($this->startDate) {
            $startDate = $startDate->max($this->startDate->copy());
        }

        $trend = Friend::selectRaw('COUNT(*) as count, DATE(created_at) as date')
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
