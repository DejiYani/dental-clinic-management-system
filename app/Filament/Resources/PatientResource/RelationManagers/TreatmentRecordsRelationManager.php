<?php

namespace App\Filament\Resources\PatientResource\RelationManagers;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\DentistSchedule;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class TreatmentRecordsRelationManager extends RelationManager
{
    protected static string $relationship = 'treatment_records';

    protected static ?string $icon = 'heroicon-o-clipboard-document-check';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('treatment_record_no')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('treatment_record_no')
            ->columns([
                TextColumn::make('treatment_record_no')
                    ->label('Record no.'),
                TextColumn::make('dentist.user.name')
                    ->label('Dentist'),
                TextColumn::make('treatment_date')
                    ->date(),
                TextColumn::make('treatment_time')
                    ->badge()
                    ->label('Time')
                    ->placeholder('No time')
                    ->formatStateUsing(function ($state) {
                        $schedule = DentistSchedule::find($state);
                        if (!$schedule) return '-';

                        return Carbon::parse($schedule->start_time)->format('h:i A') .
                            ' - ' .
                            Carbon::parse($schedule->end_time)->format('h:i A');
                    })
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('day_of_week')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('grand_total')
                    ->money('PHP'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Pending' => 'info',
                        'On-going' => 'warning',
                        'Completed' => 'success',
                        'Cancelled' => 'danger',
                    }),
                TextColumn::make('created_by'),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A'),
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
                Action::make('view_treatment_record')
                    ->label('View full details')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn($record) => route('filament.admin.resources.treatment-records.view', [
                        'record' => $record->getKey(),
                    ]))
                    ->openUrlInNewTab()
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->description('List of patient`s treatment records history.')
            ->defaultPaginationPageOption(25);
    }
}
