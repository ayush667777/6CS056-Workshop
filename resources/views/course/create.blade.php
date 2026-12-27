@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h2>Create Course</h2>
    <form action="{{ route('courses.store') }}" method="POST">
        @csrf

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <label for="description">Description</label>
        <textarea id="description" name="description">{{ old('description') }}</textarea>
        @error('description') <p>{{ $message }}</p> @enderror

        <label for="duration">Duration (weeks)</label>
        <input id="duration" name="duration" type="number" min="1" value="{{ old('duration') }}" required>
        @error('duration') <p>{{ $message }}</p> @enderror

        <label for="fee">Fee</label>
        <input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee') }}" required>
        @error('fee') <p>{{ $message }}</p> @enderror

        <label for="difficulty">Difficulty</label>
        <select id="difficulty" name="difficulty" required>
            @foreach (['Easy', 'Medium', 'Hard'] as $level)
                <option value="{{ $level }}" @selected(old('difficulty') === $level)>{{ $level }}</option>
            @endforeach
        </select>
        @error('difficulty') <p>{{ $message }}</p> @enderror

        <input type="hidden" name="is_active" value="0">
        <label>
            <input name="is_active" type="checkbox" value="1" @checked(old('is_active', '1') === '1')>
            Active
        </label>
        @error('is_active') <p>{{ $message }}</p> @enderror

        <p><button type="submit">Create Course</button></p>
    </form>
    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
@endsection
