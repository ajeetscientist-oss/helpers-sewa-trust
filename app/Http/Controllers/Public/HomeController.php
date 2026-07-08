<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BloodDonor;
use App\Models\Volunteer;
use App\Models\Project;
use App\Models\BloodRequest;
use App\Models\BloodCamp;
use App\Models\News;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Live Stats
        $stats = [
            'total_donors' => BloodDonor::count(),
            'total_volunteers' => Volunteer::count(),
            'total_projects' => Project::count(),
        ];

        // 2. Active Critical Blood Request (Latest)
        $emergencyRequest = BloodRequest::where('urgency', \App\Enums\Urgency::CRITICAL->value)
            ->whereIn('status', [
                \App\Enums\BloodRequestStatus::PENDING->value,
                \App\Enums\BloodRequestStatus::PARTIALLY_FULFILLED->value
            ])
            ->where('required_before', '>', now())
            ->latest()
            ->first();

        // 3. Top 3 Featured Projects
        $featuredProjects = Project::where('status', \App\Enums\ProjectStatus::ACTIVE->value)
            ->latest()
            ->take(3)
            ->get();

        // 4. Top 3 Upcoming or Recent Blood Camps
        $camps = BloodCamp::whereIn('status', [
            \App\Enums\CampStatus::UPCOMING->value,
            \App\Enums\CampStatus::ONGOING->value
        ])
        ->orderBy('date', 'asc')
        ->take(3)
        ->get();

        if ($camps->isEmpty()) {
            $camps = BloodCamp::where('status', \App\Enums\CampStatus::COMPLETED->value)
                ->orderBy('date', 'desc')
                ->take(3)
                ->get();
        }

        // 5. Latest 3 News/Updates
        $news = News::latest()
            ->take(3)
            ->get();

        return Inertia::render('Home', [
            'stats' => $stats,
            'emergencyRequest' => $emergencyRequest,
            'featuredProjects' => $featuredProjects,
            'camps' => $camps,
            'news' => $news,
        ]);
    }
}
