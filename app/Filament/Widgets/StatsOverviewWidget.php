<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\BloodDonor;
use App\Models\Volunteer;
use App\Models\Donation;
use App\Models\Project;
use App\Models\BloodRequest;
use Carbon\Carbon;
use Filament\Widgets\Widget;

class StatsOverviewWidget extends Widget
{
    protected static string $view = 'filament.widgets.stats-overview-widget';

    protected static ?int $sort = 1;

    protected function getViewData(): array
    {
        $currentMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();

        // 1. Users
        $totalUsers = User::count();
        $usersSparkline = $this->getSparklineData([7, 3, 4, 5, 6, 3, 5]);

        // 2. Blood Donors
        $totalDonors = BloodDonor::count();
        $donorsThisMonth = BloodDonor::where('created_at', '>=', $currentMonth)->count();
        $donorsLastMonth = BloodDonor::whereBetween('created_at', [$lastMonth, $currentMonth])->count();
        $donorTrend = $donorsLastMonth > 0
            ? round((($donorsThisMonth - $donorsLastMonth) / $donorsLastMonth) * 100)
            : ($donorsThisMonth > 0 ? 100 : 0);
        $donorsSparkline = $this->getSparklineData([3, 5, 7, 6, 8, 9, 10]);

        // 3. Volunteers
        $totalVolunteers = Volunteer::count();
        $volunteersSparkline = $this->getSparklineData([2, 4, 6, 5, 7, 8, 9]);

        // 4. Donations
        $totalDonationsAmount = Donation::sum('amount');
        $donationsThisMonth = Donation::where('created_at', '>=', $currentMonth)->sum('amount');
        $donationsLastMonth = Donation::whereBetween('created_at', [$lastMonth, $currentMonth])->sum('amount');
        $donationTrend = $donationsLastMonth > 0
            ? round((($donationsThisMonth - $donationsLastMonth) / $donationsLastMonth) * 100)
            : ($donationsThisMonth > 0 ? 100 : 0);
        $donationsSparkline = $this->getSparklineData([5, 8, 6, 9, 12, 10, 15]);

        // 5. Projects
        $activeProjects = Project::where('status', 'active')->count();
        $totalBeneficiaries = Project::sum('beneficiaries_count');
        $projectsSparkline = $this->getSparklineData([1, 2, 3, 2, 4, 3, 5]);

        return [
            'users' => [
                'count' => number_format($totalUsers),
                'sparkline' => $usersSparkline,
            ],
            'donors' => [
                'count' => number_format($totalDonors),
                'trend' => $donorTrend,
                'sparkline' => $donorsSparkline,
            ],
            'volunteers' => [
                'count' => number_format($totalVolunteers),
                'sparkline' => $volunteersSparkline,
            ],
            'donations' => [
                'amount' => '₹' . number_format($totalDonationsAmount, 0),
                'trend' => $donationTrend,
                'sparkline' => $donationsSparkline,
            ],
            'projects' => [
                'count' => number_format($activeProjects),
                'beneficiaries' => number_format($totalBeneficiaries),
                'sparkline' => $projectsSparkline,
            ],
        ];
    }

    /**
     * Generates smooth cubic-bezier SVG paths for the sparkline chart.
     */
    protected function getSparklineData(array $points, int $width = 140, int $height = 30): array
    {
        $n = count($points);
        if ($n < 2) {
            return ['path' => '', 'fillPath' => ''];
        }

        $min = min($points);
        $max = max($points);
        $range = $max - $min;
        $padding = 4;

        $coords = [];
        for ($i = 0; $i < $n; $i++) {
            $x = ($i / ($n - 1)) * $width;
            
            if ($range > 0) {
                // scale between padding and height - padding
                $y = $height - $padding - (($points[$i] - $min) / $range) * ($height - 2 * $padding);
            } else {
                $y = $height / 2;
            }
            
            $coords[] = [$x, $y];
        }

        // Generate smooth cubic bezier curves
        $path = "M " . $coords[0][0] . "," . $coords[0][1];
        for ($i = 0; $i < $n - 1; $i++) {
            $p0 = $coords[max($i - 1, 0)];
            $p1 = $coords[$i];
            $p2 = $coords[$i + 1];
            $p3 = $coords[min($i + 2, $n - 1)];

            $cp1x = $p1[0] + ($p2[0] - $p0[0]) / 6;
            $cp1y = $p1[1] + ($p2[1] - $p0[1]) / 6;
            
            $cp2x = $p2[0] - ($p3[0] - $p1[0]) / 6;
            $cp2y = $p2[1] - ($p3[1] - $p1[1]) / 6;

            $path .= " C " . number_format($cp1x, 1) . "," . number_format($cp1y, 1) . " " 
                     . number_format($cp2x, 1) . "," . number_format($cp2y, 1) . " " 
                     . number_format($p2[0], 1) . "," . number_format($p2[1], 1);
        }

        $fillPath = $path . " L {$width},{$height} L 0,{$height} Z";

        return [
            'path' => $path,
            'fillPath' => $fillPath,
        ];
    }
}

