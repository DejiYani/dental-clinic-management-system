<?php

namespace App\Filament\Resources\PatientResource\Pages;

use Filament\Actions;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\PatientResource;

class ViewPatient extends ViewRecord
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->modalWidth('2xl')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Patient edited!')
                        ->body('The changes has been saved successfully.')
                ),
            DeleteAction::make()
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('Patient deleted!')
                        ->body('The patient has been deleted successfully.')
                ),
        ];
    }

    public function getContentTabLabel(): ?string
    {
        return 'Patient Information';
    }

    public function getContentTabIcon(): ?string
    {
        return 'heroicon-o-user-circle';
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }
}
