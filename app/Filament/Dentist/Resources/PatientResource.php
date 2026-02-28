<?php

namespace App\Filament\Dentist\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Patient;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Grouping\Group as GroupingGroup;
use App\Filament\Dentist\Resources\PatientResource\Pages;
use App\Filament\Dentist\Resources\PatientResource\RelationManagers;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Clinic Operations';

    protected static ?string $recordTitleAttribute = 'patient_name';

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Gender' => $record->gender,
            'Age' => $record->age,
            'Phone' => $record->phone_no,
        ];
    }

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
                Split::make([
                    Stack::make([
                        TextColumn::make('patient_name')
                            ->searchable()
                            ->sortable()
                            ->extraAttributes(['class' => 'mb-2'])
                            ->color(fn($record) => $record->status === 'Active' ? 'primary' : 'danger')
                            ->weight(FontWeight::SemiBold),
                        TextColumn::make('gender')
                            ->color('gray')
                            ->icon('heroicon-m-user-circle')
                            ->formatStateUsing(function ($state, $record) {
                                $age = $record->age ?? null;

                                return $age
                                    ? "{$state} - {$age} years old"
                                    : $state;
                            }),
                        Split::make([
                            TextColumn::make('phone_no')
                                ->searchable()
                                ->color('gray')
                                ->icon('heroicon-m-phone'),
                        ]),
                        TextColumn::make('address')
                            ->searchable()
                            ->limit(70)
                            ->color('gray')
                            ->icon('heroicon-m-map-pin'),
                    ])
                ])
            ])
            ->contentGrid([
                'md' => 2,
                'xl' => 2,
            ])
            ->filters([
                SelectFilter::make('gender')
                    ->options([
                        'Male' => 'Male',
                        'Female' => 'Female',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'Active' => 'Active',
                        'Archived' => 'Archived',
                    ]),
            ])
            ->actions([
                // 
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->heading('Patients List')
            ->description('List of registered patients with their personal information and other details.')
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->groups([
                GroupingGroup::make('gender')
                    ->label('Gender')
                    ->collapsible(),
                GroupingGroup::make('status')
                    ->label('Status')
                    ->collapsible(),
            ]);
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
            'index' => Pages\ListPatients::route('/'),
            // 'create' => Pages\CreatePatient::route('/create'),
            // 'edit' => Pages\EditPatient::route('/{record}/edit'),
        ];
    }
}
