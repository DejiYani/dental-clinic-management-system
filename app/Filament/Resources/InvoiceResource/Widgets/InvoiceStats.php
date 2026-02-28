<?php

namespace App\Filament\Resources\InvoiceResource\Widgets;

use App\Models\Invoice;
use Illuminate\Support\Number;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class InvoiceStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make(
                'Daily Revenue',
                Number::currency(
                    Invoice::query()
                        ->whereDate('payment_date', today())
                        ->sum('grand_total'),
                    'PHP'
                )
            )
                ->description('Total revenue today')
                ->descriptionIcon('heroicon-o-banknotes', IconPosition::Before)
                ->descriptionColor('primary'),
            Stat::make(
                'Monthly Revenue',
                Number::currency(
                    Invoice::query()
                        ->whereYear('payment_date', now()->year)
                        ->whereMonth('payment_date', now()->month)
                        ->sum('grand_total'),
                    'PHP'
                )
            )
                ->description('Revenue accumulated this month')
                ->descriptionIcon('heroicon-o-calendar-days', IconPosition::Before)
                ->descriptionColor('primary'),
            Stat::make(
                'Cumulative Revenue',
                Number::currency(
                    Invoice::query()
                        ->sum('grand_total'),
                    'PHP'
                )
            )
                ->description('All-time total revenue')
                ->descriptionIcon('heroicon-o-chart-bar', IconPosition::Before)
                ->descriptionColor('primary'),
        ];
    }
}
