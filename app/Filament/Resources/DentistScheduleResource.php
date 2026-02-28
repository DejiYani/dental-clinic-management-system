<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\DentistSchedule;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\DentistScheduleResource\Pages;
use App\Filament\Resources\DentistScheduleResource\RelationManagers;
use Filament\Tables\Grouping\Group;

class DentistScheduleResource extends Resource
{
    protected static ?string $model = DentistSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationGroup = 'Clinic Operations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->searchable()
                    ->label('Name'),
                TextColumn::make('day_of_week'),
                TextColumn::make('start_time')
                    ->badge()
                    ->time('h:i A'),
                TextColumn::make('end_time')
                    ->badge()
                    ->time('h:i A'),
            ])
            ->filters([
                SelectFilter::make('day_of_week')
                    ->options([
                        'Monday' => 'Monday',
                        'Tuesday' => 'Tuesday',
                        'Wednesday' => 'Wednesday',
                        'Thursday' => 'Thursday',
                        'Friday' => 'Friday',
                        'Saturday' => 'Saturday',
                        'Sunday' => 'Sunday',
                    ])
                    ->multiple(),

            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(function ($query) {
                $query->whereHas('user', function ($q) {
                    $q->where('status', 'Active');
                });
            })
            ->striped()
            ->recordUrl(null)
            ->heading('Dentist Schedules List')
            ->description('List of dentists with their weekly available schedules.')
            ->groups([
                Group::make('dentist.user.name')
                    ->label('Dentist')
                    ->collapsible(),
            ])
        ;
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDentistSchedules::route('/'),
            'create' => Pages\CreateDentistSchedule::route('/create'),
            'edit' => Pages\EditDentistSchedule::route('/{record}/edit'),
        ];
    }
}
