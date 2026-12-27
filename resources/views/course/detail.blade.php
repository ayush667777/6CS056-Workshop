@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <h2>Course Details</h2>
    <dl>
        <dt>ID</dt><dd>{{ $course->id }}</dd>
        <dt>Name</dt><dd>{{ $course->name }}</dd>
        <dt>Description</dt><dd>{{ $course->description ?: 'Not provided' }}</dd>
        <dt>Duration (weeks)</dt><dd>{{ $course->duration }}</dd>
        <dt>Fee</dt><dd>{{ $course->fee }}</dd>
        <dt>Difficulty</dt><dd>{{ $course->difficulty }}</dd>
        <dt>Active</dt><dd>{{ $course->is_active ? 'Yes' : 'No' }}</dd>
        <dt>Created at</dt><dd>{{ $course->created_at }}</dd>
        <dt>Updated at</dt><dd>{{ $course->updated_at }}</dd>
    </dl>
    <p><a href="{{ route('courses.edit', $course->id) }}">Edit Course</a></p>
    <p><a href="{{ route('courses.index') }}">Back to Courses</a></p>
@endsection
