<?php

namespace App\Filament\Resources\TreatmentRecordResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;

class PrescriptionsRelationManager extends RelationManager
{
    protected static string $relationship = 'prescriptions';

    protected static ?string $icon = 'heroicon-o-document-text';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('medication_name')
                            ->columnSpan(6)
                            ->required()
                            ->placeholder('Amoxicillin'),
                        TextInput::make('dosage')
                            ->columnSpan(4)
                            ->placeholder('500mg')
                            ->required(),
                        TextInput::make('quantity')
                            ->placeholder('0')
                            ->numeric()
                            ->columnSpan(2)
                            ->minValue(1)
                            ->required(),
                        TextInput::make('frequency')
                            ->columnSpan(4)
                            ->placeholder('Twice a day')
                            ->required(),
                        TextInput::make('duration')
                            ->required()
                            ->placeholder('7 days')
                            ->columnSpan(3),
                        Select::make('dentist_id')
                            ->columnSpan(5)
                            ->relationship(
                                name: 'dentist',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn($query) =>
                                $query->whereHas('user', fn($q) => $q->where('status', 'Active'))
                            )
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->user->name)
                            ->placeholder('Select dentist')
                            ->label('Prescribed by'),
                        Textarea::make('instructions')
                            ->autosize()
                            ->rows(3)
                            ->columnSpanFull()
                            ->placeholder('Enter instructions'),

                    ])->columns(12)
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('medication_name')
            ->columns([
                TextColumn::make('medication_name'),
                TextColumn::make('dosage'),
                TextColumn::make('quantity'),
                TextColumn::make('frequency'),
                TextColumn::make('duration'),
                TextColumn::make('dentist.user.name')
                    ->label('Prescribed by'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Appointment deleted!')
                            ->body('The appointment has been deleted successfully.')
                    ),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->description('Added prescriptions of the related treatment record.');
    }
}
