<div class="fi-stat-card">
    <div class="fi-stat-card-header">
        <span class="fi-stat-label">{{ $label }}</span>

        @if(!empty($icon))
            <span class="fi-stat-icon">{{ $icon }}</span>
        @endif
    </div>

    <div class="fi-stat-number">
        {{ $value ?? 0 }}
    </div>

    @if(!empty($description))
        <p class="fi-stat-description">
            {{ $description }}
        </p>
    @endif
</div>
