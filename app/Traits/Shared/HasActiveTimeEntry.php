<?php

namespace App\Traits\Shared;

use App\Models\Employee;
use App\Models\TimeEntry;
use Illuminate\Support\Facades\Auth;

trait HasActiveTimeEntry
{
    /**
     * Check if the logged-in user's latest TimeEntry does not have an end_time value.
     *
     * @return bool
     */
    public function hasActiveTimeEntry()
    {
        return static::hasActiveTimeEntry_Static();
    }

    public static function hasActiveTimeEntry_Static()
    {
        return once(function () {
            $user = Auth::user();

            // Check if the user is logged in
            if (! $user) {
                return false;
            }

            $employee = Employee::where('id', $user->employee?->id)->first();

            if (! $employee) {
                return false;
            }

            $latestTimeEntry = TimeEntry::where('user_id', $user->id)
                ->latest()
                ->first();

            return $latestTimeEntry && is_null($latestTimeEntry->end_time);
        });
    }
}
