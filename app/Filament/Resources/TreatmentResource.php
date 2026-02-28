<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use App\Models\Treatment;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ToggleButtons;
use App\Filament\Resources\TreatmentResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TreatmentResource\RelationManagers;
use Filament\Tables\Grouping\Group as GroupingGroup;

class TreatmentResource extends Resource
{
    protected static ?string $model = Treatment::class;

    protected static ?string $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationGroup = 'Systems Management';

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?int $navigationSort = 0;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Price' => '₱' . number_format($record->price, 2),
            'Category' => $record->category,
        ];
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('name')
                            ->placeholder('Enter name of treatment')
                            ->required()
                            ->columnSpan(6),
                        Select::make('category')
                            ->columnSpan(4)
                            ->placeholder('Select category')
                            ->required()
                            ->options([
                                'Cosmetic' => 'Cosmetic',
                                'Diagnostic' => 'Diagnostic',
                                'Endodontic' => 'Endodontic',
                                'Oral Surgery' => 'Oral Surgery',
                                'Orthodontic' => 'Orthodontic',
                                'Periodontic' => 'Periodontic',
                                'Preventive' => 'Preventive',
                                'Prosthodontic' => 'Prosthodontic',
                                'Restorative' => 'Restorative',
                                'Surgical' => 'Surgical',
                            ]),
                        Textarea::make('description')
                            ->autosize()
                            ->placeholder('Description about the treatment...')
                            ->columnSpanFull()
                            ->rows(3),
                        TextInput::make('price')
                            ->placeholder('0.00')
                            ->required()
                            ->columnSpan(5)
                            ->numeric()
                            ->prefix('PHP'),
                        Select::make('unit')
                            ->required()
                            ->columnSpan(5)
                            ->options([
                                'Flat rate' => 'Flat rate',
                                'Package' => 'Package',
                                'Per session' => 'Per session',
                                'Per tooth' => 'Per tooth',
                                'Per quadrant' => 'Per quadrant',
                                'Per unit' => 'Per unit',
                                'Per crown' => 'Per crown',
                                'Per filling' => 'Per filling',
                                'Per denture' => 'Per denture',
                                'Per X-ray' => 'Per X-ray',
                                'Per extraction' => 'Per extraction',
                            ]),
                        ToggleButtons::make('status')
                            ->columnSpanFull()
                            ->required()
                            ->options([
                                'Available'  => 'Available',
                                'Unavailable'  => 'Unavailable',
                            ])
                            ->colors([
                                'Available'  => 'info',
                                'Unavailable'  => 'danger',
                            ])
                            ->default('Available')
                            ->inline()

                    ])->columns(10)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->tooltip(fn($record) => $record->description)
                    ->sortable()
                    ->searchable(),
                TextColumn::make('category')
                    ->sortable(),
                TextColumn::make('price')
                    ->sortable()
                    ->searchable()
                    ->money('PHP'),
                TextColumn::make('unit'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Available' => 'info',
                        'Unavailable' => 'danger',
                    }),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('category')
                    ->label('Category')
                    ->options(
                        Treatment::query()
                            ->orderByDesc('category')
                            ->pluck('category', 'category')
                            ->toArray()
                    ),
                SelectFilter::make('unit')
                    ->options(
                        Treatment::query()
                            ->orderByDesc('unit')
                            ->pluck('unit', 'unit')
                            ->toArray()
                    ),
                SelectFilter::make('status')
                    ->options([
                        'Available' => 'Available',
                        'Unavailable' => 'Unavailable'
                    ]),
            ])
            ->actions([
                EditAction::make()
                    ->modalWidth('2xl')
                    ->successNotification(
                        Notification::make()
                            ->success()
                            ->title('Treatment edited!')
                            ->body('The changes has been saved successfully.')
                    ),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->heading('Treatments List')
            ->description('List of treatments with categories, price and other relevant information.')
            ->groups([
                GroupingGroup::make('category')
                    ->collapsible(),
                GroupingGroup::make('unit')
                    ->collapsible(),
                GroupingGroup::make('status')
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
            'index' => Pages\ListTreatments::route('/'),
            // 'create' => Pages\CreateTreatment::route('/create'),
            // 'edit' => Pages\EditTreatment::route('/{record}/edit'),
        ];
    }
}
