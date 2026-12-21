<aside class="fi-sidebar" id="fi-sidebar">

    <div class="fi-brand">
        <a href="{{ route('field-reports.index') }}" class="fi-brand-text">
            <strong>FloodIntel</strong>
            <small>Field Reporter Portal</small>
        </a>
    </div>

    <div class="fi-sidebar-label">FIELD OPERATIONS</div>

    <nav class="fi-nav" aria-label="Field Reporter navigation">

        <a href="{{ route('field-reports.index') }}"
           class="{{ request()->routeIs('field-reports.index') ? 'active' : '' }}">
            <span class="fi-nav-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('field-reports.index') }}#new-report">
            <span class="fi-nav-icon">＋</span>
            <span>New Report</span>
        </a>

        <a href="{{ route('field-reports.index') }}#my-reports">
            <span class="fi-nav-icon">▤</span>
            <span>My Reports</span>
        </a>

        <a href="{{ route('field-reports.index') }}#profile">
            <span class="fi-nav-icon">♙</span>
            <span>My Profile</span>
        </a>

    </nav>

    @include('layouts.partials.sidebar-account', [
        'roleLabel' => 'Field Reporter'
    ])

</aside>
