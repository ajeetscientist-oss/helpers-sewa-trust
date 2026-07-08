<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BloodDonor;
use App\Models\Donation;
use App\Models\Project;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ImpactController extends Controller
{
    public function index()
    {
        $stats = [
            'total_donors' => BloodDonor::count(),
            'total_volunteers' => Volunteer::count(),
            'total_projects' => Project::count(),
            'total_donations_inr' => Donation::where('status', \App\Enums\DonationStatus::SUCCESS->value)->sum('amount'),
            'lives_impacted' => BloodDonor::count() * 3 + Project::count() * 150, // Approximation algorithm
        ];

        // We can also fetch the latest annual reports if we had a document model,
        // but for now we'll pass an empty array or static links.
        $annualReports = [
            ['year' => '2025-2026', 'url' => '#', 'size' => '2.4 MB'],
            ['year' => '2024-2025', 'url' => '#', 'size' => '1.8 MB'],
        ];

        return Inertia::render('Impact/Index', [
            'stats' => $stats,
            'annualReports' => $annualReports,
        ]);
    }
}
