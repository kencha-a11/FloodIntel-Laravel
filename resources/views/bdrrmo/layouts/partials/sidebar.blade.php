<aside class="fi-sidebar" id="fi-sidebar">

            {{-- Brand --}}
            <a href="{{ route('bdrrmo.dashboard') }}" class="fi-brand">
                <span class="fi-brand-mark">F</span>

                <span class="fi-brand-text">
                    <strong>FloodIntel</strong>
                    <small>BDRRMO Portal</small>
                </span>
            </a>

            {{-- Barangay Operations --}}
            <div class="fi-sidebar-label">
                BARANGAY OPERATIONS
            </div>

            <nav class="fi-nav" aria-label="Barangay operations navigation">

                <a href="{{ route('bdrrmo.dashboard') }}" class="{{ request()->routeIs('bdrrmo.dashboard') ? 'active' : '' }}"
                    <span class="fi-nav-icon">⌂</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('bdrrmo.inbox') }}" class="{{ request()->routeIs('bdrrmo.inbox') ? 'active' : '' }}"
                    <span class="fi-nav-icon">▤</span>
                    <span>Reports Inbox</span>
                </a>

                <a href="{{ route('bdrrmo.sitreps.index') }}" class="{{ request()->routeIs('bdrrmo.sitreps.*') ? 'active' : '' }}"
                    <span class="fi-nav-icon">▧</span>
                    <span>Barangay SitReps</span>
                </a>
            </nav>

            @include('layouts.partials.sidebar-account', [
                'roleLabel' => 'BDRRMO Officer'
            ])

        </aside>
