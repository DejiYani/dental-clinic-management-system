<?php

namespace App\Filament\Dentist\Resources\PatientResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;
use App\Filament\Dentist\Resources\PatientResource;

class ListPatients extends ListRecords
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    public function getTabs(): array
    {
        return [
            'Active' => Tab::make()
                ->label('Active')
                ->badge(fn() => $this->getTableQuery()->where('status', 'Active')->count())
                ->query(fn($query) => $query->where('status', 'Active')),
            'Archived' => Tab::make()
                ->label('Archived')
                ->badge(fn() => $this->getTableQuery()->where('status', 'Archived')->count())
                ->query(fn($query) => $query->where('status', 'Archived')),
            null => Tab::make('All')
                ->badge(fn() => $this->getTableQuery()->count()),
        ];
    }
}
