<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    /**
     * Admin sees every course; a normal user sees only their own.
     */
    public function index(Request $request)
    {
        $courses = $request->user()->isAdmin()
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    /**
     * Search courses by name while preserving role-based scoping.
     */
    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $query = $request->user()->isAdmin()
            ? Course::with('user')->latest()
            : $request->user()->courses()->latest();

        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        return response()->json($query->get());
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        // The owner comes from the logged-in user, never from the browser.
        $course = $request->user()->courses()->create($request->validate($this->rules()));

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    /**
     * Validation rules shared by store() and update().
     * user_id is not listed, so it can never be submitted by the browser.
     */
    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}
