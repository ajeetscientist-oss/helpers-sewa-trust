<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Http\Resources\EventResource;
use Illuminate\Http\Request;
use Inertia\Inertia;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::where('status', '!=', 'cancelled')->orderBy('date', 'asc');

        if ($request->has('type') && $request->type !== '') {
            $query->where('type', $request->type);
        }

        $events = $query->paginate(9)->withQueryString();

        return Inertia::render('Events/Index', [
            'events' => EventResource::collection($events),
            'filters' => $request->only(['type']),
        ]);
    }

    public function show(string $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        return Inertia::render('Events/Show', [
            'event' => new EventResource($event),
        ]);
    }
}
