<?php

namespace App\Filament\Widgets;

use App\Models\BloodDonor;
use App\Models\BloodRequest;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class BloodSupplyDemandChart extends ChartWidget
{
    protected static ?string $heading = 'रक्त आपूर्ति एवं मांग (Blood Supply vs Demand)';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => Carbon::now()->subMonths($i));

        $requestCounts = $months->map(fn ($month) =>
            BloodRequest::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count()
        )->toArray();

        $donorCounts = $months->map(fn ($month) =>
            BloodDonor::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->count()
        )->toArray();

        $labels = $months->map(fn ($month) => $month->translatedFormat('M Y'))->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'रक्त अनुरोध (Blood Requests)',
                    'data' => $requestCounts,
                    'borderColor' => '#ef4444',
                    'backgroundColor' => 'rgba(239, 68, 68, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
                [
                    'label' => 'नए रक्तदाता (New Donors)',
                    'data' => $donorCounts,
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34, 197, 94, 0.1)',
                    'fill' => true,
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
