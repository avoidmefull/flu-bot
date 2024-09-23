<?php

namespace App\Traits;
use Illuminate\Support\Carbon;

trait HasStatTrend
{
    protected function fillTrendWithDates(array $trend, string $dateFormat, ?Carbon $startDate = null, ?Carbon $endDate = null): array
    {
        $startDate = $startDate ? $startDate->copy() : Carbon::parse(array_key_first($trend));
        $endDate = $endDate ? $endDate->copy() : now();

        $step = match ($dateFormat) {
            'Y-m-d' => 'addDay',
            'Y-m' => 'addMonth',
            'Y' => 'addYear',
            default => null
        };

        if (!$step) {
            return $trend;
        }

        $filledTrend = [];

        while ($startDate <= $endDate) {

            $date = $startDate->format($dateFormat);

            $filledTrend[$date] = $trend[$date] ?? 0;

            $startDate->{$step}();
        }

        return $filledTrend;
    }

    protected function getTrendInfo(array $trend): array
    {
        $values = array_values($trend);

        if (count($values) < 2) {
            return [
                'description' => 'No data available for comparison',
                'icon' => null,
                'chart' => null,
                'color' => 'gray'
            ];
        }

        $percentDeltas = array_map(
            fn($current, $prev) => ($prev !== 0) ? (($current - $prev) / $prev) * 100 : (($current !== 0) ? $current * 100 : 0),
            array_slice($values, 1),
            array_slice($values, 0, -1)
        );

        $lastPercentDelta = round(end($percentDeltas), 2);

        if ($lastPercentDelta > 0) {
            return [
                'description' => '+' . $lastPercentDelta . '% increase',
                'icon' => 'heroicon-m-arrow-trending-up',
                'chart' => $values,
                'color' => 'success'
            ];
        }

        if ($lastPercentDelta < 0) {
            return [
                'description' => $lastPercentDelta . '% decrease',
                'icon' => 'heroicon-m-arrow-trending-down',
                'chart' => $values,
                'color' => 'danger'
            ];
        }

        return [
            'description' => $lastPercentDelta . '% stable',
            'icon' => null,
            'chart' => $values,
            'color' => 'info'
        ];
    }
}
