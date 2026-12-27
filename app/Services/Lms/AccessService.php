<?php

namespace App\Services\Lms;

use App\Models\Lms\Course;
use App\Models\Lms\Enrollment;
use App\Models\Lms\Subscription;
use App\Models\User;

class AccessService
{
    public function canAccessCourse(User $user, Course $course): bool
    {
        $direct = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->exists();

        if ($direct) {
            return true;
        }

        return Subscription::with('plan.courses')
            ->where('user_id', $user->id)
            ->where('status', 'active')
            ->where(function ($query) {
                $query->whereNull('ends_at')->orWhere('ends_at', '>', now());
            })
            ->get()
            ->contains(fn (Subscription $subscription) => $subscription->plan
                ?->courses
                ->contains('id', $course->id));
    }

    public function enrollFromSubscription(User $user, Subscription $subscription): void
    {
        if (! $subscription->isActive() || ! $subscription->plan) {
            return;
        }

        foreach ($subscription->plan->courses as $course) {
            Enrollment::updateOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                ['subscription_id' => $subscription->id, 'status' => 'active', 'source' => 'subscription', 'enrolled_at' => now()] 
            );
        }
    }
}
