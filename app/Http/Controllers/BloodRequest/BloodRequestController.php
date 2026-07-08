<?php

namespace App\Http\Controllers\BloodRequest;

use App\Http\Controllers\Controller;
use App\Http\Requests\BloodDonor\StoreBloodRequestRequest;
use App\Services\BloodDonation\BloodRequestService;
use App\Http\Resources\BloodRequestResource;
use App\Models\BloodRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BloodRequestController extends Controller
{
    public function __construct(
        private BloodRequestService $requestService
    ) {}

    public function index()
    {
        $requests = $this->requestService->getActiveRequests();

        return Inertia::render('BloodDonation/Requests/Index', [
            'requests' => BloodRequestResource::collection($requests)
        ]);
    }

    public function create()
    {
        return Inertia::render('BloodDonation/Requests/Create');
    }

    public function store(StoreBloodRequestRequest $request)
    {
        $bloodRequest = $this->requestService->createRequest(
            $request->user(), 
            $request->validated()
        );

        return redirect()->route('blood-requests.show', $bloodRequest->uuid)
            ->with('success', 'रक्त का अनुरोध सफलतापूर्वक दर्ज कर लिया गया है।');
    }

    public function show(BloodRequest $bloodRequest)
    {
        $bloodRequest->load('user');

        return Inertia::render('BloodDonation/Requests/Show', [
            'bloodRequest' => new BloodRequestResource($bloodRequest)
        ]);
    }

    public function myRequests(Request $request)
    {
        $requests = $request->user()->bloodRequests()->latest()->paginate(10);

        return Inertia::render('BloodDonation/Requests/MyRequests', [
            'requests' => BloodRequestResource::collection($requests)
        ]);
    }
}
