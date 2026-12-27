@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <h2>Create Student</h2>
    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required>
        @error('name') <p>{{ $message }}</p> @enderror

        <label for="email">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        @error('email') <p>{{ $message }}</p> @enderror

        <label for="phone">Phone</label>
        <input id="phone" name="phone" type="text" value="{{ old('phone') }}" required>
        @error('phone') <p>{{ $message }}</p> @enderror

        <label for="address">Address</label>
        <textarea id="address" name="address">{{ old('address') }}</textarea>
        @error('address') <p>{{ $message }}</p> @enderror

        <label for="date_of_birth">Date of birth</label>
        <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}">
        @error('date_of_birth') <p>{{ $message }}</p> @enderror

        <p><button type="submit">Create Student</button></p>
    </form>
    <p><a href="{{ route('students.index') }}">Back to Students</a></p>
@endsection
