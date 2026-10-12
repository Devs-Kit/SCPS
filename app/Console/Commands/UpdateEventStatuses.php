<?php

namespace App\Console\Commands;

use App\Models\Event;
use Illuminate\Console\Command;
use Carbon\Carbon;

class UpdateEventStatuses extends Command
{
    protected $signature = 'events:update-status';
    protected $description = 'Automatically update event statuses based on dates';

    public function handle()
    {
        $events = Event::all();
        $today = now()->startOfDay();
        $updated = 0;

        foreach ($events as $event) {
            $eventDate = Carbon::parse($event->event_date)->startOfDay();
            $newStatus = null;

            if ($eventDate->isPast()) {
                $newStatus = 'completed';
            } elseif ($eventDate->eq($today)) {
                $newStatus = 'ongoing';
            } else {
                $newStatus = 'upcoming';
            }

            if ($event->status !== $newStatus) {
                $event->status = $newStatus;
                $event->save();
                $updated++;
            }
        }

        $this->info("Updated {$updated} event(s)");
    }
}
