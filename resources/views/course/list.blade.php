@php($isAdmin = auth()->user()->isAdmin())

<x-layouts.app title="Courses">
    <h1>{{ $isAdmin ? 'All Courses' : 'My Courses' }}</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Duration</th>
                    <th>Fee</th>
                    <th>Difficulty</th>
                    <th>Active</th>
                    @if($isAdmin)
                        <th>Owner</th>
                    @endif
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($courses as $course)
                    <tr>
                        <td>{{ $course->id }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->duration }} weeks</td>
                        <td>{{ number_format($course->fee, 2) }}</td>
                        <td>{{ $course->difficulty }}</td>
                        <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        @if($isAdmin)
                            <td>{{ $course->user->name }}</td>
                        @endif
                        <td>
                            <a href="{{ route('courses.show', $course) }}">View</a>
                            <a href="{{ route('courses.edit', $course) }}">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 8 : 7 }}">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
