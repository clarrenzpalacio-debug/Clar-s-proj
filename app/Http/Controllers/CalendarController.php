<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Carbon\Carbon;

class CalendarController extends Controller
{
    public function index()
    {
        $upcomingEvents = Event::where('event_date', '>=', Carbon::now())
                               ->orderBy('event_date', 'asc')
                               ->get();

        $pastEvents = Event::where('event_date', '<', Carbon::now())
                           ->orderBy('event_date', 'desc')
                           ->get();

        return view('calendar', compact('upcomingEvents', 'pastEvents'));
    }
}