<?php

namespace App\Filament\Widgets;

use App\Models\Volunteer;
use App\Models\VolunteerTask;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VolunteerEngagementWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $activeVolunteers = Volunteer::where('is_active', true)->count();
        $totalVolunteers = Volunteer::count();

        $pendingTasks = VolunteerTask::where('status', 'pending')->count();
        $completedToday = VolunteerTask::where('status', 'completed')
            ->whereDate('updated_at', Carbon::today())
            ->count();

        $totalCompleted = VolunteerTask::where('status', 'completed')->count();
        $totalTasks = VolunteerTask::count();
        $completionRate = $totalTasks > 0 ? round(($totalCompleted / $totalTasks) * 100) : 0;

        return [
            Stat::make('सक्रिय स्वयंसेवक', number_format($activeVolunteers))
                ->description("कुल {$totalVolunteers} में से")
                ->descriptionIcon('heroicon-m-user-group')
                ->color('success')
                ->chart([3, 5, 4, 6, 7, 8, 9]),

            Stat::make('लंबित कार्य (Pending)', number_format($pendingTasks))
                ->description('आवंटित लेकिन अपूर्ण')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),

            Stat::make('आज पूर्ण (Completed Today)', number_format($completedToday))
                ->description('आज पूर्ण हुए कार्य')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('info'),

            Stat::make('पूर्णता दर (Completion)', "{$completionRate}%")
                ->description('समग्र कार्य पूर्णता')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color($completionRate >= 75 ? 'success' : ($completionRate >= 50 ? 'warning' : 'danger'))
                ->chart([20, 35, 45, 50, 60, 65, $completionRate]),
        ];
    }
}
