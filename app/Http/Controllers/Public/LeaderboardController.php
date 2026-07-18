<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BloodDonor;
use App\Models\Volunteer;
use Inertia\Inertia;

class LeaderboardController extends Controller
{
    public function index()
    {
        // 1. Get Top Donors with user and badges loaded
        $topDonors = BloodDonor::query()
            ->with(['user.badges', 'user'])
            ->where('total_donations', '>', 0)
            ->orderByDesc('total_donations')
            ->take(10)
            ->get()
            ->map(function ($donor, $index) {
                return [
                    'rank' => $index + 1,
                    'name' => $donor->user->name ?? 'Anonymous Donor',
                    'city' => $donor->user->city ?? 'Unknown',
                    'blood_group' => $donor->blood_group->value ?? '',
                    'total_donations' => $donor->total_donations,
                    'badges' => $donor->user->badges->map(fn($b) => [
                        'name' => $b->name,
                        'icon' => $b->icon,
                        'description' => $b->description,
                    ]) ?? [],
                ];
            });

        // 2. Get Top Volunteers with user details
        $topVolunteers = Volunteer::query()
            ->with('user')
            ->active()
            ->where('total_hours', '>', 0)
            ->orderByDesc('total_hours')
            ->take(10)
            ->get()
            ->map(function ($volunteer, $index) {
                return [
                    'rank' => $index + 1,
                    'name' => $volunteer->user->name ?? 'Anonymous Volunteer',
                    'city' => $volunteer->user->city ?? 'Unknown',
                    'total_hours' => (float) $volunteer->total_hours,
                    'total_tasks' => $volunteer->total_tasks ?? 0,
                    'joined_at' => $volunteer->joined_at ? $volunteer->joined_at->format('M Y') : 'N/A',
                ];
            });

        // 3. Compute overall trust metrics for impact display
        $globalStats = [
            'total_donations' => BloodDonor::sum('total_donations'),
            'total_volunteer_hours' => round(Volunteer::sum('total_hours'), 1),
            'total_active_volunteers' => Volunteer::active()->count(),
            'total_active_donors' => BloodDonor::count(),
        ];

        return Inertia::render('Leaderboard/Index', [
            'topDonors' => $topDonors,
            'topVolunteers' => $topVolunteers,
            'globalStats' => $globalStats,
        ]);
    }
}
