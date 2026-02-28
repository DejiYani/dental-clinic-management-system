<?php

namespace App\Filament\Dentist\Resources\TreatmentRecordResource\RelationManagers;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;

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
                            ->columnSpan(6)
                            ->placeholder('Twice a day')
                            ->required(),
                        TextInput::make('duration')
                            ->required()
                            ->columnSpan(6)
                            ->placeholder('7 days'),
                        Hidden::make('dentist_id')
                            ->default(Auth::user()?->id),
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
                TextColumn::make('created_at')
                    ->since(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                ViewAction::make(),
                EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->description('Added prescriptions of the related treatment record.');
    }
}
