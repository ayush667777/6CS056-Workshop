<?php

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\Rule;

Route::get('/', function () {
    return view('welcome');
});

Route::prefix('students')->name('students.')->group(function () {
    Route::get('/', function () {
        return view('student.list', ['students' => Student::orderBy('id')->get()]);
    })->name('index');

    Route::get('/create', function () {
        return view('student.create');
    })->name('create');

    Route::post('/', function (Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:students,email'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
        ]);

        $student = Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', "Student {$student->name} created successfully.");
    })->name('store');

    Route::get('/{id}', function (int $id) {
        return view('student.detail', ['student' => Student::findOrFail($id)]);
    })->name('show');

    Route::get('/{id}/edit', function (int $id) {
        return view('student.edit', ['student' => Student::findOrFail($id)]);
    })->name('edit');

    Route::put('/{id}', function (Request $request, int $id) {
        $student = Student::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students', 'email')->ignore($student->id),
            ],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'date_of_birth' => ['nullable', 'date'],
        ]);

        $student->update($validated);

        return redirect()->route('students.show', $student->id)
            ->with('success', 'Student updated successfully.');
    })->name('update');

    Route::delete('/{id}', function (int $id) {
        Student::findOrFail($id)->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    })->name('destroy');
});

Route::prefix('courses')->name('courses.')->group(function () {
    Route::get('/', function () {
        return view('course.list', ['courses' => Course::orderBy('id')->get()]);
    })->name('index');

    Route::get('/create', function () {
        return view('course.create');
    })->name('create');

    Route::post('/', function (Request $request) {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['required', 'boolean'],
        ]);

        $course = Course::create($validated);

        return redirect()->route('courses.index')
            ->with('success', "Course {$course->name} created successfully.");
    })->name('store');

    Route::get('/{id}', function (int $id) {
        return view('course.detail', ['course' => Course::findOrFail($id)]);
    })->name('show');

    Route::get('/{id}/edit', function (int $id) {
        return view('course.edit', ['course' => Course::findOrFail($id)]);
    })->name('edit');

    Route::put('/{id}', function (Request $request, int $id) {
        $course = Course::findOrFail($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'duration' => ['required', 'integer', 'min:1'],
            'fee' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => ['required', 'boolean'],
        ]);

        $course->update($validated);

        return redirect()->route('courses.show', $course->id)
            ->with('success', 'Course updated successfully.');
    })->name('update');

    Route::delete('/{id}', function (int $id) {
        Course::findOrFail($id)->delete();

        return redirect()->route('courses.index')
            ->with('success', 'Course deleted successfully.');
    })->name('destroy');
});
