<?php

namespace App\Http\Controllers;

use App\Enums\BloodRequestStatus;
use App\Enums\DonationStatus;
use App\Models\BloodRequest;
use App\Models\Donation;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        // Donations made by this user (financial)
        $donationsQuery = Donation::where('donor_id', $user->id);
        $totalDonated = (float) (clone $donationsQuery)
            ->where('status', DonationStatus::SUCCESS)
            ->sum('amount');
        $donationCount = (clone $donationsQuery)
            ->where('status', DonationStatus::SUCCESS)
            ->count();

        // Blood requests raised by this user
        $bloodRequestsQuery = BloodRequest::where('requested_by', $user->id);
        $openRequests = (clone $bloodRequestsQuery)
            ->whereIn('status', [BloodRequestStatus::PENDING, BloodRequestStatus::PARTIALLY_FULFILLED])
            ->count();

        // Blood donations (via donor profile)
        $bloodDonor = $user->bloodDonor;
        $bloodDonationCount = $bloodDonor ? $bloodDonor->donations()->count() : 0;

        // Volunteer engagement
        $volunteer = $user->volunteer;
        $volunteerTaskCount = $volunteer ? $volunteer->tasks()->count() : 0;

        // Recent activity feed (blood requests + donations), newest first
        $recentRequests = (clone $bloodRequestsQuery)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($r) => [
                'type' => 'blood_request',
                'title' => 'रक्त अनुरोध — ' . ($r->patient_name ?? $r->blood_group),
                'meta' => trim(($r->blood_group ?? '') . ' · ' . ($r->hospital_name ?? '')),
                'status' => $r->status?->value ?? (string) $r->status,
                'at' => $r->created_at?->toIso8601String(),
            ]);

        $recentDonations = (clone $donationsQuery)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn ($d) => [
                'type' => 'donation',
                'title' => 'दान — ₹' . number_format((float) $d->amount),
                'meta' => $d->payment_method?->label() ?? 'ऑनलाइन (Online)',
                'status' => $d->status?->value ?? (string) $d->status,
                'at' => $d->created_at?->toIso8601String(),
            ]);

        $activity = $recentRequests
            ->concat($recentDonations)
            ->sortByDesc('at')
            ->values()
            ->take(6);

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_donated' => $totalDonated,
                'donation_count' => $donationCount,
                'open_requests' => $openRequests,
                'blood_donations' => $bloodDonationCount,
                'volunteer_tasks' => $volunteerTaskCount,
            ],
            'activity' => $activity,
            'isDonor' => (bool) $bloodDonor,
        ]);
    }
}
