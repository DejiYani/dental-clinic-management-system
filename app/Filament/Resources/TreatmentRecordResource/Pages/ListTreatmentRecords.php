<?php

namespace App\Filament\Resources\TreatmentRecordResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use App\Filament\Resources\TreatmentRecordResource;
use App\Filament\Resources\TreatmentRecordResource\Widgets\TreatmentRecordStats;

class ListTreatmentRecords extends ListRecords
{
    protected static string $resource = TreatmentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TreatmentRecordStats::class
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
                        ->whereDate('treatment_date', Today())
                        ->count()
                )
                ->query(
                    fn($query) => $query
                        ->whereDate('treatment_date', today())
                ),
            'This week' => Tab::make()
                ->label('This week')
                ->badge(
                    fn() => $this->getTableQuery()
                        ->whereBetween('treatment_date', [
                            now()->startOfWeek(),
                            now()->endOfWeek(),
                        ])->count()
                )
                ->query(fn($query) => $query->whereBetween('treatment_date', [
                    now()->startOfWeek(),
                    now()->endOfWeek(),
                ])),
            'This month' => Tab::make()
                ->label('This month')
                ->badge(
                    fn() => $this->getTableQuery()
                        ->whereBetween('treatment_date', [
                            now()->startOfMonth(),
                            now()->endOfMonth(),
                        ])->count()
                )
                ->query(fn($query) => $query->whereBetween('treatment_date', [
                    now()->startOfMonth(),
                    now()->endOfMonth(),
                ])),
            'Missed' => Tab::make()
                ->label('Missed')
                ->badge(
                    fn() => $this->getTableQuery()
                        ->whereDate('treatment_date', '<', today())
                        ->whereNotIn('status', ['Completed', 'Cancelled'])
                        ->count()
                )
                ->query(
                    fn($query) => $query
                        ->whereDate('treatment_date', '<', today())
                        ->whereNotIn('status', ['Completed', 'Cancelled'])
                ),

        ];
    }

    // public function getTabs(): array
    // {
    //     return [
    //         null => Tab::make('All')
    //             ->badge(fn() => $this->getTableQuery()->count()),
    //         'Pending' => Tab::make()
    //             ->label('Pending')
    //             ->badge(fn() => $this->getTableQuery()->where('status', 'Pending')->count())
    //             ->query(fn($query) => $query->where('status', 'Pending')),
    //         'On-going' => Tab::make()
    //             ->label('On-going')
    //             ->badge(fn() => $this->getTableQuery()->where('status', 'On-going')->count())
    //             ->query(fn($query) => $query->where('status', 'On-going')),
    //         'Completed' => Tab::make()
    //             ->label('Completed')
    //             ->badge(fn() => $this->getTableQuery()->where('status', 'Completed')->count())
    //             ->query(fn($query) => $query->where('status', 'Completed')),
    //         'Cancelled' => Tab::make()
    //             ->label('Cancelled')
    //             ->badge(fn() => $this->getTableQuery()->where('status', 'Cancelled')->count())
    //             ->query(fn($query) => $query->where('status', 'Cancelled'))
    //     ];
    // }
}
