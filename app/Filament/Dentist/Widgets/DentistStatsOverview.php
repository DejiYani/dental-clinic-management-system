<?php

namespace App\Filament\Dentist\Widgets;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Support\Number;
use App\Models\TreatmentRecord;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class DentistStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        $user = auth()->user();
        $dentistId = $user?->dentist?->id;

        // If the user has no dentist profile, return zeroed stats
        if (! $dentistId) {
            return [
                Stat::make('Pending Treatments', 0),
                Stat::make('Daily Treatments', 0),
                Stat::make('Pending Appointments', 0),
                Stat::make('Daily Appointments', 0),
            ];
        }

        return [
            Stat::make(
                'Pending Appointments',
                Appointment::query()
                    ->where('dentist_id', $dentistId)
                    ->where('status', 'Pending')
                    ->count()
            )
                ->description('No. of pending appointments')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('primary')
                ->chart([30, 20, 25, 30, 50])
                ->color('primary'),

            Stat::make(
                'Daily Appointments',
                Appointment::query()
                    ->where('dentist_id', $dentistId)
                    ->whereDate('appointment_date', today())
                    ->count()
            )
                ->description('No. of appointments today')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('primary')
                ->chart([40, 20, 25, 10, 20])
                ->color('primary'),

            Stat::make(
                'Pending Treatments',
                TreatmentRecord::query()
                    ->where('dentist_id', $dentistId)
                    ->where('status', 'Pending')
                    ->count()
            )
                ->description('No. of pending treatments')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('primary')
                ->chart([30, 30, 40, 60, 90])
                ->color('primary'),

            Stat::make(
                'Daily Treatments',
                TreatmentRecord::query()
                    ->where('dentist_id', $dentistId)
                    ->whereDate('treatment_date', today())
                    ->count()
            )
                ->description('No. of treatments today')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('primary')
                ->chart([10, 20, 25, 10, 60])
                ->color('primary'),

        ];
    }
}
