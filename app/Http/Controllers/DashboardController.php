<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::withCount('users')->latest();

        // AJAX search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // If searching, show all matching results, otherwise just show 3
        $events = $request->filled('search') 
            ? $query->get() 
            : $query->take(3)->get();

        // Return JSON for AJAX search requests
        if ($request->ajax()) {
            return response()->json([
                'html' => view('dashboard-events-partial', compact('events'))->render()
            ]);
        }

        return view('dashboard', compact('events'));
    }
}