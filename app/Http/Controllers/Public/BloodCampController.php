<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BloodCamp;
use App\Models\BloodDonor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BloodCampController extends Controller
{
    public function index()
    {
        $camps = BloodCamp::whereIn('status', ['Upcoming', 'Active'])
            ->orderBy('camp_date', 'asc')
            ->paginate(10);

        return Inertia::render('BloodDonation/Camps/Index', [
            'camps' => $camps
        ]);
    }

    public function show(BloodCamp $camp)
    {
        return Inertia::render('BloodDonation/Camps/Show', [
            'camp' => $camp
        ]);
    }

    public function scanner(BloodCamp $camp)
    {
        // Must be authorized to manage the camp.
        // Assuming user is an Admin or Creator.
        if (request()->user()->id !== $camp->created_by && !request()->user()->hasRole('Admin')) {
            abort(403, 'Unauthorized action.');
        }

        return Inertia::render('BloodDonation/Camps/Scanner', [
            'camp' => $camp
        ]);
    }

    public function checkIn(Request $request, BloodCamp $camp)
    {
        if ($request->user()->id !== $camp->created_by && !$request->user()->hasRole('Admin')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'donor_uuid' => 'required|uuid|exists:blood_donors,uuid',
        ]);

        $donor = BloodDonor::where('uuid', $validated['donor_uuid'])->firstOrFail();

        // Check if already checked in
        if ($camp->attendees()->where('blood_donor_id', $donor->id)->exists()) {
            return back()->with('error', 'रक्तदाता पहले से ही चेक-इन कर चुके हैं। (Donor already checked in.)');
        }

        $camp->attendees()->attach($donor->id, [
            'checked_in_at' => now(),
            'units_donated' => 1
        ]);

        $camp->increment('actual_donors');
        $camp->increment('units_collected');

        // Record global donation (awards badge)
        app(\App\Services\BloodDonation\DonorService::class)->recordDonation($donor);

        return back()->with('success', 'चेक-इन सफल! रक्तदाता को बैज प्रदान किया गया है। (Check-in successful!)');
    }
}
