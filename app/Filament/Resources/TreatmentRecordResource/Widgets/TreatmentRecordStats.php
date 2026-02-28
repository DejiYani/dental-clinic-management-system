<?php

namespace App\Filament\Resources\TreatmentRecordResource\Widgets;

use App\Models\TreatmentRecord;
use Filament\Support\Enums\IconPosition;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class TreatmentRecordStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pending Treatments', TreatmentRecord::query()->where('status', 'Pending')->count())
                ->description('No. of pending treatments')
                ->descriptionIcon('heroicon-o-arrow-path', IconPosition::Before)
                ->descriptionColor('primary'),
            Stat::make('Daily Treatments', TreatmentRecord::query()->where('treatment_date', today())->count())
                ->description('No. of treatments today')
                ->descriptionIcon('heroicon-o-calendar-days', IconPosition::Before)
                ->descriptionColor('primary'),
            Stat::make('Weekly Treatments', TreatmentRecord::query()->whereBetween('treatment_date', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])->count())
                ->description('No. of treatments this week')
                ->descriptionIcon('heroicon-o-calendar-days', IconPosition::Before)
                ->descriptionColor('primary'),
            Stat::make('Completed Treatments', TreatmentRecord::query()->where('status', 'Completed')->count())
                ->description('Total completed treatments')
                ->descriptionIcon('heroicon-o-check-badge', IconPosition::Before)
                ->descriptionColor('primary'),
        ];
    }
}
