<?php

namespace App\Filament\Widgets\Concerns;

use Filament\Widgets\Concerns\InteractsWithPageFilters as InteractsWithFilamentPageFilters;
use Illuminate\Support\Carbon;

trait InteractsWithPageFilters
{
    use InteractsWithFilamentPageFilters;

    protected ?Carbon $startDate = null;

    protected ?Carbon $endDate = null;

    protected function initializeFilters(): void
    {
        $this->startDate =
            isset($this->filters['start_date'])
            ? $this->parseDate($this->filters['start_date'], 'Y-m-d')->startOfDay()
            : null;

        $this->endDate =
            isset($this->filters['end_date'])
            ? $this->parseDate($this->filters['end_date'], 'Y-m-d')->endOfDay()
            : null;
    }

    protected function parseDate(string $date, string $dateFormat = 'Y-m-d'): ?Carbon
    {
        return
            \DateTime::createFromFormat($dateFormat, $date)
            ? Carbon::parse($date)
            : null;
    }
}
