@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h2>Edit Course</h2>
    <form action="{{ route('courses.update', $course->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $course->name) }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description', $course->description) }}</textarea>
        @error('description') <p>{{ $message }}</p> @enderror

        <label for="duration">Duration (weeks)</label>
        <input id="duration" name="duration" type="number" min="1" value="{{ old('duration', $course->duration) }}" required>
        @error('duration') <p>{{ $message }}</p> @enderror

        <label for="fee">Fee</label>
        <input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee) }}" required>
        @error('fee') <p>{{ $message }}</p> @enderror

        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty" required>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty') <p>{{ $message }}</p> @enderror

        <input type="hidden" name="is_active" value="0">
        <label>
            <input name="is_active" type="checkbox" value="1" @checked((string) old('is_active', (int) $course->is_active) === '1')>
            Active
        </label>
        @error('is_active') <p>{{ $message }}</p> @enderror

        <p><button type="submit">Update Course</button></p>
    </form>
    <p><a href="{{ route('courses.show', $course->id) }}">Cancel</a></p>
@endsection
