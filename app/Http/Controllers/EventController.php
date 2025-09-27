<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class EventController extends Controller
{
    /**
     * Show dashboard for admin or user
     */
    public function index()
    {
        $user = Auth::user();
        $today = Carbon::today()->toDateString();

        if ($user->role === 'admin') {
            $pendingEvents       = Event::where('status', 'pending')->with('user')->get();
            $approvedEvents      = Event::where('status', 'approved')->with('user')->get();
            $upcomingEvents      = Event::where('status', 'approved')
                                        ->whereDate('event_date', '>=', $today)
                                        ->orderBy('event_date', 'asc')
                                        ->orderBy('event_time', 'asc')
                                        ->get();

            // ✅ Completed events → end_date before today
            $completedEvents     = Event::where('status', 'approved')
                                        ->whereDate('end_date', '<', $today)
                                        ->orderBy('end_date', 'desc')
                                        ->get();

            $totalEvents         = Event::count();
            $pendingEventsCount  = $pendingEvents->count();
            $approvedEventsCount = $approvedEvents->count();
            $upcomingEventsCount = $upcomingEvents->count();
            $completedEventsCount = $completedEvents->count();

            return view('dashboard', compact(
                'user',
                'pendingEvents',
                'approvedEvents',
                'upcomingEvents',
                'completedEvents',       // ✅ Added completed events
                'totalEvents',
                'pendingEventsCount',
                'approvedEventsCount',
                'upcomingEventsCount',
                'completedEventsCount'   // ✅ Count for dashboard stats
            ));
        }

        // Normal user → show only their own events
        $events = Event::where('user_id', $user->id)
                       ->orderBy('event_date', 'desc')
                       ->get();

        return view('dashboard', compact('user', 'events'));
    }

    /**
     * Show form to create a new event
     */
    public function create()
    {
        return view('events.create');
    }

    /**
     * Store a new event
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:255',
            'contact'        => 'required|string|max:20',
            'event_type'     => 'required|string|max:255',
            'event_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:event_date',
            'event_time'     => 'required|string|max:50',
            'event_location' => 'required|string|max:255',
            'payment'        => 'nullable|numeric|min:0',
        ]);

        Event::create([
            'user_id'        => Auth::id(),
            'name'           => $validated['name'],
            'address'        => $validated['address'],
            'contact'        => $validated['contact'],
            'event_type'     => $validated['event_type'],
            'event_date'     => $validated['event_date'],
            'end_date'       => $validated['end_date'],
            'event_time'     => $validated['event_time'],
            'event_location' => $validated['event_location'],
            'payment'        => $validated['payment'] ?? 0,
            'status'         => 'pending',
        ]);

        return redirect()->route('dashboard')->with('success', 'Event submitted successfully!');
    }

    /**
     * View a single event (Admin or Owner)
     */
    public function view($id)
    {
        $event = Event::with('user')->findOrFail($id);

        if (Auth::user()->role !== 'admin' && $event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('events.view', compact('event'));
    }

    /**
     * Show edit form (Admin or Owner)
     */
    public function edit($id)
    {
        $event = Event::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('events.edit', compact('event'));
    }

    /**
     * Update event (Admin or Owner)
     */
    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'address'        => 'required|string|max:255',
            'contact'        => 'required|string|max:20',
            'event_type'     => 'required|string|max:255',
            'event_date'     => 'required|date',
            'end_date'       => 'required|date|after_or_equal:event_date',
            'event_time'     => 'required|string|max:50',
            'event_location' => 'required|string|max:255',
            'payment'        => 'nullable|numeric|min:0',
        ]);

        $event->update([
            'name'           => $validated['name'],
            'address'        => $validated['address'],
            'contact'        => $validated['contact'],
            'event_type'     => $validated['event_type'],
            'event_date'     => $validated['event_date'],
            'end_date'       => $validated['end_date'],
            'event_time'     => $validated['event_time'],
            'event_location' => $validated['event_location'],
            'payment'        => $validated['payment'] ?? 0,
        ]);

        return redirect()->route('dashboard')->with('success', 'Event updated successfully!');
    }

    /**
     * Approve event (Admin only)
     */
    public function approve($id)
    {
        if (Auth::user()->role !== 'admin') abort(403);

        $event = Event::findOrFail($id);
        $event->status = 'approved';
        $event->save();

        return redirect()->back()->with('success', 'Event approved successfully!');
    }

    /**
     * Soft Delete event (Admin or Owner)
     */
    public function destroy($id)
    {
        $event = Event::findOrFail($id);

        if (Auth::user()->role !== 'admin' && $event->user_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        $event->delete(); // Soft delete

        if (request()->ajax()) {
            return response()->json(['success' => true, 'message' => 'Event deleted successfully!']);
        }

        return redirect()->route('dashboard')->with('success', 'Event deleted successfully!');
    }
}
