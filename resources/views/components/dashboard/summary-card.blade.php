@props(['title', 'icon', 'value'])
<div class="card dash-widget">
    <div class="card-body">
        <span class="dash-widget-icon"><i class="{{ $icon }}"></i></span>
        <div class="dash-widget-info">
            <h3>{{ $value }}</h3>
            <span>{{ $title }}</span>
        </div>
    </div>
</div>
