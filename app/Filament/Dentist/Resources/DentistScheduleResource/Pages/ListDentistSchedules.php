<?php

namespace App\Filament\Dentist\Resources\DentistScheduleResource\Pages;

use App\Filament\Dentist\Resources\DentistScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Contracts\Support\Htmlable;

class ListDentistSchedules extends ListRecords
{
    protected static string $resource = DentistScheduleResource::class;

    public function getTitle(): string
    {
        return 'My Schedules';
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('New schedule')
                ->modalWidth('md'),
        ];
    }
}
