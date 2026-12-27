<?php

namespace App\Http\Controllers\Lms;

use App\Http\Controllers\Controller;
use App\Models\Lms\Instructor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Instructor::with('user:id,first_name,surname,email')->get());
    }

    public function show(Instructor $instructor): JsonResponse
    {
        return response()->json($instructor->load(['user:id,first_name,surname,email', 'courses:id,title,slug,status']));
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $data = $request->validate([
            'user_id' => 'required|exists:users,id|unique:lms_instructors,user_id',
            'headline' => 'nullable|string|max:180',
            'bio' => 'nullable|string',
            'avatar_path' => 'nullable|string|max:255',
            'social_links' => 'nullable|array',
        ]);
        return response()->json(Instructor::create($data), 201);
    }

    public function update(Request $request, Instructor $instructor): JsonResponse
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $data = $request->validate([
            'headline' => 'nullable|string|max:180',
            'bio' => 'nullable|string',
            'avatar_path' => 'nullable|string|max:255',
            'social_links' => 'nullable|array',
        ]);
        $instructor->update($data);
        return response()->json($instructor->fresh('user'));
    }

    public function destroy(Request $request, Instructor $instructor): JsonResponse
    {
        abort_unless($request->user()?->hasAnyRole(['admin', 'lms-admin', 'LMS Administrator', 'Administrator', 'super-admin']), 403);
        $instructor->delete();
        return response()->json(['message' => 'Instructor deleted']);
    }
}
