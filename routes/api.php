<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Lms\CategoryController;
use App\Http\Controllers\Lms\CourseController;
use App\Http\Controllers\Lms\InstructorController;
use App\Http\Controllers\Lms\LessonController;
use App\Http\Controllers\Lms\ModuleController;
use App\Http\Controllers\Lms\SubscriptionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('lms')->group(function () {
    Route::get('categories', [CategoryController::class, 'index']);
    Route::get('categories/{category}', [CategoryController::class, 'show']);
    Route::get('instructors', [InstructorController::class, 'index']);
    Route::get('instructors/{instructor}', [InstructorController::class, 'show']);
    Route::get('courses', [CourseController::class, 'index']);
    Route::get('courses/{course}', [CourseController::class, 'show']);
    Route::get('courses/{course}/modules', [ModuleController::class, 'index']);
    Route::get('modules/{module}', [ModuleController::class, 'show']);
    Route::get('modules/{module}/lessons', [LessonController::class, 'index']);
    Route::get('subscription-plans', [SubscriptionController::class, 'plans']);
    Route::get('subscription-plans/{plan}', [SubscriptionController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('categories', [CategoryController::class, 'store']);
        Route::put('categories/{category}', [CategoryController::class, 'update']);
        Route::delete('categories/{category}', [CategoryController::class, 'destroy']);

        Route::post('instructors', [InstructorController::class, 'store']);
        Route::put('instructors/{instructor}', [InstructorController::class, 'update']);
        Route::delete('instructors/{instructor}', [InstructorController::class, 'destroy']);

        Route::post('courses', [CourseController::class, 'store']);
        Route::put('courses/{course}', [CourseController::class, 'update']);
        Route::delete('courses/{course}', [CourseController::class, 'destroy']);
        Route::post('courses/{course}/modules', [ModuleController::class, 'store']);
        Route::put('modules/{module}', [ModuleController::class, 'update']);
        Route::delete('modules/{module}', [ModuleController::class, 'destroy']);
        Route::post('modules/{module}/lessons', [LessonController::class, 'store']);
        Route::put('lessons/{lesson}', [LessonController::class, 'update']);
        Route::delete('lessons/{lesson}', [LessonController::class, 'destroy']);
        Route::post('lessons/{lesson}/complete', [LessonController::class, 'complete']);

        Route::post('subscription-plans', [SubscriptionController::class, 'store']);
        Route::put('subscription-plans/{plan}', [SubscriptionController::class, 'update']);
        Route::delete('subscription-plans/{plan}', [SubscriptionController::class, 'destroy']);
        Route::post('subscriptions', [SubscriptionController::class, 'subscribe']);
        Route::post('course-purchases', [SubscriptionController::class, 'purchase']);
        Route::post('payments/{payment}/confirm', [SubscriptionController::class, 'confirmPayment']);
    });
});
