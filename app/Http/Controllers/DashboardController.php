<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Show dashboard
     */
    public function index()
    {
        $user  = Auth::user();
        $today = Carbon::today()->toDateString();

        if ($user->role === 'admin') {
            // Admin stats
            $totalEvents         = Event::count();
            $pendingEvents       = Event::where('status', 'pending')->get();
            $approvedEvents      = Event::where('status', 'approved')->get();
            $pendingEventsCount  = $pendingEvents->count();
            $approvedEventsCount = $approvedEvents->count();

            // Upcoming events
            $upcomingEvents      = Event::where('status', 'approved')
                                        ->whereDate('event_date', '>=', $today)
                                        ->orderBy('event_date', 'asc')
                                        ->orderBy('event_time', 'asc')
                                        ->get();
            $upcomingEventsCount = $upcomingEvents->count();

            return view('dashboard', compact(
                'user',
                'totalEvents',
                'pendingEvents',
                'approvedEvents',
                'pendingEventsCount',
                'approvedEventsCount',
                'upcomingEvents',
                'upcomingEventsCount'
            ));
        }

        // Regular user dashboard: all their events
        $events = Event::where('user_id', $user->id)
                       ->orderBy('event_date', 'desc')
                       ->orderBy('event_time', 'desc')
                       ->get();

        $userEventCount = $events->count();

        return view('dashboard', compact('user', 'events', 'userEventCount'));
    }

    /**
     * Store new event for user
     */
    public function submitEvent(Request $request)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:255',
            'contact'        => 'required|string|max:20',
            'event_type'     => 'required|string|max:255',
            'event_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:event_date',
            'event_time'     => 'required|string|max:50',
            'event_location' => 'required|string|max:255',
        ]);

        Event::create([
            'user_id'        => Auth::id(),
            'name'           => $request->name,
            'address'        => $request->address,
            'contact'        => $request->contact,
            'event_type'     => $request->event_type,
            'event_date'     => $request->event_date,
            'end_date'       => $request->end_date,
            'event_time'     => $request->event_time,
            'event_location' => $request->event_location,
            'payment'        => $request->payment ?? 0, // ✅ Added
            'status'         => 'pending',
        ]);

        return redirect()->back()->with('success', 'Event submitted successfully!');
    }

    /**
     * Admin approve event
     */
    public function approveEvent($id)
    {
        $event = Event::findOrFail($id);

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $event->status = 'approved';
        $event->save();

        return redirect()->back()->with('success', 'Event approved successfully!');
    }

    /**
     * Admin delete event
     */
    public function deleteEvent($id)
    {
        $event = Event::findOrFail($id);

        if (Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $event->delete();

        return redirect()->back()->with('success', 'Event deleted successfully!');
    }

    /**
     * Show edit form
     */
    public function editEvent($id)
    {
        $event = Event::findOrFail($id);

        if (Auth::user()->id !== $event->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        return view('events.edit', compact('event'));
    }

    /**
     * Update event
     */
    public function updateEvent(Request $request, $id)
    {
        $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:255',
            'contact'        => 'required|string|max:20',
            'event_type'     => 'required|string|max:255',
            'event_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:event_date',
            'event_time'     => 'required|string|max:50',
            'event_location' => 'required|string|max:255',
            'payment'        => 'nullable|numeric',

        ]);

        $event = Event::findOrFail($id);

        if (Auth::user()->id !== $event->user_id && Auth::user()->role !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        $event->update($request->only([
            'name',
            'address',
            'contact',
            'event_type',
            'event_date',
            'end_date',
            'event_time',
            'event_location'
        ]));

        return redirect()->route('dashboard')->with('success', 'Event updated successfully.');
    }
}
