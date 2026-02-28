<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Appointment;
use Illuminate\Support\Number;
use App\Models\TreatmentRecord;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class StatsOverview extends BaseWidget
{

    protected function getStats(): array
    {
        return [
            Stat::make('Daily Revenue', Number::currency(Invoice::query()->whereDate('payment_date', today())->sum('grand_total'), 'PHP'))
                ->description('Total revenue today')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('success')
                ->chart([30, 30, 40, 60, 90])
                ->color('success'),
            Stat::make('Daily Appointments', Appointment::query()->whereDate('appointment_date', today())->count())
                ->description('Appointments today')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('success')
                ->chart([10, 20, 25, 10, 60])
                ->color('success'),
            Stat::make('New Patients', Patient::query()
                ->whereBetween('created_at', [
                    now()->startOfWeek(),
                    now()->endOfWeek()
                ])
                ->count())
                ->description('Patients registered this week')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('success')
                ->chart([30, 20, 25, 30, 50])
                ->color('success'),
            Stat::make('Weekly Treatments', TreatmentRecord::query()->whereBetween('treatment_date', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])->count())
                ->description('No. of treatments this week')
                ->descriptionIcon('heroicon-o-arrow-trending-up', IconPosition::After)
                ->descriptionColor('success')
                ->chart([40, 20, 25, 10, 20])
                ->color('success'),

            // $weeklyCount = TreatmentRecord::query()
            //             ->whereBetween('treatment_date', [now()->startOfWeek(), now()->endOfWeek()])
            //             ->count();

            //         $lastWeekCount = TreatmentRecord::query()
            //             ->whereBetween('treatment_date', [
            //                 now()->subWeek()->startOfWeek(),
            //                 now()->subWeek()->endOfWeek(),
            //             ])
            //             ->count();

            //         $trendUp = $weeklyCount > $lastWeekCount;
            //         $trendEqual = $weeklyCount === $lastWeekCount;

            //         // Generate dynamic chart data for current week (Mon–Sun)
            //         $chartData = collect(range(0, 6))->map(function ($dayOffset) {
            //             $date = now()->startOfWeek()->addDays($dayOffset)->toDateString();
            //             return TreatmentRecord::query()
            //                 ->whereDate('treatment_date', $date)
            //                 ->count();
            //         })->toArray();

            // Stat::make('Weekly Treatments', $weeklyCount)
            //     ->description($trendEqual
            //         ? 'Same as last week'
            //         : ($trendUp
            //             ? 'Increased from last week'
            //             : 'Decreased from last week'))
            //     ->descriptionIcon(
            //         $trendEqual
            //             ? 'heroicon-o-minus'
            //             : ($trendUp
            //                 ? 'heroicon-o-arrow-trending-up'
            //                 : 'heroicon-o-arrow-trending-down'),
            //         IconPosition::After
            //     )
            //     ->descriptionColor(
            //         $trendEqual
            //             ? 'secondary'
            //             : ($trendUp
            //                 ? 'success'
            //                 : 'danger')
            //     )
            //     ->color(
            //         $trendEqual
            //             ? 'gray'
            //             : ($trendUp
            //                 ? 'success'
            //                 : 'warning')
            //     )
            //     ->chart($chartData)
        ];
    }
}
