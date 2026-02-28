<?php

namespace App\Filament\Widgets;

use Flowframe\Trend\Trend;
use App\Models\Appointment;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class AppointmentLineChart extends ChartWidget
{
    protected static ?string $heading = 'Appointments Chart';

    protected static string $color = 'primary';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $data = Trend::model(Appointment::class)
            ->dateColumn('appointment_date')
            ->between(
                start: now()->startOfMonth(),
                end: now()->endOfMonth(),
            )
            ->perDay()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Appointments',
                    'data' => $data->map(fn(TrendValue $value) => $value->aggregate),
                    'tension' => 0.3,
                    'fill' => true,
                ],
            ],
            'labels' => $data->map(fn(TrendValue $value) => date('M d', strtotime($value->date))),
        ];
    }

    public function getDescription(): ?string
    {
        return 'Appointment trend for this month.';
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
