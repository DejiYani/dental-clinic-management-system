<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Patient;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\Group;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\Layout\Grid;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Columns\Layout\Split;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Tables\Actions\DeleteBulkAction;
use App\Filament\Resources\PatientResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Grouping\Group as GroupingGroup;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;
use App\Filament\Resources\PatientResource\RelationManagers;
use Filament\Infolists\Components\Section as InfolistSection;
use App\Filament\Resources\PatientResource\RelationManagers\AppointmentsRelationManager;
use App\Filament\Resources\PatientResource\RelationManagers\TreatmentRecordsRelationManager;

class PatientResource extends Resource
{
    protected static ?string $model = Patient::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Clinic Operations';

    protected static ?string $recordTitleAttribute = 'patient_name';

    public static function getGlobalSearchResultUrl(Model $record): string
    {
        return PatientResource::getUrl('view', ['record' => $record]);
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Gender' => $record->gender,
            'Age' => $record->age,
            'Phone' => $record->phone_no,
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make()
                    ->schema([
                        TextInput::make('patient_name')
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull()
                            ->placeholder('Enter name of patient')
                            ->required(),
                        Select::make('gender')
                            ->required()
                            ->placeholder('Select gender')
                            ->columnSpan(8)
                            ->options([
                                'Male' => 'Male',
                                'Female' => 'Female',
                            ]),
                        TextInput::make('age')
                            ->columnSpan(4)
                            ->required()
                            ->placeholder('Enter age')
                            ->numeric(),
                        TextInput::make('phone_no')
                            ->label('Phone no.')
                            ->placeholder('Enter phone no.')
                            ->required()
                            ->columnSpan(5),
                        TextInput::make('email')
                            ->columnSpan(7)
                            ->placeholder('Enter email'),
                        TextInput::make('address')
                            ->required()
                            ->columnSpanFull()
                            ->placeholder('Enter address'),
                        ToggleButtons::make('status')
                            ->options([
                                'Active' => 'Active',
                                'Archived' => 'Archived',
                            ])
                            ->colors([
                                'Active' => 'info',
                                'Archived' => 'danger',
                            ])
                            ->default('Active')
                            ->inline()
                            ->columnSpanFull(),
                        Hidden::make('registered_by')
                            ->default(fn() => Auth::user()?->name),

                    ])->columns(12)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Split::make([
                    TextColumn::make('patient_name')
                        ->weight(FontWeight::SemiBold)
                        ->searchable()
                        ->sortable(),

                    Stack::make([
                        TextColumn::make('age')
                            ->formatStateUsing(fn($state) => $state . ' years old'),
                        TextColumn::make('gender'),
                    ]),

                    Stack::make([
                        TextColumn::make('phone_no')
                            ->icon('heroicon-m-phone')
                            ->searchable(),
                        TextColumn::make('email')
                            ->default('No email address')
                            ->icon('heroicon-m-envelope'),
                    ]),

                    TextColumn::make('status')
                        ->badge()
                        ->color(fn(string $state): string => match ($state) {
                            'Active' => 'info',
                            'Archived' => 'danger',
                        })
                        ->alignCenter(),
                ]),


            ])
            ->filters([
                SelectFilter::make('gender')
                    ->options([
                        'Male' => 'Male',
                        'Female' => 'Female',
                    ]),
                Filter::make('created_at_range')
                    ->form([
                        DatePicker::make('created_from')->label('Created from'),
                        DatePicker::make('created_until')->label('Created until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'], fn($q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['created_until'], fn($q, $date) => $q->whereDate('created_at', '<=', $date));
                    })
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make()
                        ->modalWidth('2xl')
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title('Patient edited!')
                                ->body('The changes has been saved successfully.')
                        ),
                    // DeleteAction::make()
                    //     ->successNotification(
                    //         Notification::make()
                    //             ->success()
                    //             ->title('Patient deleted!')
                    //             ->body('The patient has been deleted successfully.')
                    //     )
                ])
                    ->icon('heroicon-o-ellipsis-horizontal')
                    ->tooltip('Actions')
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make()
                        ->label('Export selected')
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

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Group::make([
                    InfolistSection::make('Patient Details')
                        ->collapsible()
                        ->icon('heroicon-o-user-circle')
                        ->description('Information about the patient.')
                        ->schema([
                            TextEntry::make('patient_name')
                                ->label('Patient name')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('gender')
                                ->label('Gender')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('age')
                                ->label('Age')
                                ->color('primary')
                                ->formatStateUsing(fn($state) => $state ? "{$state} years old" : 'N/A')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('phone_no')
                                ->label('Phone no.')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('email')
                                ->label('Email')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('address')
                                ->label('Address')
                                ->columnSpanFull()
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),

                        ])->columns(3),

                ])->columnSpan(8),

                Group::make([
                    InfolistSection::make('Metadata')
                        ->icon('heroicon-o-calendar-days')
                        ->description('Audit trail about the patient.')
                        ->schema([
                            TextEntry::make('registered_by')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('created_at')
                                ->dateTime('M d, Y h:i A')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('updated_at')
                                ->dateTime('M d, Y h:i A')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),

                        ])->columns(1)
                        ->collapsible()

                ])->columnSpan(4),

            ])->columns(12);
    }

    public static function getRelations(): array
    {
        return [
            TreatmentRecordsRelationManager::class,
            AppointmentsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPatients::route('/'),
            // 'create' => Pages\CreatePatient::route('/create'),
            // 'edit' => Pages\EditPatient::route('/{record}/edit'),
            'view' => Pages\ViewPatient::route('/{record}'),
        ];
    }
}
