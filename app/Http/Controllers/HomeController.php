<?php

namespace App\Http\Controllers;

use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        // Fetch only active events, ordered by date
        $events = Event::where('status', true)
            ->orderBy('date', 'asc')
            ->get();

        return view('landing_page', compact('events'));
    }
}
