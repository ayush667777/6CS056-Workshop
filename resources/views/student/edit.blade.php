@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <h2>Edit Student</h2>
    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $student->name) }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone', $student->phone) }}" required>
        @error('phone') <p>{{ $message }}</p> @enderror

        <label for="address">Address</label>
        <textarea id="address" name="address">{{ old('address', $student->address) }}</textarea>
        @error('address') <p>{{ $message }}</p> @enderror

        <label for="date_of_birth">Date of birth</label>
        <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
        @error('date_of_birth') <p>{{ $message }}</p> @enderror

        <p><button type="submit">Update Student</button></p>
    </form>
    <p><a href="{{ route('students.show', $student->id) }}">Cancel</a></p>
@endsection
