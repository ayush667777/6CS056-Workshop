<x-layouts.app title="Edit Student">
    <h2>Edit Student</h2>
    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        <x-students.form :student="$student" />
        <p><button type="submit">Update Student</button></p>
    </form>
    <p><a href="{{ route('students.show', $student) }}">Cancel</a></p>
</x-layouts.app>
