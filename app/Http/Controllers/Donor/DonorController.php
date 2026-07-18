<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\BloodDonor\StoreDonorRequest;
use App\Services\BloodDonation\DonorService;
use App\Http\Resources\DonorResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DonorController extends Controller
{
    public function __construct(
        private DonorService $donorService
    ) {}

    public function create(Request $request)
    {
        $user = $request->user();
        if ($user->hasRole('Blood Donor')) {
            return redirect()->route('donor.dashboard');
        }

        return Inertia::render('BloodDonation/Register');
    }

    public function store(StoreDonorRequest $request)
    {
        $this->donorService->registerDonor($request->user(), $request->validated());

        return redirect()->route('donor.dashboard')
            ->with('success', 'रक्तदाता के रूप में सफलतापूर्वक पंजीकरण हो गया है।');
    }

    public function dashboard(Request $request)
    {
        $donor = $request->user()->bloodDonor;
        
        if (!$donor) {
            return redirect()->route('donor.register');
        }

        $donor->load('user.badges');

        return Inertia::render('BloodDonation/Dashboard', [
            'donor' => new DonorResource($donor)
        ]);
    }

    public function toggleAvailability(Request $request)
    {
        $validated = $request->validate([
            'is_available' => 'required|boolean'
        ]);

        $this->donorService->updateAvailability(
            $request->user()->bloodDonor, 
            $validated['is_available']
        );

        return back()->with('success', 'आपकी उपलब्धता स्थिति अपडेट कर दी गई है।');
    }
}
