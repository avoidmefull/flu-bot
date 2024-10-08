<?php

namespace App\Filament\Pages;

use Filament\Actions\Action;
use Filament\Forms;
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
                    Forms\Components\DatePicker::make('start_date')
                        ->maxDate(fn(Forms\Get $get) => $get('end_date') ?: now())
                        ->live(),
                    Forms\Components\DatePicker::make('end_date')
                        ->minDate(fn(Forms\Get $get) => $get('start_date') ?: null)
                        ->maxDate(now())
                        ->live(),
                ])
                ->extraModalActions([
                    ButtonAction::make('reset')
                        ->label('Reset')
                        ->action(function (Action $action, Component $livewire) {
                            session()->remove($this->getFiltersSessionKey());
                            $livewire->filters = [];
                            $action->cancelParentActions();
                        })
                ])
        ];
    }
}
