<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Volunteer\StoreVolunteerRequest;
use App\Services\Volunteer\VolunteerService;
use App\Enums\VolunteerAvailability;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VolunteerController extends Controller
{
    public function __construct(
        protected VolunteerService $volunteerService
    ) {}

    public function index()
    {
        return Inertia::render('Volunteer/Index');
    }

    public function apply()
    {
        if (auth()->check() && auth()->user()->volunteer) {
            return redirect()->route('volunteer.dashboard')
                ->with('info', 'आप पहले से ही स्वयंसेवक के रूप में पंजीकृत हैं। (You are already registered as a volunteer.)');
        }

        return Inertia::render('Volunteer/Apply', [
            'availabilities' => array_map(function ($case) {
                return [
                    'value' => $case->value,
                    'label' => match ($case->value) {
                        'weekdays' => 'सप्ताह के दिन (Weekdays)',
                        'weekends' => 'सप्ताहांत (Weekends)',
                        'anytime' => 'कभी भी (Anytime)',
                        'on_call' => 'बुलाने पर (On Call)',
                        default => $case->value,
                    },
                ];
            }, VolunteerAvailability::cases()),
            'skills' => [
                'First Aid / CPR',
                'Teaching / Education',
                'Event Management',
                'Fundraising',
                'Content Writing',
                'Social Media',
                'Graphic Design',
                'Driving',
                'Cooking / Food Distribution',
                'Disaster Relief',
                'Tree Plantation',
                'Counselling',
            ]
        ]);
    }

    public function store(StoreVolunteerRequest $request)
    {
        $this->volunteerService->registerVolunteer(
            $request->user(),
            $request->validated()
        );

        return redirect()->route('volunteer.dashboard')
            ->with('success', 'स्वयंसेवक के रूप में आपका पंजीकरण सफल रहा। (Successfully registered as a volunteer.)');
    }
}
