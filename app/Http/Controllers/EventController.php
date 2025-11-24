<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\Notification;

class EventController extends Controller
{
    // Show events on the landing page
    public function index()
    {
        $events = Event::where('status', true)
            ->orderBy('date', 'asc')
            ->get();

        return view('events.index', compact('events'));
    }

    // Show events in the admin panel
    public function adminIndex()
    {
        $events = Event::orderBy('date', 'asc')->get();

        return view('admin.events.index', compact('events'));
    }

    // Show create event form
    public function create()
    {
        return view('admin.events.create');
    }

    // Store new event in the database
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'title' => [
                    'required',
                    'string',
                    'min:3',
                    'max:255',
                    'regex:/^[a-zA-Z0-9\s\.\-\&\(\)\'\"\!\?\,\:]+$/', // Allow letters, numbers, common punctuation
                ],
                'description' => [
                    'nullable',
                    'string',
                    'max:2000',
                ],
                'date' => [
                    'required',
                    'date',
                    'after_or_equal:today', // Cannot create events in the past
                ],
                'time' => [
                    'required',
                    'date_format:H:i',
                ],
                'location' => [
                    'nullable',
                    'string',
                    'max:255',
                    'regex:/^[a-zA-Z0-9\s\.\-\,\(\)\#]+$/', // Location format validation
                ],
                'image_url' => [
                    'nullable',
                    'url',
                    'max:500',
                    'regex:/^https?:\/\/.*\.(jpg|jpeg|png|gif|webp)(\?.*)?$/i', // Valid image URL
                ],
                'category' => [
                    'required',
                    'in:' . implode(',', \App\Models\Event::categories()),
                ],
                'status' => [
                    'sometimes',
                    'boolean',
                ],
            ], [
                // Custom error messages
                'title.required' => 'Event title is required.',
                'title.min' => 'Event title must be at least 3 characters long.',
                'title.max' => 'Event title cannot exceed 255 characters.',
                'title.regex' => 'Event title contains invalid characters.',
                'description.max' => 'Event description cannot exceed 2000 characters.',
                'date.required' => 'Event date is required.',
                'date.date' => 'Please provide a valid date.',
                'date.after_or_equal' => 'Event date cannot be in the past.',
                'time.required' => 'Event time is required.',
                'time.date_format' => 'Please provide time in HH:MM format.',
                'location.max' => 'Location cannot exceed 255 characters.',
                'location.regex' => 'Location contains invalid characters.',
                'image_url.url' => 'Please provide a valid URL for the image.',
                'image_url.max' => 'Image URL cannot exceed 500 characters.',
                'image_url.regex' => 'Image URL must be a valid image file (jpg, jpeg, png, gif, webp).',
                'category.required' => 'Please select a category.',
                'category.in' => 'Invalid category selection.',
                'status.boolean' => 'Status must be true or false.',
            ]);

            $event = Event::create([
                'title' => $validatedData['title'],
                'description' => $validatedData['description'],
                'date' => $validatedData['date'],
                'time' => $validatedData['time'],
                'location' => $validatedData['location'],
                'image_url' => $validatedData['image_url'],
                'category' => $validatedData['category'],
                'status' => $validatedData['status'] ?? true,
                'created_by' => Auth::id(), // Set the creator
            ]);

            // Notify interested users about the new event.
            // Default: followers of the creator; in local/dev with feature flag or explicit request param, broadcast to all users.
            try {
                $now = now();
                $title = "New event: " . $event->title;
                $msg = str((string) ($validatedData['description'] ?? 'New event has been created'))->limit(120);
                $actionUrl = url('/events'); // No event show route; link to events list

                // Determine dev-broadcast
                $isLocal = in_array(env('APP_ENV', 'production'), ['local','development'], true) || app()->environment(['local','development']);
                $notifyAll = ($isLocal && config('app_settings.features.events_dev_notify_all')) || $request->boolean('dev_notify_all');

                if ($notifyAll) {
                    $userIds = \App\Models\User::query()->whereNull('deleted_at')->pluck('id');
                } else {
                    $userIds = collect();
                    $creatorId = $event->created_by;
                    if ($creatorId) {
                        $userIds = \App\Models\Follow::where('following_id', $creatorId)
                            ->where('status', 'accepted')
                            ->pluck('follower_id');
                    }
                }

                if ($userIds->count() > 0) {
                    $rows = [];
                    foreach ($userIds as $uid) {
                        $rows[] = [
                            'user_id' => $uid,
                            'type' => 'event.created',
                            'title' => $title,
                            'message' => (string) $msg,
                            'data' => json_encode(['event_id' => $event->id]),
                            'action_url' => $actionUrl,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                    Notification::insert($rows);
                }
            } catch (\Throwable $e) {
                // ignore notification failure on create
            }

            return redirect()->route('admin.events.index')->with('success', "Event '{$event->title}' created successfully.");

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Event creation failed: '.$e->getMessage());

            return back()->withErrors(['general' => 'Failed to create event. Please try again.'])->withInput();
        }
    }

    // Show edit event form
    public function edit(Event $event)
    {
        return view('admin.events.edit', compact('event'));
    }

    // Update event details
    public function update(Request $request, Event $event)
    {
        try {
            $validatedData = $request->validate([
                'title' => [
                    'required',
                    'string',
                    'min:3',
                    'max:255',
                    'regex:/^[a-zA-Z0-9\s\.\-\&\(\)\'\"\!\?\,\:]+$/', // Allow letters, numbers, common punctuation
                ],
                'description' => [
                    'nullable',
                    'string',
                    'max:2000',
                ],
                'date' => [
                    'required',
                    'date',
                    'after_or_equal:today', // Cannot set events to past dates
                ],
                'time' => [
                    'required',
                    'date_format:H:i',
                ],
                'location' => [
                    'nullable',
                    'string',
                    'max:255',
                    'regex:/^[a-zA-Z0-9\s\.\-\,\(\)\#]+$/', // Location format validation
                ],
                'image_url' => [
                    'nullable',
                    'url',
                    'max:500',
                    'regex:/^https?:\/\/.*\.(jpg|jpeg|png|gif|webp)(\?.*)?$/i', // Valid image URL
                ],
                'category' => [
                    'required',
                    'in:' . implode(',', \App\Models\Event::categories()),
                ],
                'status' => [
                    'sometimes',
                    'boolean',
                ],
            ], [
                // Custom error messages
                'title.required' => 'Event title is required.',
                'title.min' => 'Event title must be at least 3 characters long.',
                'title.max' => 'Event title cannot exceed 255 characters.',
                'title.regex' => 'Event title contains invalid characters.',
                'description.max' => 'Event description cannot exceed 2000 characters.',
                'date.required' => 'Event date is required.',
                'date.date' => 'Please provide a valid date.',
                'date.after_or_equal' => 'Event date cannot be in the past.',
                'time.required' => 'Event time is required.',
                'time.date_format' => 'Please provide time in HH:MM format.',
                'location.max' => 'Location cannot exceed 255 characters.',
                'location.regex' => 'Location contains invalid characters.',
                'image_url.url' => 'Please provide a valid URL for the image.',
                'image_url.max' => 'Image URL cannot exceed 500 characters.',
                'image_url.regex' => 'Image URL must be a valid image file (jpg, jpeg, png, gif, webp).',
                'category.required' => 'Please select a category.',
                'category.in' => 'Invalid category selection.',
                'status.boolean' => 'Status must be true or false.',
            ]);

            $event->update([
                'title' => $validatedData['title'],
                'description' => $validatedData['description'],
                'date' => $validatedData['date'],
                'time' => $validatedData['time'],
                'location' => $validatedData['location'],
                'image_url' => $validatedData['image_url'],
                'category' => $validatedData['category'],
                'status' => $validatedData['status'] ?? $event->status,
            ]);

            // Notify interested users about the update.
            // NOTE: Attendees/RSVPs are not modeled; by default, notify followers of the creator.
            // In local/dev, when feature flag enabled, broadcast to all active users to simplify verification.
            try {
                $now = now();
                $title = "Event updated: " . $event->title;
                $msg = str((string) ($validatedData['description'] ?? 'Details updated'))->limit(120);
                $actionUrl = url('/events'); // No event show route; link to events list

                // Determine dev-broadcast: either local/dev app env with feature flag, or explicit query param dev_notify_all=1 (safe for local testing only)
                $isLocal = in_array(env('APP_ENV', 'production'), ['local','development'], true) || app()->environment(['local','development']);
                $notifyAll = ($isLocal && config('app_settings.features.events_dev_notify_all')) || request()->boolean('dev_notify_all');
                if ($notifyAll) {
                    $userIds = \App\Models\User::query()->whereNull('deleted_at')->pluck('id');
                } else {
                    $userIds = collect();
                    $creatorId = $event->created_by;
                    if ($creatorId) {
                        $userIds = \App\Models\Follow::where('following_id', $creatorId)
                            ->where('status', 'accepted')
                            ->pluck('follower_id');
                    }
                }

                if ($userIds->count() > 0) {
                    $rows = [];
                    foreach ($userIds as $uid) {
                        $rows[] = [
                            'user_id' => $uid,
                            'type' => 'event.updated',
                            'title' => $title,
                            'message' => (string) $msg,
                            'data' => json_encode(['event_id' => $event->id]),
                            'action_url' => $actionUrl,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                    Notification::insert($rows);
                }
            } catch (\Throwable $e) {
                // ignore notification failure
            }

            return redirect()->route('admin.events.index')->with('success', "Event '{$event->title}' updated successfully.");

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Event update failed: '.$e->getMessage());

            return back()->withErrors(['general' => 'Failed to update event. Please try again.'])->withInput();
        }
    }

    // Delete an event
    public function destroy(Event $event)
    {
        try {
            $eventTitle = $event->title;

            // Check if user has permission to delete this event
            if (Auth::id() !== $event->created_by && ! Auth::user()->is_admin) {
                return redirect()->back()->withErrors(['delete' => 'You can only delete events you created.']);
            }

            $event->delete();

            return redirect()->route('admin.events.index')->with('success', "Event '{$eventTitle}' deleted successfully.");

        } catch (\Exception $e) {
            Log::error('Event deletion failed: '.$e->getMessage());

            return redirect()->back()->withErrors(['delete' => 'Failed to delete event. Please try again.']);
        }
    }
}
