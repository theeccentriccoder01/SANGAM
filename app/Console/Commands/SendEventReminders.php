<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use App\Models\Event;
use App\Models\Notification;

class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders {--hours=24 : Hours before event to send reminders}';
    protected $description = 'Send reminder notifications for upcoming events';

    public function handle()
    {
        $hours = (int) $this->option('hours');
        if ($hours <= 0) { $hours = 24; }

        $now = now();
        $windowStart = $now->copy();
        $windowEnd = $now->copy()->addHours($hours);

        // Without RSVP/attendees, we approximate: notify followers of event creators for upcoming active events.
        $events = Event::active()
            ->whereBetween('date', [$windowStart->format('Y-m-d'), $windowEnd->format('Y-m-d')])
            ->orderBy('date')
            ->get();

        $countNotified = 0;
        foreach ($events as $event) {
            try {
                $isLocal = in_array(env('APP_ENV', 'production'), ['local','development'], true) || app()->environment(['local','development']);
                $notifyAll = $isLocal && config('app_settings.features.events_dev_notify_all');
                if ($notifyAll) {
                    $recipientIds = \App\Models\User::query()->whereNull('deleted_at')->pluck('id');
                } else {
                    if (!$event->created_by) { continue; }
                    $recipientIds = \App\Models\Follow::where('following_id', $event->created_by)
                        ->where('status', 'accepted')
                        ->pluck('follower_id');
                }
                if ($recipientIds->isEmpty()) { continue; }
                $title = 'Reminder: ' . $event->title . ' on ' . $event->formatted_date;
                $msg = trim(($event->location ? ('At ' . $event->location . '. ') : '') . 'Starts at ' . $event->time);
                $actionUrl = url('/events');
                $nowTs = now();
                $rows = [];
                foreach ($recipientIds as $uid) {
                    $rows[] = [
                        'user_id' => $uid,
                        'type' => 'event.reminder',
                        'title' => $title,
                        'message' => $msg,
                        'data' => json_encode(['event_id' => $event->id]),
                        'action_url' => $actionUrl,
                        'created_at' => $nowTs,
                        'updated_at' => $nowTs,
                    ];
                }
                if (!empty($rows)) {
                    Notification::insert($rows);
                    $countNotified += count($rows);
                }
            } catch (\Throwable $e) {
                Log::warning('Failed sending reminders for event '.$event->id.': '.$e->getMessage());
            }
        }

        $this->info('Event reminders sent: ' . $countNotified);
        return self::SUCCESS;
    }
}
