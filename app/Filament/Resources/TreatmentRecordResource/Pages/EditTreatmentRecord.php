<?php

namespace App\Filament\Resources\TreatmentRecordResource\Pages;

use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use App\Filament\Resources\TreatmentRecordResource;

class EditTreatmentRecord extends EditRecord
{
    protected static string $resource = TreatmentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Treatment Record edited!')
            ->body('The changes has been saved successfully.');
    }

    public function getContentTabLabel(): ?string
    {
        return 'Record Information';
    }

    public function getContentTabIcon(): ?string
    {
        return 'heroicon-o-information-circle';
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }
}
