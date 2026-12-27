<x-layouts.app title="Home">
    <h2>Training Institute Management System</h2>
    <p>Manage student and course records from one place.</p>
    <p><a class="button" href="{{ route('students.index') }}">Manage Students</a></p>
    <p><a class="button" href="{{ route('courses.index') }}">Manage Courses</a></p>
</x-layouts.app>
