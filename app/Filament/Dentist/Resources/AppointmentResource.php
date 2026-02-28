<?php

namespace App\Filament\Dentist\Resources;

use Carbon\Carbon;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use App\Models\Appointment;
use App\Models\DentistSchedule;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;
use Illuminate\Support\Facades\Auth;
use Filament\Tables\Columns\TextColumn;
use Filament\Notifications\Notification;
use Filament\Tables\Actions\ActionGroup;
use Filament\Tables\Actions\DeleteAction;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Dentist\Resources\AppointmentResource\Pages;
use App\Filament\Dentist\Resources\AppointmentResource\RelationManagers;
use Filament\Tables\Filters\Filter;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationGroup = 'Clinic Operations';

    public static function getNavigationBadge(): ?string
    {
        $dentistId = auth()->user()?->dentist?->id;

        if (! $dentistId) {
            return null;
        }

        $count = static::getModel()::where('dentist_id', $dentistId)
            ->where('status', 'Pending')
            ->count();

        return $count > 0 ? (string) $count : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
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
                TextColumn::make('patient.patient_name')
                    ->searchable(),
                TextColumn::make('appointment_date')
                    ->sortable()
                    ->date(),
                TextColumn::make('day_of_week'),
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
                    ->label('Created since')
                    ->dateTimeTooltip()
                    ->dateTime('M d, Y h:i A')
                    ->since(),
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
                    Action::make('confirmAppointment')
                        ->label('Confirm')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(function ($record) {
                            $record->update(['status' => 'Confirmed']);
                            Notification::make()
                                ->success()
                                ->title('Appointment confirmed!')
                                ->body('The appointment has been confirmed.')
                                ->send();
                        })
                        ->visible(fn($record) => ! in_array($record->status, ['Cancelled', 'Completed', 'Confirmed'])),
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
                    DeleteAction::make()
                        ->successNotification(
                            Notification::make()
                                ->success()
                                ->title('Appointment deleted!')
                                ->body('The appointment has been deleted successfully.')
                        )
                ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->modifyQueryUsing(function (Builder $query) {
                $query->where('dentist_id', auth()->user()->dentist->id);
            })
            ->recordUrl(null)
            ->heading('Appointments List')
            ->description('List of appointments with their other relevant details.')
            ->striped()
            ->defaultSort('created_at', 'desc')
        ;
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
