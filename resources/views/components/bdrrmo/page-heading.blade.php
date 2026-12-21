<div class="fi-page-heading">
    <div class="fi-page-heading-content">
        <h2>{{ $title }}</h2>

        @if(!empty($description))
            <p>{{ $description }}</p>
        @endif
    </div>

    @if(isset($actions))
        <div class="fi-page-heading-actions">
            {{ $actions }}
        </div>
    @endif
</div>
