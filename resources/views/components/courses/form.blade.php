@props(['course' => null])

@php
    $course ??= new \App\Models\Course(['is_active' => true]);
@endphp

<x-form-input name="name" label="Name" :value="$course->name" required maxlength="255" />
<x-form-textarea name="description" label="Description" :value="$course->description" maxlength="5000" />
<x-form-input name="duration" label="Duration (weeks)" type="number" :value="$course->duration" min="1" required />
<x-form-input name="fee" label="Fee" type="number" :value="$course->fee" min="0" max="99999999.99" step="0.01" required />

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select class="form-control" id="difficulty" name="difficulty" required>
        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty) === $level)>{{ $level }}</option>
        @endforeach
    </select>
    @error('difficulty')
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
</div>

<div class="form-group">
    <input type="hidden" name="is_active" value="0">
    <label for="is_active">
        <input
            id="is_active"
            name="is_active"
            type="checkbox"
            value="1"
            @checked((string) old('is_active', (int) $course->is_active) === '1')>
        Active
    </label>
    @error('is_active')
        <p class="field-error" role="alert">{{ $message }}</p>
    @enderror
</div>
