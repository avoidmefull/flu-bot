<?php

namespace App\Filament\Widgets\StatsOverviewWidget\Concerns;

use Filament\Support\Enums\IconPosition;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

trait HasTrendSummary
{
    protected function getTrendSummary(Collection $trend): Collection
    {
        if ($trend->count() < 2) {
            return collect([
                'description' => 'No data available for comparison',
                'icon' => 'heroicon-m-information-circle',
                'iconPosition' => IconPosition::Before,
                'chart' => null,
                'color' => 'gray'
            ]);
        }

        $percentDeltas = array_map(
            fn($current, $prev) => $prev !== 0 ? ($current - $prev) / $prev * 100 : ($current !== 0 ? $current * 100 : 0),
            array_slice($trend->toArray(), 1),
            array_slice($trend->toArray(), 0, -1)
        );

        $lastPercentDelta = round(end($percentDeltas), 2);

        $description =
            $lastPercentDelta > 0
            ? '+' . $lastPercentDelta . '% increase'
            : ($lastPercentDelta < 0 ? $lastPercentDelta . '% decrease' : $lastPercentDelta . '% stable');

        return collect([
            'description' => $description,
            'icon' => $lastPercentDelta > 0 ? 'heroicon-m-arrow-trending-up' : ($lastPercentDelta < 0 ? 'heroicon-m-arrow-trending-down' : null),
            'iconPosition' => IconPosition::After,
            'chart' => $trend
                ->mapWithKeys(function (int $count, string $date) {

                    $dateFormat = match (1) {
                        preg_match('/^\d{4}\-\d{2}\-\d{2}$/', $date) => 'Y-m-d',
                        preg_match('/^\d{4}\-\d{2}$/', $date) => 'Y-m',
                        default => null
                    };

                    return [
                        $dateFormat
                        ? Carbon::createFromFormat($dateFormat, $date)
                            ->format(match ($dateFormat) {
                                'Y-m-d' => 'M d, Y',
                                'Y-m' => 'M, Y'
                            })
                        : $date => $count
                    ];
                })
                ->toArray(),
            'color' => $lastPercentDelta > 0 ? 'success' : ($lastPercentDelta < 0 ? 'danger' : 'info'),
        ]);
    }
}
