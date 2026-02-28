<?php

namespace App\Filament\Dentist\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Prescription;
use App\Models\DentistSchedule;
use App\Models\TreatmentRecord;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Section;
use Filament\Support\Enums\FontWeight;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\Group;
use Filament\Notifications\Notification;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Infolists\Components\TextEntry;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Grouping\Group as GroupingGroup;
use Filament\Infolists\Components\Section as InfolistSection;
use App\Filament\Dentist\Resources\TreatmentRecordResource\Pages;
use App\Filament\Dentist\Resources\TreatmentRecordResource\RelationManagers;
use App\Filament\Dentist\Resources\TreatmentRecordResource\RelationManagers\PrescriptionsRelationManager;
use Filament\Tables\Actions\ActionGroup;

class TreatmentRecordResource extends Resource
{
    protected static ?string $model = TreatmentRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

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
                TextColumn::make('treatment_record_no')
                    ->label('Record no.'),
                TextColumn::make('patient.patient_name')
                    ->searchable(),
                TextColumn::make('treatment_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('day_of_week')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('treatment_time')
                    ->badge()
                    ->label('Time')
                    ->placeholder('No time')
                    ->formatStateUsing(function ($state) {
                        $schedule = DentistSchedule::find($state);
                        if (!$schedule) return '-';

                        return Carbon::parse($schedule->start_time)->format('h:i A') .
                            ' - ' .
                            Carbon::parse($schedule->end_time)->format('h:i A');
                    }),
                TextColumn::make('grand_total')
                    ->money('PHP'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Pending' => 'info',
                        'On-going' => 'warning',
                        'Completed' => 'success',
                        'Cancelled' => 'danger',
                    }),
                TextColumn::make('created_by')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime('M d, Y h:i A'),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true)
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'On-going' => 'On-going',
                        'Completed' => 'Completed',
                        'Cancelled' => 'Cancelled',
                    ])
                    ->multiple(),
                Filter::make('treatment_date_range')
                    ->form([
                        DatePicker::make('treatmate_date_from')->label('Treatment date from'),
                        DatePicker::make('treatment_date_until')->label('Treatment date until'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['treatmate_date_from'], fn($q, $date) => $q->whereDate('treatment_date', '>=', $date))
                            ->when($data['treatment_date_until'], fn($q, $date) => $q->whereDate('treatment_date', '<=', $date));
                    }),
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
                    Action::make('add_prescription')
                        ->modalWidth('4xl')
                        ->icon('heroicon-o-plus-circle')
                        ->modalSubmitActionLabel('Save Prescription')
                        ->form([
                            Section::make()
                                ->schema([
                                    Hidden::make('treatment_record_id')
                                        ->default(fn() => request()->query('treatment_record_id')),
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
                                        ->placeholder('7 days')
                                        ->columnSpan(6),
                                    Hidden::make('dentist_id')
                                        ->default(fn() => auth()->user()?->dentist?->id),
                                    Textarea::make('instructions')
                                        ->autosize()
                                        ->rows(3)
                                        ->columnSpanFull()
                                        ->placeholder('Enter instructions'),

                                ])->columns(12)
                        ])
                        ->action(function (array $data, $record) {
                            $prescription = Prescription::create([
                                'treatment_record_id' => $record->id,
                                'medication_name' => $data['medication_name'],
                                'dosage' => $data['dosage'],
                                'frequency' => $data['frequency'],
                                'quantity' => $data['quantity'],
                                'duration' => $data['duration'],
                                'dentist_id' => $data['dentist_id']
                            ]);

                            Notification::make()
                                ->title('New prescription added!')
                                ->body('The precription has been created successfully.')
                                ->success()
                                ->send();
                        }),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    //
                ]),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('dentist_id', auth()->user()->dentist->id);
            })
            ->recordUrl(fn($record) => static::getUrl('view', ['record' => $record]))
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->heading('Treatment Records List')
            ->description('List of treatment records with prescriptions and other relevant information.')
            ->groups([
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
                        ->description('Information about the treated patient.')
                        ->schema([
                            TextEntry::make('patient.patient_name')
                                ->label('Patient name')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('patient.gender')
                                ->label('Gender')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('patient.age')
                                ->label('Age')
                                ->color('primary')
                                ->formatStateUsing(fn($state) => $state ? "{$state} years old" : 'N/A')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('patient.phone_no')
                                ->label('Phone no.')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('patient.email')
                                ->label('Email')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('patient.address')
                                ->label('Address')
                                ->columnSpanFull()
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),

                        ])->columns(3),

                ])->columnSpan(8),

                Group::make([
                    InfolistSection::make('Metadata')
                        ->icon('heroicon-o-calendar-days')
                        ->description('Audit trail about the record.')
                        ->schema([
                            TextEntry::make('created_by')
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

                Group::make([
                    InfolistSection::make('Treatment Record Details')
                        ->icon('heroicon-o-document-text')
                        ->description('Information about the treatment record.')
                        ->schema([
                            TextEntry::make('treatment_record_no')
                                ->label('Record no.')
                                ->columnSpanFull()
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('dentist.user.name')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('treatment_date')
                                ->formatStateUsing(
                                    fn($state) =>
                                    $state ? Carbon::parse($state)->format('M d, Y (l)') : null
                                )
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('status')
                                ->badge()
                                ->color(fn(string $state): string => match ($state) {
                                    'Pending' => 'info',
                                    'On-going' => 'warning',
                                    'Completed' => 'success',
                                    'Cancelled' => 'danger',
                                }),
                            // TextEntry::make('treatment_time')
                            //     ->color('primary')
                            //     ->weight(FontWeight::SemiBold)
                            //     ->formatStateUsing(function ($state) {
                            //         $schedule = DentistSchedule::find($state);
                            //         if (!$schedule) return '-';

                            //         return Carbon::parse($schedule->start_time)->format('h:i A') .
                            //             ' - ' .
                            //             Carbon::parse($schedule->end_time)->format('h:i A');
                            //     }),
                            TextEntry::make('diagnosis')
                                ->placeholder('No diagnosis')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('tooth_no')
                                ->label('Tooth no.')
                                ->placeholder('No tooth no.')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('session_no')
                                ->label('Session no.')
                                ->placeholder('No session no.')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('grand_total')
                                ->money('PHP')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('items.treatment.name')
                                ->label('Treatment items')
                                ->color('primary')
                                ->columnSpan(2)
                                ->weight(FontWeight::SemiBold),
                            TextEntry::make('notes')
                                ->columnSpanFull()
                                ->alignJustify()
                                ->placeholder('No notes')
                                ->color('primary')
                                ->weight(FontWeight::SemiBold),

                        ])
                        ->columns(3)
                        ->collapsible()

                ])->columnSpanFull()

            ])->columns(12);
    }

    public static function getRelations(): array
    {
        return [
            PrescriptionsRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTreatmentRecords::route('/'),
            'create' => Pages\CreateTreatmentRecord::route('/create'),
            'view' => Pages\ViewTreatmentRecord::route('/{record}'),
            'edit' => Pages\EditTreatmentRecord::route('/{record}/edit'),
        ];
    }
}
