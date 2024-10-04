<?php

namespace App\Filament\Widgets\StatsOverviewWidget\Concerns;

use Filament\Support\Enums\IconPosition;
use Illuminate\Support\Carbon;

trait HasTrends
{
    protected function fillTrend(array $trend, string $dateFormat, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ? $startDate->copy() : Carbon::parse(array_key_first($trend));
        $endDate = $endDate ? $endDate->copy() : now();

        if (!$intervalFormat = $this->getIntervalFormat($dateFormat)) {
            return $trend;
        }

        return collect(
            iterator_to_array(
                new \DatePeriod(
                    $startDate,
                    new \DateInterval($intervalFormat),
                    $endDate,
                    \DatePeriod::INCLUDE_END_DATE
                )
            )
        )
            ->mapWithKeys(
                function (\DateTime $date) use ($trend, $dateFormat) {
                    $date = $date->format($dateFormat);
                    return [$date => $trend[$date] ?? 0];
                }
            )
            ->toArray();
    }

    protected function getTrendInfo(array $trend): array
    {
        $values = array_values($trend);

        if (count($values) < 2) {
            return [
                'description' => 'No data available for comparison',
                'icon' => 'heroicon-m-information-circle',
                'icon_position' => IconPosition::Before,
                'chart' => null,
                'color' => 'gray'
            ];
        }

        $percentDeltas = array_map(
            fn($current, $prev) => $prev !== 0 ? ($current - $prev) / $prev * 100 : ($current !== 0 ? $current * 100 : 0),
            array_slice($values, 1),
            array_slice($values, 0, -1)
        );

        $lastPercentDelta = round(end($percentDeltas), 2);

        $description =
            $lastPercentDelta > 0
            ? '+' . $lastPercentDelta . '% increase'
            : ($lastPercentDelta < 0 ? $lastPercentDelta . '% decrease' : $lastPercentDelta . '% stable');

        return [
            'description' => $description,
            'icon' => $lastPercentDelta > 0 ? 'heroicon-m-arrow-trending-up' : ($lastPercentDelta < 0 ? 'heroicon-m-arrow-trending-down' : null),
            'chart' => $values,
            'color' => $lastPercentDelta > 0 ? 'success' : ($lastPercentDelta < 0 ? 'danger' : 'info'),
        ];
    }

    protected function getIntervalFormat(string $dateFormat): ?string
    {
        return match ($dateFormat) {
            'Y-m-d' => 'P1D',
            'Y-m' => 'P1M',
            'Y' => 'P1Y',
            default => null
        };
    }
}
