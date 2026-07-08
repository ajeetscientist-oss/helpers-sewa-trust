<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Services\BloodDonation\BloodSearchService;
use App\Services\BloodDonation\BloodRequestService;
use App\Http\Resources\DonorResource;
use App\Http\Resources\BloodRequestResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BloodDonationController extends Controller
{
    public function __construct(
        private BloodSearchService $searchService,
        private BloodRequestService $requestService
    ) {}

    public function index()
    {
        $stats = $this->requestService->getRequestStats();
        
        return Inertia::render('BloodDonation/Index', [
            'stats' => $stats
        ]);
    }

    public function search(Request $request)
    {
        $filters = $request->only(['blood_group', 'city', 'district', 'state', 'pincode', 'include_compatible']);
        
        $donors = [];
        if ($request->hasAny(['blood_group', 'city', 'district', 'state', 'pincode'])) {
             $paginator = $this->searchService->search($filters);
             $donors = DonorResource::collection($paginator);
        }

        return Inertia::render('BloodDonation/Search', [
            'filters' => $filters,
            'donors' => $donors,
        ]);
    }

    public function camps()
    {
        // TODO: Fetch active camps
        return Inertia::render('BloodDonation/Camps', [
            'camps' => []
        ]);
    }
}
