<?php

namespace App\Filament\Dentist\Resources\AppointmentResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use App\Filament\Dentist\Resources\AppointmentResource;

class ListAppointments extends ListRecords
{
    protected static string $resource = AppointmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getTitle(): string
    {
        return 'My Appointments';
    }

    // public function getTabs(): array
    // {
    //     return [
    //         null => Tab::make('All')
    //             ->badge(fn() => $this->getTableQuery()->count()),
    //         'This day' => Tab::make()
    //             ->label('Today')
    //             ->badge(
    //                 fn() => $this->getTableQuery()
    //                     ->whereDate('appointment_date', Today())
    //                     ->count()
    //             )
    //             ->query(
    //                 fn($query) => $query
    //                     ->whereDate('appointment_date', today())
    //             ),
    //         'This week' => Tab::make()
    //             ->label('This week')
    //             ->badge(
    //                 fn() => $this->getTableQuery()
    //                     ->whereBetween('appointment_date', [
    //                         now()->startOfWeek(),
    //                         now()->endOfWeek(),
    //                     ])->count()
    //             )
    //             ->query(fn($query) => $query->whereBetween('appointment_date', [
    //                 now()->startOfWeek(),
    //                 now()->endOfWeek(),
    //             ])),
    //         'This month' => Tab::make()
    //             ->label('This month')
    //             ->badge(
    //                 fn() => $this->getTableQuery()
    //                     ->whereBetween('appointment_date', [
    //                         now()->startOfMonth(),
    //                         now()->endOfMonth(),
    //                     ])->count()
    //             )
    //             ->query(fn($query) => $query->whereBetween('appointment_date', [
    //                 now()->startOfMonth(),
    //                 now()->endOfMonth(),
    //             ])),
    //         'Missed' => Tab::make()
    //             ->label('Missed')
    //             ->badge(
    //                 fn() => $this->getTableQuery()
    //                     ->whereDate('appointment_date', '<', today())
    //                     ->whereNotIn('status', ['Completed', 'Cancelled'])
    //                     ->count()
    //             )
    //             ->query(
    //                 fn($query) => $query
    //                     ->whereDate('appointment_date', '<', today())
    //                     ->whereNotIn('status', ['Completed', 'Cancelled'])
    //             ),

    //     ];
    // }
}
