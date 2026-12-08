<?php

namespace App\Jobs;

use App\Mail\TimerPaused as MailTimerPaused;
use App\Models\TimeEntry;
use App\Models\User;
use App\Notifications\TimerPaused;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Log;
use Mail;
use Notification;

class StopTimerJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $time_entry_id;

    /**
     * Create a new job instance.
     *
     * @param  int  $time_entry_id
     */
    public function __construct($time_entry_id)
    {
        $this->time_entry_id = $time_entry_id;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Fetch the timeEntry that needs to be stopped
        $timeEntry = TimeEntry::query()->findOrFail($this->time_entry_id);

        // If the time entry exists and is currently running, stop it
        if ($timeEntry !== null && $timeEntry->isRunning()) {
            $timeEntry->pause();

            Log::info("Timer paused for user {$timeEntry->user_id} after  3 hours.");

            $user = User::query()
                ->findOrFail($timeEntry->user_id); // Assuming you have a user relationship on the TimeEntry model
            Notification::send($user, new TimerPaused($this->time_entry_id));
            Mail::to($user->email)->send(new MailTimerPaused($timeEntry));
        }
    }
}
