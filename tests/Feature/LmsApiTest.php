<?php

namespace Tests\Feature;

use App\Models\Lms\Category;
use App\Models\Lms\Course;
use App\Models\Lms\Lesson;
use App\Models\Lms\Module;
use App\Models\Lms\SubscriptionPlan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LmsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_and_subscription_plans_are_available(): void
    {
        $category = Category::create(['name' => 'Technology', 'slug' => 'technology', 'is_active' => true]);
        Course::create([
            'category_id' => $category->id,
            'title' => 'Laravel Fundamentals',
            'slug' => 'laravel-fundamentals',
            'status' => 'published',
            'level' => 'beginner',
            'price' => 100,
            'currency' => 'USD',
        ]);
        SubscriptionPlan::create([
            'name' => 'Pro Monthly',
            'slug' => 'pro-monthly',
            'price' => 25,
            'currency' => 'USD',
            'billing_interval' => 'monthly',
            'is_active' => true,
        ]);

        $this->getJson('/api/lms/courses')->assertOk()->assertJsonFragment(['title' => 'Laravel Fundamentals']);
        $this->getJson('/api/lms/subscription-plans')->assertOk()->assertJsonFragment(['slug' => 'pro-monthly']);
    }

    public function test_unpaid_user_cannot_view_paid_lesson_content(): void
    {
        $category = Category::create(['name' => 'Business', 'slug' => 'business', 'is_active' => true]);
        $course = Course::create([
            'category_id' => $category->id,
            'title' => 'Paid Course',
            'slug' => 'paid-course',
            'status' => 'published',
            'level' => 'beginner',
            'price' => 50,
            'currency' => 'USD',
        ]);
        $module = Module::create(['course_id' => $course->id, 'title' => 'Introduction']);
        $lesson = Lesson::create([
            'module_id' => $module->id,
            'title' => 'Paid Lesson',
            'type' => 'text',
            'content' => 'private course content',
            'is_free_preview' => false,
        ]);

        $this->getJson("/api/lms/lessons/{$lesson->id}")
            ->assertForbidden();
    }
}
