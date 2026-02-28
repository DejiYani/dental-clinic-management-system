<?php

namespace App\Filament\Resources\DentistScheduleResource\Pages;

use App\Filament\Resources\DentistScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDentistSchedule extends EditRecord
{
    protected static string $resource = DentistScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
