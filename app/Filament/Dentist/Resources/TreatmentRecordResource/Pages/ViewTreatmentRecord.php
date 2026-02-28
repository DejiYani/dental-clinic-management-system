<?php

namespace App\Filament\Dentist\Resources\TreatmentRecordResource\Pages;

use App\Filament\Dentist\Resources\TreatmentRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewTreatmentRecord extends ViewRecord
{
    protected static string $resource = TreatmentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\EditAction::make(),
        ];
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
