<x-layouts.app title="Edit Course">
    <h2>Edit Course</h2>
    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        <x-courses.form :course="$course" />
        <p><button type="submit">Update Course</button></p>
    </form>
    <p><a href="{{ route('courses.show', $course) }}">Cancel</a></p>
</x-layouts.app>
