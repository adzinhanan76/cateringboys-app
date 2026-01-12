@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success small mb-4']) }} role="alert">
        <i class="fas fa-check-circle me-1"></i> {{ $status }}
    </div>
@endif