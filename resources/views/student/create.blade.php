<x-layouts.app title="Create Student">
    <h2>Create Student</h2>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <x-students.form />
        <p><button type="submit">Create Student</button></p>
    </form>
    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
</x-layouts.app>
