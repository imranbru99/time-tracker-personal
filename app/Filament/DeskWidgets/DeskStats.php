<?php

namespace App\Filament\DeskWidgets;

use App\Models\PersonalHour;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Hours', (string) PersonalHour::query()->count())
                ->description('Hourmine records')
                ->color('primary'),
        ];
    }
}
