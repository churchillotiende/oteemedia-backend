<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lms_courses', function (Blueprint $table) {
            $table->string('subtitle')->nullable()->after('title');
            $table->string('language', 10)->default('en')->after('level');
            $table->unsignedInteger('estimated_duration_minutes')->nullable()->after('language');
            $table->json('learning_objectives')->nullable()->after('description');
            $table->json('requirements')->nullable()->after('learning_objectives');
            $table->json('target_audience')->nullable()->after('requirements');
            $table->string('welcome_message')->nullable()->after('thumbnail_path');
            $table->string('congratulations_message')->nullable()->after('welcome_message');
        });

        Schema::table('lms_lessons', function (Blueprint $table) {
            $table->string('video_provider')->nullable()->after('video_url');
            $table->string('video_asset_id')->nullable()->after('video_provider');
            $table->boolean('is_published')->default(true)->after('publish_at');
        });

        Schema::create('lms_lesson_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('lms_lessons')->cascadeOnDelete();
            $table->string('name');
            $table->string('resource_type')->default('file');
            $table->string('storage_disk')->nullable();
            $table->string('storage_path')->nullable();
            $table->string('external_url')->nullable();
            $table->unsignedInteger('file_size_bytes')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lms_quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->unique()->constrained('lms_lessons')->cascadeOnDelete();
            $table->unsignedInteger('passing_score')->default(70);
            $table->unsignedInteger('time_limit_minutes')->nullable();
            $table->unsignedInteger('attempt_limit')->nullable();
            $table->boolean('shuffle_questions')->default(false);
            $table->boolean('show_correct_answers')->default(true);
            $table->timestamps();
        });

        Schema::create('lms_quiz_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('lms_quizzes')->cascadeOnDelete();
            $table->string('question_type')->default('multiple_choice');
            $table->text('prompt');
            $table->json('options')->nullable();
            $table->json('correct_answer')->nullable();
            $table->text('explanation')->nullable();
            $table->unsignedInteger('points')->default(1);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('lms_quiz_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quiz_id')->constrained('lms_quizzes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('score')->default(0);
            $table->unsignedInteger('max_score')->default(0);
            $table->boolean('passed')->default(false);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['quiz_id', 'user_id']);
        });

        Schema::create('lms_quiz_attempt_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('attempt_id')->constrained('lms_quiz_attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('lms_quiz_questions')->cascadeOnDelete();
            $table->json('answer')->nullable();
            $table->boolean('is_correct')->default(false);
            $table->unsignedInteger('points_awarded')->default(0);
            $table->timestamps();
            $table->unique(['attempt_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_quiz_attempt_answers');
        Schema::dropIfExists('lms_quiz_attempts');
        Schema::dropIfExists('lms_quiz_questions');
        Schema::dropIfExists('lms_quizzes');
        Schema::dropIfExists('lms_lesson_resources');

        Schema::table('lms_lessons', function (Blueprint $table) {
            $table->dropColumn(['video_provider', 'video_asset_id', 'is_published']);
        });

        Schema::table('lms_courses', function (Blueprint $table) {
            $table->dropColumn([
                'subtitle', 'language', 'estimated_duration_minutes', 'learning_objectives',
                'requirements', 'target_audience', 'welcome_message', 'congratulations_message',
            ]);
        });
    }
};
