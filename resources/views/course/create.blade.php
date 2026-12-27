<x-layouts.app title="Create Course">
    <h2>Create Course</h2>
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <x-courses.form />
        <p><button type="submit">Create Course</button></p>
    </form>
    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
</x-layouts.app>
