<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use Carbon\Carbon;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::orderBy('event_date', 'asc');

        // AJAX search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->get();

        // Return JSON for AJAX search requests
        if ($request->ajax()) {
            return response()->json([
                'html' => view('events.partials.table-rows', compact('events'))->render()
            ]);
        }

        return view('events.index', compact('events'));
    }

    public function past()
    {
        $events = Event::where('event_date', '<', Carbon::now())
                        ->orderBy('event_date', 'desc')
                        ->get();

        return view('events.past', compact('events'));
    }

    public function create()
    {
        return view('events.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'         => 'required',
            'description'   => 'required',
            'event_date'    => 'required|date',
            'start_time'    => 'required',
            'location'      => 'required',
            'max_attendees' => 'nullable|integer|min:1',
        ]);

        // Combine date and time into a single datetime
        $eventDateTime = $request->event_date . ' ' . $request->start_time;

        Event::create([
            'title'         => $request->title,
            'description'   => $request->description,
            'event_date'    => $eventDateTime,
            'location'      => $request->location,
            'max_attendees' => $request->max_attendees,
        ]);

        return redirect()->route('events.index')
                         ->with('success', 'Event created successfully!');
    }

    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title'         => 'required',
            'description'   => 'required',
            'event_date'    => 'required|date',
            'start_time'    => 'required',
            'location'      => 'required',
            'max_attendees' => 'nullable|integer|min:1',
        ]);

        // Combine date and time into a single datetime
        $eventDateTime = $request->event_date . ' ' . $request->start_time;

        $event->update([
            'title'         => $request->title,
            'description'   => $request->description,
            'event_date'    => $eventDateTime,
            'location'      => $request->location,
            'max_attendees' => $request->max_attendees,
        ]);

        return redirect()->route('events.index')
                         ->with('success', 'Event updated successfully!');
    }

    public function destroy(Request $request, Event $event)
    {
        $event->delete();

        // Return JSON for AJAX delete requests
        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Event deleted successfully!'
            ]);
        }

        return redirect()->route('events.index')
                         ->with('success', 'Event deleted successfully!');
    }

    public function join(Request $request, Event $event)
    {
        $user = auth()->user();

        if ($event->users()->where('user_id', $user->id)->exists()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'You have already joined this event.'], 422);
            }
            return back()->with('error', 'You have already joined this event.');
        }

        if ($event->max_attendees && $event->users()->count() >= $event->max_attendees) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'This event is full.'], 422);
            }
            return back()->with('error', 'This event is full.');
        }

        $event->users()->attach($user->id, [
            'status'        => 'registered',
            'registered_at' => Carbon::now(),
        ]);

        $joined = $event->users()->count();
        $max    = $event->max_attendees;
        $pct    = $max ? min(100, round(($joined / $max) * 100)) : 0;

        if ($request->ajax()) {
            return response()->json([
                'success'   => true,
                'message'   => 'You joined "' . $event->title . '"!',
                'joined'    => $joined,
                'max'       => $max,
                'pct'       => $pct,
                'has_joined' => true,
            ]);
        }

        return back()->with('success', 'You have joined "' . $event->title . '" successfully!');
    }

    public function leave(Request $request, Event $event)
    {
        $user = auth()->user();

        if (!$event->users()->where('user_id', $user->id)->exists()) {
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => 'You are not registered for this event.'], 422);
            }
            return back()->with('error', 'You are not registered for this event.');
        }

        $event->users()->detach($user->id);

        $joined = $event->users()->count();
        $max    = $event->max_attendees;
        $pct    = $max ? min(100, round(($joined / $max) * 100)) : 0;

        if ($request->ajax()) {
            return response()->json([
                'success'    => true,
                'message'    => 'You left "' . $event->title . '".',
                'joined'     => $joined,
                'max'        => $max,
                'pct'        => $pct,
                'has_joined' => false,
            ]);
        }

        return back()->with('success', 'You have left "' . $event->title . '".');
    }

    // AJAX: live notification count for dashboard
    public function notifications()
    {
        $events = Event::where('event_date', '>=', Carbon::now())
                        ->orderBy('event_date', 'asc')
                        ->take(5)
                        ->get()
                        ->map(fn($e) => [
                            'id'       => $e->id,
                            'title'    => $e->title,
                            'joined'   => $e->users()->count(),
                            'date'     => Carbon::parse($e->event_date)->format('M d, Y'),
                        ]);

        return response()->json([
            'events' => $events,
            'total'  => Event::count(),
        ]);
    }
}