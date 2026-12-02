<?php

namespace App\Filament\DeskWidgets;

use App\Models\InvoiceStencil;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Templates', (string) InvoiceStencil::query()->count())
                ->description('Invoicestencil records')
                ->color('primary'),
        ];
    }
}
