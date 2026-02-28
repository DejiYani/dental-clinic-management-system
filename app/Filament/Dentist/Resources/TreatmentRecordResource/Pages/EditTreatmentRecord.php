<?php

namespace App\Filament\Dentist\Resources\TreatmentRecordResource\Pages;

use App\Filament\Dentist\Resources\TreatmentRecordResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTreatmentRecord extends EditRecord
{
    protected static string $resource = TreatmentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }
}
