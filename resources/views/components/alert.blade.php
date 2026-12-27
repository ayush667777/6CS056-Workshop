@props(['type' => 'success', 'message' => null])

@php
    $alertMessage = $message ?? session($type);
@endphp

@if ($alertMessage)
    <div {{ $attributes->merge(['class' => "alert alert-{$type}"]) }} role="{{ $type === 'success' ? 'status' : 'alert' }}">
        {{ $alertMessage }}
    </div>
@endif
