@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <h2>Student Details</h2>
    <dl>
        <dt>ID</dt><dd>{{ $student->id }}</dd>
        <dt>Name</dt><dd>{{ $student->name }}</dd>
        <dt>Email</dt><dd>{{ $student->email }}</dd>
        <dt>Phone</dt><dd>{{ $student->phone }}</dd>
        <dt>Address</dt><dd>{{ $student->address ?: 'Not provided' }}</dd>
        <dt>Date of birth</dt><dd>{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not provided' }}</dd>
        <dt>Created at</dt><dd>{{ $student->created_at }}</dd>
        <dt>Updated at</dt><dd>{{ $student->updated_at }}</dd>
    </dl>
    <p><a href="{{ route('students.edit', $student->id) }}">Edit Student</a></p>
    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
@endsection
