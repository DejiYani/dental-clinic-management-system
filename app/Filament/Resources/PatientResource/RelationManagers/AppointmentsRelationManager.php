<?php

namespace App\Filament\Resources\PatientResource\RelationManagers;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\DentistSchedule;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class AppointmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'appointments';

    protected static ?string $title = 'Appointment History';

    protected static ?string $icon = 'heroicon-o-calendar-days';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('appointment_date')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('appointment_date')
            ->columns([
                TextColumn::make('appointment_date')
                    ->date(),
                TextColumn::make('time')
                    ->badge()
                    ->placeholder('No time')
                    ->formatStateUsing(function ($state) {
                        $schedule = DentistSchedule::find($state);
                        if (!$schedule) return '-';

                        return Carbon::parse($schedule->start_time)->format('h:i A') .
                            ' - ' .
                            Carbon::parse($schedule->end_time)->format('h:i A');
                    }),
                TextColumn::make('appointment_type'),
                TextColumn::make('dentist.user.name')
                    ->placeholder('No dentist')
                    ->label('Dentist'),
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
                    ->dateTime('M d, Y h:i A'),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('cancelled_by')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('cancelled_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->description('List of patient`s appointment history.')
            ->defaultPaginationPageOption(25);
    }
}
