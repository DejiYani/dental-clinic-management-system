<?php

namespace App\Filament\Dentist\Resources\TreatmentRecordResource\Pages;

use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Dentist\Resources\TreatmentRecordResource;
use App\Filament\Dentist\Resources\TreatmentRecordResource\Widgets\TreatmentRecordStats;

class ListTreatmentRecords extends ListRecords
{
    protected static string $resource = TreatmentRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            TreatmentRecordStats::class
        ];
    }
}
