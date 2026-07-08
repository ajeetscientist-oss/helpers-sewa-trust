<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DonationHistoryController extends Controller
{
    public function index(Request $request)
    {
        $donations = $request->user()
            ->donations()
            ->with('campaign')
            ->orderByDesc('donated_at')
            ->paginate(10);

        return Inertia::render('Donor/DonationHistory', [
            'donations' => $donations,
        ]);
    }
}
