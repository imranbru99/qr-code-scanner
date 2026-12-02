<?php

namespace App\Filament\DeskWidgets;

use App\Models\QrScan;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Scans', (string) QrScan::query()->count())
                ->description('Scanlink records')
                ->color('primary'),
        ];
    }
}
