<?php

namespace App\Filament\DeskWidgets;

use App\Models\RepeatInvoice;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Recurring', (string) RepeatInvoice::query()->count())
                ->description('Repeatbill records')
                ->color('primary'),
        ];
    }
}
