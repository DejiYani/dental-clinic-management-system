<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;
use Filament\Widgets\ChartWidget;

class DailyRevenueChart extends ChartWidget
{
    protected static ?string $heading = 'Daily Revenue Chart';

    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $data = Trend::model(Invoice::class)
            ->dateColumn('payment_date') // ✅ use payment_date instead of created_at
            ->between(
                start: now()->startOfMonth(),
                end: now()->endOfMonth(),
            )
            ->perDay()
            ->sum('grand_total'); // ✅ sum the payment_amount column per day

        return [
            'datasets' => [
                [
                    'label' => 'Revenue',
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
        return 'Daily revenue trend for this month.';
    }

    protected function getType(): string
    {
        return 'line';
    }
}
