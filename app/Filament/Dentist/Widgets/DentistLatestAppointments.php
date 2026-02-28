<?php

namespace App\Filament\Dentist\Widgets;

use Carbon\Carbon;
use Filament\Tables;
use Filament\Tables\Table;
use App\Models\DentistSchedule;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Filament\Dentist\Resources\AppointmentResource;

class DentistLatestAppointments extends BaseWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 4;

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('patient.patient_name'),
                TextColumn::make('appointment_date')
                    ->date(),
                TextColumn::make('day_of_week'),
                TextColumn::make('appointment_type'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Confirmed' => 'info',
                        'Completed' => 'success',
                        'Cancelled' => 'danger',
                    }),
                TextColumn::make('created_by'),
                TextColumn::make('created_at')
                    ->label('Created since')
                    ->since()
            ])
            ->query(AppointmentResource::getEloquentQuery())
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('dentist_id', auth()->user()->dentist->id);
            })
            ->recordUrl(null)
            ->heading('Appointments List')
            ->description('List of appointments with their other relevant details.')
            ->striped()
            ->defaultPaginationPageOption(5)
            ->defaultSort('created_at', 'desc')
        ;
    }
}
