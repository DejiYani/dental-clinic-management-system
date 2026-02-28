<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DentistResource\Pages;
use App\Filament\Resources\DentistResource\RelationManagers;
use App\Models\Dentist;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DentistResource extends Resource
{
    protected static ?string $model = Dentist::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Clinic Operations';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::whereHas('user', function ($query) {
            $query->where('status', 'Active');
        })->count();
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
                TextColumn::make('user.name')
                    ->searchable()
                    ->label('Name'),
                TextColumn::make('phone_no')
                    ->placeholder('No phone no.')
                    ->label('Phone no.'),
                TextColumn::make('user.email')
                    ->label('Email'),
                TextColumn::make('license_no')
                    ->label('License no.')
                    ->placeholder('No license no.'),
                TextColumn::make('specialty')
                    ->placeholder('No specialty'),
                TextColumn::make('address')
                    ->placeholder('No address')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->sortable()
                    ->label('Date registered')
                    ->dateTime('M d, Y h:i A'),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true)
            ])
            ->filters([
                //
            ])
            ->actions([
                //
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            // ->modifyQueryUsing(function ($query) {
            //     $query->whereHas('user', function ($q) {
            //         $q->where('status', 'Active');
            //     });
            // })
            ->striped()
            ->heading('Dentists List')
            ->description('List of dentists with their relevant information.');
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
            'index' => Pages\ListDentists::route('/'),
            // 'create' => Pages\CreateDentist::route('/create'),
            // 'edit' => Pages\EditDentist::route('/{record}/edit'),
        ];
    }
}
