<?php

namespace App\Filament\Resources\TreatmentRecordResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Actions\CreateAction;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvoicesRelationManager extends RelationManager
{
    protected static string $relationship = 'invoices';

    protected static ?string $icon = 'heroicon-o-document-currency-dollar';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                // TextInput::make('invoice_no')
                //     ->required()
                //     ->maxLength(255),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('invoice_no')
            ->columns([
                TextColumn::make('invoice_no')
                    ->label('Invoice no.'),
                TextColumn::make('grand_total')
                    ->money('PHP'),
                TextColumn::make('payment_amount')
                    ->label('Paid amount')
                    ->money('PHP'),
                TextColumn::make('discount')
                    ->suffix('%')
                    ->default('0'),
                TextColumn::make('payment_method')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Cash' => 'primary',
                        'G-Cash' => 'info',
                        'Credit Card' => 'danger',
                    }),
                TextColumn::make('payment_date')
                    ->date(),
                TextColumn::make('processed_by'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                // CreateAction::make(),
            ])
            ->actions([
                // Tables\Actions\EditAction::make(),
                DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->striped()
            ->description('Invoice of the related treatment record.')
            ->defaultPaginationPageOption(25);
    }
}
