<?php

namespace App\Filament\Resources\UserResource\Pages;

use Filament\Actions;
use App\Filament\Resources\UserResource;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Resources\Pages\ListRecords\Tab;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->slideOver()
                ->label('Create new admin')
                ->modalWidth('md')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('New admin created!')
                        ->body('The account has been created successfully.')
                ),
        ];
    }

    public function getTabs(): array
    {
        return [
            'Active' => Tab::make()
                ->label('Active')
                ->badge(fn() => $this->getTableQuery()->where('status', 'Active')->count())
                ->query(fn($query) => $query->where('status', 'Active')),
            'Deactivated' => Tab::make()
                ->label('Deactivated')
                ->badge(fn() => $this->getTableQuery()->where('status', 'Deactivated')->count())
                ->query(fn($query) => $query->where('status', 'Deactivated')),
            null => Tab::make('All')
                ->badge(fn() => $this->getTableQuery()->count()),

        ];
    }
}
