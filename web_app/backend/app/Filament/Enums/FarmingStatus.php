<?php

namespace App\Filament\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum FarmingStatus: string implements HasColor, HasIcon, HasLabel
{
    case NOT_STARTED = 'NOT_STARTED';

    case STARTED = 'STARTED';

    case READY_FOR_CLAIM = 'READY_FOR_CLAIM';

    public function getLabel(): string
    {
        return match ($this) {
            self::NOT_STARTED => 'Not started',
            self::STARTED => 'Started',
            self::READY_FOR_CLAIM => 'Ready for claim',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::NOT_STARTED => 'info',
            self::STARTED => 'warning',
            self::READY_FOR_CLAIM => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::NOT_STARTED => 'heroicon-m-sparkles',
            self::STARTED => 'heroicon-m-clock',
            self::READY_FOR_CLAIM => 'heroicon-m-check-badge',
        };
    }
}
