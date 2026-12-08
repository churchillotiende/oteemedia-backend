@props(['title', 'text'])

<div class="alert alert-secondary alert-dismissible fade show" role="alert">
    <strong>{{ $title }}</strong> {{ $text }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
    </button>
</div>
