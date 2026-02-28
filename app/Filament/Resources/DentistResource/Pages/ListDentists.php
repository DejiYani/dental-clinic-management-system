<?php

namespace App\Filament\Resources\DentistResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\DentistResource;
use Filament\Resources\Pages\ListRecords\Tab;

class ListDentists extends ListRecords
{
    protected static string $resource = DentistResource::class;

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
                ->badge(fn() => $this->getTableQuery()
                    ->whereHas('user', fn($q) => $q->where('status', 'Active'))
                    ->count())
                ->query(fn($query) => $query
                    ->whereHas('user', fn($q) => $q->where('status', 'Active'))),

            'Deactivated' => Tab::make()
                ->label('Deactivated')
                ->badge(fn() => $this->getTableQuery()
                    ->whereHas('user', fn($q) => $q->where('status', 'Deactivated'))
                    ->count())
                ->query(fn($query) => $query
                    ->whereHas('user', fn($q) => $q->where('status', 'Deactivated'))),

            null => Tab::make('All')
                ->badge(fn() => $this->getTableQuery()->count()),
        ];
    }
}
