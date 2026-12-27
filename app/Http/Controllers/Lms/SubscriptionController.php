<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Lms\Enrollment;
use App\Models\Lms\Payment;
use App\Models\Lms\Subscription;
use App\Models\Lms\SubscriptionPlan;
use App\Services\Lms\AccessService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function plans(): JsonResponse
    {
        return response()->json(SubscriptionPlan::with('courses:id,title,slug')->where('is_active', true)->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'slug' => 'nullable|string|max:160|unique:lms_subscription_plans,slug',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'currency' => 'required|string|size:3',
            'billing_interval' => 'required|in:weekly,monthly,quarterly,yearly',
            'interval_count' => 'sometimes|integer|min:1',
            'trial_days' => 'sometimes|integer|min:0',
            'is_active' => 'sometimes|boolean',
            'course_ids' => 'sometimes|array',
            'course_ids.*' => 'exists:lms_courses,id',
        ]);
            abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        $plan = SubscriptionPlan::create($data);
        $plan->courses()->sync($data['course_ids'] ?? []);
        return response()->json($plan->load('courses'), 201);
    }

    public function subscribe(Request $request): JsonResponse
    {
        $data = $request->validate([
            'subscription_plan_id' => 'required|exists:lms_subscription_plans,id',
            'provider' => 'sometimes|string|max:40',
        ]);

        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($data['subscription_plan_id']);

        $subscription = DB::transaction(function () use ($request, $plan, $data) {
            $subscription = Subscription::create([
                'user_id' => $request->user()->id,
                'subscription_plan_id' => $plan->id,
                'status' => 'pending',
                'gateway' => $data['provider'] ?? 'manual',
            ]);

            Payment::create([
                'user_id' => $request->user()->id,
                'subscription_id' => $subscription->id,
                'provider' => $data['provider'] ?? 'manual',
                'status' => 'pending',
                'amount' => $plan->price,
                'currency' => $plan->currency,
            ]);
            return $subscription;
        });

        return response()->json([
            'subscription' => $subscription,
            'checkout' => 'Create a provider checkout and return its redirect URL; confirm it only through the signed webhook.',
        ], 202);
    }

    public function purchase(Request $request): JsonResponse
    {
        $data = $request->validate(['course_id' => 'required|exists:lms_courses,id']);
        $course = \App\Models\Lms\Course::where('status', 'published')->findOrFail($data['course_id']);

        $payment = Payment::create([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
            'provider' => 'manual',
            'status' => 'pending',
            'amount' => $course->price,
            'currency' => $course->currency,
        ]);

        return response()->json(['payment' => $payment, 'checkout' => 'Payment confirmation is required before course access'], 202);
    }

    public function confirmPayment(Request $request, Payment $payment, AccessService $access): JsonResponse
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $data = $request->validate([
            'provider_payment_id' => 'nullable|string|max:255',
            'provider_payload' => 'nullable|array',
        ]);

        DB::transaction(function () use ($payment, $data, $access) {
            $payment->update(array_merge($data, ['status' => 'paid', 'paid_at' => now()]));

            if ($payment->subscription) {
                $subscription = $payment->subscription;
                $subscription->update([
                    'status' => 'active',
                    'gateway_subscription_id' => $data['provider_payment_id'] ?? $subscription->gateway_subscription_id,
                    'starts_at' => now(),
                    'ends_at' => $subscription->plan->billing_interval === 'yearly'
                        ? now()->addYear()
                        : now()->addMonth(),
                ]);
                $access->enrollFromSubscription($subscription->user, $subscription);
            }

            if ($payment->course) {
                Enrollment::updateOrCreate(
                    ['user_id' => $payment->user_id, 'course_id' => $payment->course_id],
                    ['status' => 'active', 'source' => 'direct', 'enrolled_at' => now()] 
                );
            }
        });

        return response()->json($payment->fresh());
    }

    public function show(SubscriptionPlan $plan): JsonResponse
    {
        return response()->json($plan->load('courses:id,title,slug'));
    }

    public function update(Request $request, SubscriptionPlan $plan): JsonResponse
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $data = $request->validate([
            'name' => 'sometimes|required|string|max:120',
            'slug' => 'sometimes|string|max:160|unique:lms_subscription_plans,slug,' . $plan->id,
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'currency' => 'sometimes|required|string|size:3',
            'billing_interval' => 'sometimes|required|in:weekly,monthly,quarterly,yearly',
            'interval_count' => 'sometimes|integer|min:1',
            'trial_days' => 'sometimes|integer|min:0',
            'is_active' => 'sometimes|boolean',
            'course_ids' => 'sometimes|array',
            'course_ids.*' => 'exists:lms_courses,id',
        ]);

        if (array_key_exists('course_ids', $data)) {
            $plan->courses()->sync($data['course_ids']);
            unset($data['course_ids']);
        }

        $plan->update($data);
        return response()->json($plan->fresh('courses'));
    }

    public function destroy(Request $request, SubscriptionPlan $plan): JsonResponse
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $plan->delete();
        return response()->json(['message' => 'Subscription plan deleted']);
    }
}
