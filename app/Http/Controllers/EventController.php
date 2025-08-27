<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    // Show all available events
    public function index()
    {
        $userId = auth()->id();

        // Eager load pivot table to check if user has registered
        $events = Event::with(['users' => function($q) use ($userId) {
            $q->where('user_id', $userId);
        }])->orderBy('start_date', 'asc')->paginate(10);

        return view('events.index', compact('events'));
    }


    // Show my registered events
    public function myEvents()
    {
        $events = Auth::user()->events()->orderBy('start_date', 'asc')->paginate(10);
        return view('events.my-events', compact('events'));
    }

    // Register user for event
    public function register(Event $event)
    {
        $user = Auth::user();

        if (!$user->events->contains($event->id)) {
            $user->events()->attach($event->id);
        }

        return redirect()->route('user.events.my-events')->with('success', 'You have registered for the event.');
    }
}
