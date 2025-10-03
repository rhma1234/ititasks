<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    
    public function index(): JsonResponse
    {
        $courses = Course::with(['tracks', 'students'])->paginate(10);

        return response()->json([
            'success' => true,
            'data' => $courses,
        ]);
    }
    public function store(StoreCourseRequest $request): JsonResponse
    {
        $course = Course::create($request->validated());

        if ($request->hasFile('image')) {
            $course->addMediaFromRequest('image')->toMediaCollection('course_images');
        }

        $course->load(['tracks', 'students']);

        return response()->json([
            'success' => true,
            'message' => 'Course created successfully',
            'data' => $course,
        ], 201);
    }

    public function show(Course $course): JsonResponse
    {
        $course->load(['tracks', 'students']);

        return response()->json([
            'success' => true,
            'data' => $course,
        ]);
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        if ($request->hasFile('image')) {
            $course->clearMediaCollection('course_images');
            $course->addMediaFromRequest('image')->toMediaCollection('course_images');
        }

        $course->load(['tracks', 'students']);

        return response()->json([
            'success' => true,
            'message' => 'Course updated successfully',
            'data' => $course,
        ]);
    }


    public function destroy(Course $course): JsonResponse
    {
        $course->clearMediaCollection('course_images');
        $course->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course deleted successfully',
        ]);
    }
}
