<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class CalendarApiController extends Controller
{
    /**
     * Return events between from/to dates (inclusive)
     * Query params:
     * - from: YYYY-MM-DD
     * - to:   YYYY-MM-DD
     * - category (optional): one of Event::categories()
     */
    public function range(Request $request)
    {
        $data = $request->validate([
            'from' => ['required','date_format:Y-m-d'],
            'to'   => ['required','date_format:Y-m-d','after_or_equal:from'],
            'category' => ['nullable','in:' . implode(',', Event::categories())],
        ]);

        $q = Event::query()->active()
            ->whereBetween('date', [$data['from'], $data['to']])
            ->orderBy('date')
            ->orderBy('time');

        if (!empty($data['category'])) {
            $q->where('category', $data['category']);
        }

        $events = $q->get(['id','title','description','date','time','location','image_url','category']);

        return response()->json([
            'ok' => true,
            'events' => $events,
        ]);
    }
}
