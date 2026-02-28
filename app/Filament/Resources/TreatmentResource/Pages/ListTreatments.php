<?php

namespace App\Filament\Resources\TreatmentResource\Pages;

use Filament\Actions;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use pxlrbt\FilamentExcel\Columns\Column;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\TreatmentResource;
use pxlrbt\FilamentExcel\Exports\ExcelExport;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use pxlrbt\FilamentExcel\Actions\Pages\ExportAction;

class ListTreatments extends ListRecords
{
    protected static string $resource = TreatmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()
                ->label('Export Treatments')
                ->exports([
                    ExcelExport::make('table')
                        ->fromTable()
                        ->withColumns([
                            Column::make('name'),
                            Column::make('description'),
                            Column::make('category'),
                            Column::make('price')
                                ->getStateUsing(fn($record) => '₱' . number_format($record->price, 2)),
                            Column::make('unit'),
                            Column::make('status'),
                        ]),
                ]),
            CreateAction::make()
                ->modalWidth('3xl')
                ->successNotification(
                    Notification::make()
                        ->success()
                        ->title('New treatment created!')
                        ->body('The treatment has been created successfully.')
                )

        ];
    }
}
