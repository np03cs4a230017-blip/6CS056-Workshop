<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Course\StoreCourseRequest;
use App\Http\Requests\Course\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    /**
     * Display a listing of courses.
     * GET /api/courses -> 200 OK
     */
    public function index()
    {
        $courses = Course::all();

        return CourseResource::collection($courses);
    }

    /**
     * Store a newly created course.
     * POST /api/courses -> 201 Created (422 on validation error)
     */
    public function store(StoreCourseRequest $request)
    {
        $course = Course::create($request->validated());

        // fresh() reloads database defaults such as is_active
        return (new CourseResource($course->fresh()))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified course.
     * GET /api/courses/{course} -> 200 OK (404 if not found)
     */
    public function show(Course $course)
    {
        return new CourseResource($course);
    }

    /**
     * Update the specified course.
     * PUT/PATCH /api/courses/{course} -> 200 OK (422 / 404)
     */
    public function update(
        UpdateCourseRequest $request,
        Course $course
    ) {
        $course->update($request->validated());

        return new CourseResource($course->fresh());
    }

    /**
     * Remove the specified course.
     * DELETE /api/courses/{course} -> 204 No Content
     */
    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return response()->json(null, 204);
    }
}
