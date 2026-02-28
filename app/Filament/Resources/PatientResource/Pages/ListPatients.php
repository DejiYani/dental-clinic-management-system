<?php

namespace App\Filament\Resources\PatientResource\Pages;

use Filament\Actions;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use pxlrbt\FilamentExcel\Columns\Column;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\PatientResource;
use Filament\Resources\Pages\ListRecords\Tab;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;

class ListPatients extends ListRecords
{
    protected static string $resource = PatientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->label('Export Patients')
                ->exports([
                    ExcelExport::make('table')
                        ->askForFilename()
                        ->fromTable()
                        ->withColumns([
                            Column::make('patient_name'),
                            Column::make('gender'),
                            Column::make('age'),
                            Column::make('phone_no'),
                            Column::make('email'),
                            Column::make('address'),
                            Column::make('status'),
                            Column::make('registered_by'),
                            Column::make('created_at')
                                ->getStateUsing(fn($record) => $record->created_at
                                    ? $record->created_at->format('M d, Y h:i A')
                                    : null),
                        ]),
                ]),
            CreateAction::make()
                ->modalWidth('2xl')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('New patient created!')
                        ->body('The patient has been registered successfully.')
                )
        ];
    }

    public function getTabs(): array
    {
        return [
            'Active' => Tab::make()
                ->label('Active')
                ->badge(fn() => $this->getTableQuery()->where('status', 'Active')->count())
                ->query(fn($query) => $query->where('status', 'Active')),
            'Archived' => Tab::make()
                ->label('Archived')
                ->badge(fn() => $this->getTableQuery()->where('status', 'Archived')->count())
                ->query(fn($query) => $query->where('status', 'Archived')),
            null => Tab::make('All')
                ->badge(fn() => $this->getTableQuery()->count()),
        ];
    }
}
