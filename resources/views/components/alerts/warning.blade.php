@props(['title', 'text'])

<div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>{{ $title }}</strong> {{ $text }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
    </button>
</div>
