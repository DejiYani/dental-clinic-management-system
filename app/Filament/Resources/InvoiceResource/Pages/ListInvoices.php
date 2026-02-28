<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\InvoiceResource;
use Filament\Resources\Pages\ListRecords\Tab;
use App\Filament\Resources\InvoiceResource\Widgets\InvoiceStats;

class ListInvoices extends ListRecords
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            InvoiceStats::class
        ];
    }

    public function getTabs(): array
    {
        return [
            null => Tab::make('All')
                ->badge(fn() => $this->getTableQuery()->count()),
            'This day' => Tab::make()
                ->label('Today')
                ->badge(
                    fn() => $this->getTableQuery()
                        ->whereDate('payment_date', Today())
                        ->count()
                )
                ->query(
                    fn($query) => $query
                        ->whereDate('payment_date', today())
                ),
            'This week' => Tab::make()
                ->label('This week')
                ->badge(
                    fn() => $this->getTableQuery()
                        ->whereBetween('payment_date', [
                            now()->startOfWeek(),
                            now()->endOfWeek(),
                        ])->count()
                )
                ->query(fn($query) => $query->whereBetween('payment_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek(),
                ])),
            'This month' => Tab::make()
                ->label('This month')
                ->badge(
                    fn() => $this->getTableQuery()
                        ->whereBetween('payment_date', [
                            now()->startOfMonth(),
                            now()->endOfMonth(),
                        ])->count()
                )
                ->query(fn($query) => $query->whereBetween('payment_date', [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ])),

        ];
    }
}
