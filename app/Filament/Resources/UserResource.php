<?php

namespace App\Filament\Resources;

use Filament\Forms;
use App\Models\User;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Forms\Components\Hidden;

use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\UserResource\RelationManagers;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationGroup = 'Systems Management';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->placeholder('Enter name'),
                TextInput::make('email')
                    ->placeholder('Enter email')
                    ->required(),
                TextInput::make('password')
                    ->password()
                    ->placeholder('Enter password')
                    ->revealable()
                    ->required()
                    ->same('password_confirmation') // compare with the confirm field
                    ->dehydrateStateUsing(fn($state) => !empty($state) ? bcrypt($state) : null)
                    ->dehydrated(fn($state) => filled($state)) // only hash when provided
                    ->label('Password'),
                TextInput::make('password_confirmation')
                    ->password()
                    ->placeholder('Confirm password')
                    ->revealable()
                    ->same('password')     // compare with the password field
                    ->requiredWith('password')
                    ->label('Confirm Password')
                    ->dehydrated(false),
                Hidden::make('role')
                    ->default('Admin')

            ])->columns(1);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('email'),
                TextColumn::make('role'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Active' => 'info',
                        'Deactivated' => 'danger',
                    }),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                ActionGroup::make([
                    Action::make('markDeactivated')
                        ->label('Deactivate')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update(['status' => 'Deactivated']);
                            Notification::make()
                                ->success()
                                ->title('User deactivated!')
                                ->body('The user has been deactivated successfully.')
                                ->send();
                        })
                        ->visible(fn($record) => $record->status !== 'Deactivated'),
                    Action::make('markActive')
                        ->label('Activate')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update(['status' => 'Active']);
                            Notification::make()
                                ->success()
                                ->title('User activated!')
                                ->body('The user has been activated successfully.')
                                ->send();
                        })
                        ->visible(fn($record) => $record->status !== 'Active'),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->heading('Users List')
            ->defaultSort('created_at', 'desc')
            ->description('View user information here.');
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
            'index' => Pages\ListUsers::route('/'),
            // 'create' => Pages\CreateUser::route('/create'),
            // 'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
