<?php

namespace App\Filament\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use App\Models\Patient;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Appointment;
use App\Models\DentistSchedule;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\Group;
use Illuminate\Support\Facades\Auth;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ActionGroup;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\TimePicker;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Filament\Forms\Components\ToggleButtons;
use Filament\Forms\Components\MarkdownEditor;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\AppointmentResource\Pages;
use App\Filament\Resources\AppointmentResource\RelationManagers;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Clinic Operations';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Patient Details')
                    ->description('Information details of the selected patient.')
                    ->schema([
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

                Section::make('Appointment Details')
                    ->description('Information details of the appointment.')
                    ->schema([
                        Select::make('dentist_id')
                            ->columnSpan(6)
                            ->relationship(
                                name: 'dentist',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn($query) =>
                                $query->whereHas('user', fn($q) => $q->where('status', 'Active'))
                            )
                            ->getOptionLabelFromRecordUsing(fn($record) => $record->user->name)
                            ->placeholder('Select dentist')
                            ->label('Dentist')
                            ->reactive(),
                        Select::make('appointment_type')
                            ->required()
                            ->columnSpan(6)
                            ->placeholder('Select appointment type')
                            ->options([
                                'Check-up' => 'Check-up',
                                'Consultation' => 'Consultation',
                                'Follow up' => 'Follow up',
                            ]),
                        DatePicker::make('appointment_date')
                            ->required()
                            ->reactive()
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
                        ToggleButtons::make('time')
                            ->label('Available time slots')
                            ->columnSpan(6)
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
                        Textarea::make('notes')
                            ->columnSpanFull()
                            ->rows(3)
                            ->placeholder('Enter notes')
                            ->autosize(),
                        ToggleButtons::make('status')
                            ->columnSpanFull()
                            ->inline()
                            ->options([
                                'Pending' => 'Pending',
                                'Confirmed' => 'Confirmed',
                            ])
                            ->default('Pending')
                            ->colors([
                                'Pending' => 'info',
                                'Confirmed' => 'info',
                            ]),
                        Hidden::make('created_by')
                            ->default(fn() => Auth::user()?->name),

                    ])->columns(12),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('patient.patient_name')
                    ->searchable(),
                TextColumn::make('dentist.user.name')
                    ->placeholder('No dentist')
                    ->label('Dentist')
                    ->searchable(),
                TextColumn::make('appointment_date')
                    ->sortable()
                    ->date(),
                TextColumn::make('day_of_week')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('time')
                    ->badge()
                    ->placeholder('No time')
                    ->formatStateUsing(function ($state) {
                        $schedule = DentistSchedule::find($state);
                        if (!$schedule) return '-';

                        return Carbon::parse($schedule->start_time)->format('h:i A') .
                            ' - ' .
                            Carbon::parse($schedule->end_time)->format('h:i A');
                    }),
                TextColumn::make('appointment_type'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Confirmed' => 'info',
                        'Completed' => 'success',
                        'Cancelled' => 'danger',
                    }),
                TextColumn::make('created_by')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('cancelled_by')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('cancelled_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->sortable()
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime('M d, Y h:i A')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('appointment_type')
                    ->options([
                        'Check-up' => 'Check-up',
                        'Consultation' => 'Consultation',
                        'Follow up' => 'Follow up',
                    ]),
                SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Confirmed' => 'Confirmed',
                        'Completed' => 'Completed',
                        'Cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                ActionGroup::make([
                    EditAction::make()
                        ->visible(fn($record) => ! in_array($record->status, ['Cancelled', 'Completed'])),
                    DeleteAction::make()
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title('Appointment deleted!')
                                ->body('The appointment has been deleted successfully.')
                        ),
                    Action::make('markCompleted')
                        ->label('Complete')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update(['status' => 'Completed']);
                            Notification::make()
                                ->success()
                                ->title('Appointment completed!')
                                ->body('The appointment has been marked as completed.')
                                ->send();
                        })
                        ->visible(fn($record) => ! in_array($record->status, ['Cancelled', 'Completed'])),
                    Action::make('markCancelled')
                        ->label('Cancel')
                        ->icon('heroicon-o-x-circle')
                        ->color('danger')
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update([
                                'status' => 'Cancelled',
                                'cancelled_by' => Auth::user()?->name,
                                'cancelled_at' => now()
                            ]);
                            Notification::make()
                                ->success()
                                ->title('Appointment cancelled!')
                                ->body('The appointment has been marked as cancelled.')
                                ->send();
                        })
                        ->visible(fn($record) => ! in_array($record->status, ['Cancelled', 'Completed'])),
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->heading('Appointments List')
            ->description('List of appointments with their other relevant details.')
            ->striped()
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListAppointments::route('/'),
            'create' => Pages\CreateAppointment::route('/create'),
            'edit' => Pages\EditAppointment::route('/{record}/edit'),
        ];
    }
}
