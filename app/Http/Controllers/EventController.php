<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'month' => ['nullable', 'date_format:Y-m'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $events = Event::publicUpcoming()
            ->filter($filters['month'] ?? null, $filters['location'] ?? null)
            ->withCount('registrations')
            ->orderBy('starts_at')
            ->paginate(9)
            ->withQueryString();

        $locations = Event::publicUpcoming()->distinct()->orderBy('location')->pluck('location');

        return view('events.index', compact('events', 'locations'));
    }

    public function show(Event $event)
    {
        abort_unless($event->isPublicUpcoming(), 404);

        $event->loadCount('registrations');

        return view('events.show', compact('event'));
    }
}
