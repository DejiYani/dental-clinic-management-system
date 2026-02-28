<?php

namespace App\Filament\Resources\DentistScheduleResource\Pages;

use App\Filament\Resources\DentistScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDentistSchedules extends ListRecords
{
    protected static string $resource = DentistScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }
}
