<?php

namespace App\Filament\Widgets;

use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\DentistSchedule;
use Filament\Tables\Columns\TextColumn;
use App\Filament\Resources\AppointmentResource;
use Filament\Widgets\TableWidget as BaseWidget;

class LatestAppointments extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        return $table
            ->query(AppointmentResource::getEloquentQuery())
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc')
            ->description('Recently created appointments.')
            ->columns([
                TextColumn::make('patient.patient_name'),
                TextColumn::make('appointment_date')
                    ->date(),
                TextColumn::make('day_of_week'),
                TextColumn::make('appointment_type'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Pending' => 'info',
                        'Confirmed' => 'info',
                        'Completed' => 'success',
                        'Cancelled' => 'danger',
                    }),
                TextColumn::make('created_by'),
                TextColumn::make('created_at')
                    ->label('Created since')
                    ->since()

            ]);
    }
}
