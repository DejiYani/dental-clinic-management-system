<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Invoice;
use App\Models\Patient;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Form;
use App\Models\Treatment;
use Filament\Tables\Table;
use App\Models\Prescription;
use Illuminate\Support\Number;
use App\Models\DentistSchedule;
use App\Models\TreatmentRecord;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Support\Enums\FontWeight;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Model;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\Group;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\Placeholder;
use Filament\Infolists\Components\Fieldset;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Forms\Components\DateTimePicker;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Grouping\Group as GroupingGroup;
use App\Filament\Resources\TreatmentRecordResource\Pages;
use Filament\Infolists\Components\Section as InfolistSection;
use App\Filament\Resources\TreatmentRecordResource\RelationManagers;
use App\Filament\Resources\TreatmentRecordResource\RelationManagers\InvoicesRelationManager;
use App\Filament\Resources\TreatmentRecordResource\RelationManagers\PrescriptionsRelationManager;
use Filament\Forms\Components\MarkdownEditor;

class TreatmentRecordResource extends Resource
{
    protected static ?string $model = TreatmentRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationGroup = 'Clinic Operations';

    public static function getGloballySearchableAttributes(): array
    {
        return ['patient.patient_name'];
    }

    public static function getGlobalSearchResultTitle(Model $record): string
    {
        return "{$record->patient->patient_name}";
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Treatment date' => Carbon::parse($record->treatment_date)->format('M d, Y'),
            'Status' => $record->status,
        ];
    }

    public static function getGlobalSearchResultUrl(Model $record): string
    {
        return TreatmentRecordResource::getUrl('view', ['record' => $record]);
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Patient Details')
                    ->description('Information details of the selected patient.')
                    ->schema([
                        Hidden::make('treatment_record_no')
                            ->default(function () {
                                $today = now()->format('Ymd'); // e.g., 20251029

                                // Get the last record created today
                                $latestRecord = \App\Models\TreatmentRecord::whereDate('created_at', today())
                                    ->latest('id')
                                    ->first();

                                // Extract the last 2-digit sequence and increment
                                $nextNumber = 1;
                                if ($latestRecord && preg_match('/-(\d+)$/', $latestRecord->treatment_record_no, $matches)) {
                                    $nextNumber = intval($matches[1]) + 1;
                                }

                                // Format: TRYYYYMMDD-XX
                                return 'TR-' . $today . '-' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
                            }),
                        Select::make('patient_id')
                            ->columnSpan(4)
                            ->label('Patient')
                            ->relationship('patient', 'patient_name', function ($query) {
                                $query->where('status', 'Active');
                            })
                            ->preload()
                            ->placeholder('Select patient')
                            ->searchable()
                            ->reactive()
                            ->required()
                            ->afterStateUpdated(function (Set $set, $state) {
                                if ($state) {
                                    $patient = Patient::find($state);
                                    if ($patient) {
                                        $set('patient_gender', $patient->gender);
                                        $set('patient_age', $patient->age);
                                        $set('patient_email', $patient->email);
                                        $set('patient_phone_no', $patient->phone_no);
                                        $set('patient_address', $patient->address);
                                    }
                                } else {
                                    $set('patient_gender', null);
                                    $set('patient_age', null);
                                    $set('patient_email', null);
                                    $set('patient_phone_no', null);
                                    $set('patient_address', null);
                                }
                            }),

                        TextInput::make('patient_gender')
                            ->label('Gender')
                            ->columnSpan(3)
                            ->disabled()
                            ->afterStateHydrated(function (Set $set, Get $get) {
                                $patientId = $get('patient_id');
                                if ($patientId) {
                                    $patient = Patient::find($patientId);
                                    if ($patient) {
                                        $set('patient_gender', $patient->gender);
                                    }
                                }
                            }),

                        TextInput::make('patient_age')
                            ->label('Age')
                            ->disabled()
                            ->columnSpan(2)
                            ->afterStateHydrated(function (Set $set, Get $get) {
                                $patientId = $get('patient_id');
                                if ($patientId) {
                                    $patient = Patient::find($patientId);
                                    if ($patient) {
                                        $set('patient_age', $patient->age);
                                    }
                                }
                            }),
                        TextInput::make('patient_phone_no')
                            ->label('Phone no.')
                            ->columnSpan(3)
                            ->disabled()
                            ->afterStateHydrated(function (Set $set, Get $get) {
                                $patientId = $get('patient_id');
                                if ($patientId) {
                                    $patient = Patient::find($patientId);
                                    if ($patient) {
                                        $set('patient_phone_no', $patient->phone_no);
                                    }
                                }
                            }),
                        TextInput::make('patient_email')
                            ->label('Email')
                            ->disabled()
                            ->columnSpan(5)
                            ->afterStateHydrated(function (Set $set, Get $get) {
                                $patientId = $get('patient_id');
                                if ($patientId) {
                                    $patient = Patient::find($patientId);
                                    if ($patient) {
                                        $set('patient_email', $patient->email);
                                    }
                                }
                            }),
                        TextInput::make('patient_address')
                            ->label('Address')
                            ->disabled()
                            ->columnSpan(7)
                            ->afterStateHydrated(function (Set $set, Get $get) {
                                $patientId = $get('patient_id');
                                if ($patientId) {
                                    $patient = Patient::find($patientId);
                                    if ($patient) {
                                        $set('patient_address', $patient->address);
                                    }
                                }
                            }),

                    ])->columns(12),

                Section::make('Treatment Items')
                    ->description('Selected treatments for the procedure.')
                    ->schema([
                        Repeater::make('items')
                            ->hiddenLabel()
                            ->relationship()
                            ->schema([
                                Select::make('treatment_id')
                                    ->relationship('treatment', 'name')
                                    ->searchable()
                                    ->columnSpan(6)
                                    ->preload()
                                    ->required()
                                    ->distinct()
                                    ->placeholder('Select treatment')
                                    ->disableOptionsWhenSelectedInSiblingRepeaterItems()
                                    ->reactive()
                                    ->afterStateUpdated(fn($state, Set $set) => $set('unit_amount', Treatment::find($state)?->price ?? 0))
                                    ->afterStateUpdated(fn($state, Set $set) => $set('total_amount', Treatment::find($state)?->price ?? 0)),

                                TextInput::make('quantity')
                                    ->numeric()
                                    ->columnSpan(2)
                                    ->default(1)
                                    ->minValue(1)
                                    ->reactive()
                                    ->afterStateUpdated(fn($state, Set $set, Get $get) => $set('total_amount', $state * $get('unit_amount'))),

                                TextInput::make('unit_amount')
                                    ->numeric()
                                    ->placeholder('0.00')
                                    ->disabled()
                                    ->prefix('PHP')
                                    ->columnSpan(3)
                                    ->dehydrated()
                                    ->reactive()
                                    ->afterStateHydrated(function (Set $set, Get $get) {
                                        $treatmentId = $get('treatment_id');
                                        if ($treatmentId) {
                                            $treatment = Treatment::find($treatmentId);
                                            if ($treatment) {
                                                $set('unit_amount', $treatment->price);
                                            }
                                        }
                                    }),
                                TextInput::make('total_amount')
                                    ->numeric()
                                    ->prefix('PHP')
                                    ->disabled()
                                    ->dehydrated()
                                    ->columnSpan(4)

                            ])->columns(15)
                            ->reorderable(true),

                        Placeholder::make('grand_total_placeholder')
                            ->label('Grand total')
                            ->columnSpanFull()
                            ->content(function (Get $get, Set $set) {
                                $total = 0;
                                if (!$repeaters = $get('items')) {
                                    return $total;
                                }

                                foreach ($repeaters as $key => $repeater) {
                                    $total += $get("items.{$key}.total_amount");
                                }

                                $set('grand_total', $total);
                                return Number::currency($total, 'PHP');
                            }),

                        Hidden::make('grand_total')
                            ->default(0)

                    ])->columnSpanFull(),

                Section::make('Treatment Details')
                    ->description('Other information about the treatment procedure.')
                    ->schema([
                        Select::make('dentist_id')
                            ->columnSpan(4)
                            ->required()
                            ->reactive()
                            ->placeholder('Select dentist')
                            ->relationship(
                                name: 'dentist',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn($query) =>
                                $query->whereHas('user', fn($q) => $q->where('status', 'Active'))
                            )
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->user->name),
                        Select::make('tooth_no')
                            ->label('Tooth no.')
                            ->options([
                                '1' => '1',
                                '2' => '2',
                                '3' => '3',
                                '4' => '4',
                                '5' => '5',
                                '6' => '6',
                                '7' => '7',
                                '8' => '8',
                                '9' => '9',
                                '10' => '10',
                                '11' => '11',
                                '12' => '12',
                                '13' => '13',
                                '14' => '14',
                                '15' => '15',
                                '16' => '16',
                                '17' => '17',
                                '18' => '18',
                                '19' => '19',
                                '20' => '20',
                                '21' => '21',
                                '22' => '22',
                                '23' => '23',
                                '24' => '24',
                                '25' => '25',
                                '26' => '26',
                                '27' => '27',
                                '28' => '28',
                                '29' => '29',
                                '30' => '30',
                                '31' => '31',
                                '32' => '32',
                            ])
                            ->searchable()
                            ->columnSpan(5)
                            ->preload()
                            ->multiple()
                            ->placeholder('Select tooth number'),
                        TextInput::make('session_no')
                            ->numeric()
                            ->label('Session no.')
                            ->columnSpan(3)
                            ->placeholder('Enter session no.'),
                        TextInput::make('diagnosis')
                            ->columnSpanFull()
                            ->placeholder('Enter diagnosis'),
                        MarkdownEditor::make('notes')
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'bulletList',
                                'italic',
                                'orderedList',
                            ]),
                        DatePicker::make('treatment_date')
                            ->required()
                            ->reactive()
                            ->native(false)
                            ->placeholder('Select treatment date')
                            ->columnSpan(3)
                            ->afterStateUpdated(function ($state, callable $set) {
                                if ($state) {
                                    // Convert selected date to day name (e.g., Monday)
                                    $dayOfWeek = Carbon::parse($state)->format('l');
                                    $set('day_of_week', $dayOfWeek);
                                } else {
                                    $set('day_of_week', null);
                                }
                            }),
                        TextInput::make('day_of_week')
                            ->label('Day of Week')
                            ->disabled()
                            ->columnSpan(3)
                            ->dehydrated(true)
                            ->reactive(),
                        ToggleButtons::make('treatment_time')
                            ->label('Available time slots')
                            ->columnSpan(6)
                            ->required()
                            ->inline()
                            ->options(function (callable $get) {
                                $dentistId = $get('dentist_id');
                                $dayOfWeek = $get('day_of_week');

                                if (!$dentistId || !$dayOfWeek) {
                                    return [];
                                }

                                return DentistSchedule::where('dentist_id', $dentistId)
                                    ->where('day_of_week', $dayOfWeek) // 👈 filter by selected day
                                    ->get()
                                    ->mapWithKeys(function ($schedule) {
                                        $formatted = Carbon::parse($schedule->start_time)->format('h:i A')
                                            . ' - ' .
                                            Carbon::parse($schedule->end_time)->format('h:i A');
                                        return [$schedule->id => $formatted];
                                    })
                                    ->toArray();
                            })
                            ->reactive()
                            ->disabled(fn(callable $get) => !$get('dentist_id') || !$get('day_of_week')),
                        ToggleButtons::make('status')
                            ->options([
                                'Pending' => 'Pending',
                                'On-going' => 'On-going',
                                'Completed' => 'Completed',
                                'Cancelled' => 'Cancelled',
                            ])
                            ->inline()
                            ->columnSpanFull()
                            ->default('Pending')
                            ->colors([
                                'Pending' => 'info',
                                'On-going' => 'warning',
                                'Completed' => 'success',
                                'Cancelled' => 'danger',
                            ]),
                        Hidden::make('created_by')
                            ->default(fn() => Auth::user()?->name)

                    ])->columns(12),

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
                TextColumn::make('dentist.user.name')
                    ->label('Dentist')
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
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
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
            ->recordUrl(fn($record) => static::getUrl('view', ['record' => $record]))
            ->actions([
                ActionGroup::make([
                    EditAction::make()
                        ->visible(fn($record) => ! in_array($record->status, ['Cancelled', 'Completed'])),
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
                        ])
                        ->action(function (array $data, $record) {
                            $prescription = Prescription::create([
                                'treatment_record_id' => $record->id,
                                'medication_name' => $data['medication_name'],
                                'dosage' => $data['dosage'],
                                'frequency' => $data['frequency'],
                                'quantity' => $data['quantity'],
                                'duration' => $data['duration'],
                                'dentist_id' => $data['dentist_id'],
                            ]);

                            Notification::make()
                                ->title('New prescription added!')
                                ->body('The precription has been created successfully.')
                                ->success()
                                ->send();
                        }),

                    Action::make('create_invoice')
                        ->modalWidth('xl')
                        ->icon('heroicon-o-document-text')
                        ->visible(fn($record) => $record->status == 'Completed')
                        ->modalSubmitActionLabel('Create Invoice')
                        ->form([
                            Section::make()
                                ->schema([
                                    TextInput::make('treatment_record_no')
                                        ->label('From Record no.')
                                        ->default(fn($record) => $record->treatment_record_no ?? 'N/A')
                                        ->columnSpan(3)
                                        ->disabled(),
                                    TextInput::make('patient_name')
                                        ->label('Patient Name')
                                        ->disabled()
                                        ->default(fn($record) => $record->patient->patient_name ?? 'N/A')
                                        ->columnSpan(3)
                                ])->columns(6),

                            Section::make()
                                ->schema([
                                    Hidden::make('treatment_record_id')
                                        ->default(fn() => request()->query('treatment_record_id')),

                                    TextInput::make('invoice_no')
                                        ->label('Invoice no.')
                                        ->columnSpan(5)
                                        ->default(function () {
                                            $today = now()->format('Ymd'); // e.g., 20251103

                                            // Get the latest invoice created today
                                            $latestInvoice = \App\Models\Invoice::whereDate('created_at', today())
                                                ->latest('id')
                                                ->first();

                                            // Default sequence number
                                            $nextNumber = 1;

                                            // Extract the last 2-digit sequence from invoice_no and increment
                                            if ($latestInvoice && preg_match('/-(\d+)$/', $latestInvoice->invoice_no, $matches)) {
                                                $nextNumber = intval($matches[1]) + 1;
                                            }

                                            // Final format: INV-YYYYMMDD-XX
                                            return 'INV-' . $today . '-' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
                                        })
                                        ->disabled()
                                        ->dehydrated(true),

                                    DateTimePicker::make('payment_date')
                                        ->required()
                                        ->disabled()
                                        ->dehydrated()
                                        ->columnSpan(7)
                                        ->default(now()),

                                    // Fetch grand_total from treatment_record model
                                    TextInput::make('grand_total')
                                        ->label('Grand Total')
                                        ->columnSpan(8)
                                        ->prefix('PHP')
                                        ->disabled()
                                        ->dehydrated(true)
                                        ->default(fn($record) => $record->grand_total)
                                        ->reactive(),

                                    // Discount field that dynamically updates grand_total
                                    TextInput::make('discount')
                                        ->label('Discount')
                                        ->placeholder(0)
                                        ->numeric()
                                        ->minValue(0)
                                        ->maxValue(100)
                                        ->columnSpan(4)
                                        ->live(onBlur: true)
                                        ->suffix('%')
                                        ->afterStateUpdated(function ($state, callable $set, callable $get, $record) {
                                            $originalTotal = floatval($record->grand_total);
                                            $discount = floatval($state);

                                            $discountedTotal = $originalTotal - ($originalTotal * ($discount / 100));
                                            $set('grand_total', number_format($discountedTotal, 2, '.', ''));
                                        }),

                                    TextInput::make('payment_amount')
                                        ->prefix('PHP')
                                        ->minValue(1)
                                        ->columnSpan(6)
                                        ->placeholder('0.00')
                                        ->numeric()
                                        ->required()
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function ($state, callable $set, callable $get) {
                                            $grandTotal = floatval($get('grand_total'));
                                            $paymentAmount = floatval($state);
                                            $change = $paymentAmount - $grandTotal;

                                            $set('change', $change >= 0 ? number_format($change, 2, '.', '') : '0.00');
                                        })
                                        ->rules([
                                            function (callable $get) {
                                                return function (string $attribute, $value, \Closure $fail) use ($get) {
                                                    $grandTotal = floatval($get('grand_total'));
                                                    $paymentAmount = floatval($value);

                                                    if ($paymentAmount < $grandTotal) {
                                                        $fail('Insufficient amount. Payment must be at least PHP ' . number_format($grandTotal, 2));
                                                    }
                                                };
                                            }
                                        ]),

                                    Select::make('payment_method')
                                        ->required()
                                        ->columnSpan(6)
                                        ->default('Cash')
                                        ->placeholder('Select payment method')
                                        ->options([
                                            'Cash' => 'Cash',
                                            'G-Cash' => 'G-Cash',
                                            'Credit Card' => 'Credit Card',
                                        ]),

                                    TextInput::make('change')
                                        ->prefix('PHP')
                                        ->columnSpanFull()
                                        ->placeholder('0.00')
                                        ->disabled()
                                        ->dehydrated(false)
                                        ->default('0.00'),

                                    Hidden::make('processed_by')
                                        ->default(fn() => Auth::user()?->name),
                                ])->columns(12)
                        ])
                        ->action(function (array $data, $record) {
                            // Create the invoice with discounted grand_total
                            $invoice = Invoice::create([
                                'treatment_record_id' => $record->id,
                                'invoice_no' => $data['invoice_no'],
                                'payment_date' => $data['payment_date'],
                                'grand_total' => $data['grand_total'], // discounted total saved
                                'discount' => $data['discount'],
                                'payment_amount' => $data['payment_amount'],
                                'payment_method' => $data['payment_method'],
                                'processed_by' => Auth::user()?->name,
                            ]);

                            Notification::make()
                                ->title('Invoice created!')
                                ->body('The invoice has been created successfully.')
                                ->success()
                                ->send();
                        })

                ]),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->striped()
            ->defaultSort('created_at', 'desc')
            ->heading('Treatment Records List')
            ->description('List of treatment records with prescriptions and other relevant information.')
            ->groups([
                GroupingGroup::make('dentist.user.name')
                    ->label('Dentist')
                    ->collapsible(),
                GroupingGroup::make('status')
                    ->label('Status')
                    ->collapsible(),
            ])
        ;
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
            PrescriptionsRelationManager::class,
            InvoicesRelationManager::class,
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
