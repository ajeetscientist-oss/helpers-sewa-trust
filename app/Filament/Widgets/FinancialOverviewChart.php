<?php

namespace App\Filament\Widgets;

use App\Models\Donation;
use App\Models\Project;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class FinancialOverviewChart extends ChartWidget
{
    protected static ?string $heading = 'वित्तीय अवलोकन (Financial Overview)';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    protected static ?string $maxHeight = '300px';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn ($i) => Carbon::now()->subMonths($i));

        $donationAmounts = $months->map(fn ($month) =>
            round(Donation::whereYear('created_at', $month->year)
                ->whereMonth('created_at', $month->month)
                ->sum('amount'))
        )->toArray();

        $projectSpending = $months->map(fn ($month) =>
            round(Project::whereYear('start_date', $month->year)
                ->whereMonth('start_date', $month->month)
                ->sum('spent'))
        )->toArray();

        $labels = $months->map(fn ($month) => $month->translatedFormat('M Y'))->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'प्राप्त दान (Donations Received)',
                    'data' => $donationAmounts,
                    'backgroundColor' => 'rgba(245, 158, 11, 0.7)',
                    'borderColor' => '#f59e0b',
                    'borderWidth' => 2,
                ],
                [
                    'label' => 'परियोजना व्यय (Project Spending)',
                    'data' => $projectSpending,
                    'backgroundColor' => 'rgba(100, 116, 139, 0.7)',
                    'borderColor' => '#64748b',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
