<?php

namespace App\Filament\Pages;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Get;
use Filament\Pages\Actions\ButtonAction;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Pages\Dashboard\Actions\FilterAction;
use Filament\Pages\Dashboard\Concerns\HasFiltersAction;
use Livewire\Component;

class Dashboard extends BaseDashboard
{
    use HasFiltersAction;

    protected function getHeaderActions(): array
    {
        return [
            FilterAction::make()
                ->form([
                    DatePicker::make('start_date')
                        ->maxDate(fn (Get $get) => $get('end_date') ?: now())
                        ->live(),
                    DatePicker::make('end_date')
                        ->minDate(fn (Get $get) => $get('start_date') ?: null)
                        ->maxDate(now())
                        ->live(),
                ])
                ->extraModalActions([
                    ButtonAction::make('filters.reset')
                        ->label('Reset')
                        ->action(function (Component $livewire) {
                            session()->remove($this->getFiltersSessionKey());
                            $livewire->filters = [];
                        })
                ])
        ];
    }
}
