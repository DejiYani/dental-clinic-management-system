<?php

namespace App\Filament\Dentist\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Dentist;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\DentistSchedule;
use Filament\Resources\Resource;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TimePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Dentist\Resources\DentistScheduleResource\Pages;
use App\Filament\Dentist\Resources\DentistScheduleResource\RelationManagers;
use Filament\Forms\Components\Section;
use Filament\Tables\Actions\DeleteAction;

class DentistScheduleResource extends Resource
{
    protected static ?string $model = DentistSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'My Schedules';

    protected static ?string $breadcrumb = 'My Schedules';

    protected static ?string $navigationGroup = 'Clinic Operations';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('user_id', auth()->id())->count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        Hidden::make('user_id')
                            ->default(fn() => auth()->id()),
                        Hidden::make('dentist_id')
                            ->default(fn() => Dentist::where('user_id', auth()->id())->value('id')),
                        Select::make('day_of_week')
                            ->required()
                            ->placeholder('Select day of week')
                            ->options([
                                'Monday' => 'Monday',
                                'Tuesday' => 'Tuesday',
                                'Wednesday' => 'Wednesday',
                                'Thursday' => 'Thursday',
                                'Friday' => 'Friday',
                                'Saturday' => 'Saturday',
                                'Sunday' => 'Sunday',
                            ]),
                        TimePicker::make('start_time')
                            ->required()
                            ->withoutSeconds(),
                        TimePicker::make('end_time')
                            ->required()
                            ->withoutSeconds(),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('day_of_week'),
                TextColumn::make('start_time')
                    ->badge()
                    ->time('h:i A'),
                TextColumn::make('end_time')
                    ->badge()
                    ->time('h:i A'),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A')
            ])
            ->filters([
                //
            ])
            ->actions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('dentist_id', auth()->user()->dentist->id);
            })
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->heading('Schedules List')
            ->description('List of available schedules with days and timeslots.');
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
            // 'create' => Pages\CreateDentistSchedule::route('/create'),
            // 'edit' => Pages\EditDentistSchedule::route('/{record}/edit'),
        ];
    }
}
