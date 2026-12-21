<aside class="fi-sidebar" id="fi-sidebar">

            <a href="{{ route('mdrrmo.index') }}" class="fi-brand">
                <span class="fi-brand-mark">F</span>

                <span class="fi-brand-text">
                    <strong>FloodIntel</strong>
                    <small>Disaster Monitoring</small>
                </span>
            </a>

            <div class="fi-sidebar-label">
                MUNICIPAL OPERATIONS
            </div>

            <nav class="fi-nav" aria-label="Main navigation">

                <a href="{{ route('mdrrmo.index') }}" class="{{ request()->routeIs('mdrrmo.index') ? 'active' : '' }}"
                    <span class="fi-nav-icon">⌂</span>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('mdrrmo.map') }}" class="{{ request()->routeIs('mdrrmo.map') ? 'active' : '' }}"
                    <span class="fi-nav-icon">◎</span>
                    <span>Flood Map</span>
                </a>

                {{-- SitRep Management --}}
                <details class="fi-nav-group" {{ request()->routeIs('mdrrmo.sitreps')
    || request()->routeIs('sitrep.generate*')
    || request()->routeIs('sitreps.*')
    ? 'open' : '' }}>

                    <summary>
                        <span class="fi-nav-icon">▤</span>
                        <span>SitRep Management</span>
                        <span class="fi-nav-chevron"></span>
                    </summary>

                    <div class="fi-subnav">

                        <a href="{{ route('mdrrmo.sitreps') }}" class="{{ request()->routeIs('mdrrmo.sitreps') ? 'active' : '' }}">
                            Barangay SitReps
                        </a>

                        <a href="{{ route('sitreps.index') }}" class="{{ request()->routeIs('sitreps.index')
    || request()->routeIs('sitreps.preview')
    || request()->routeIs('sitreps.pdf*')
    || request()->routeIs('sitreps.doc') ? 'active' : '' }}">
                            Municipal SitReps
                        </a>
                    </div>
                </details>

                {{-- Priority Monitoring --}}
                <details class="fi-nav-group" {{ request()->routeIs('mdrrmo.priority.*') ? 'open' : '' }}>

                    <summary>
                        <span class="fi-nav-icon">⚑</span>
                        <span>Priority Monitoring</span>
                        <span class="fi-nav-chevron"></span>
                    </summary>

                    <div class="fi-subnav">

                        <a href="{{ route('mdrrmo.priority.evacuations') }}" class="{{ request()->routeIs('mdrrmo.priority.evacuations') ? 'active' : '' }}">
                            Evacuation List
                        </a>

                        <a href="{{ route('mdrrmo.priority.vulnerable-residents') }}" class="{{ request()->routeIs('mdrrmo.priority.vulnerable-residents') ? 'active' : '' }}">
                            Vulnerable Residents
                        </a>

                        <a href="{{ route('mdrrmo.priority.deepest-locations') }}" class="{{ request()->routeIs('mdrrmo.priority.deepest-locations') ? 'active' : '' }}">
                            Deepest Locations
                        </a>
                    </div>
                </details>

                {{-- Personnel --}}
                <div class="fi-sidebar-label">
                    ADMINISTRATION
                </div>

                <a href="{{ route('mdrrmo.officers.index') }}" class="{{ request()->routeIs('mdrrmo.officers.*') ? 'active' : '' }}"
                    <span class="fi-nav-icon">♙</span>
                    <span>BDRRMO Officers</span>
                </a>

                <a href="{{ route('mdrrmo.profile.index') }}"
                   class="{{ request()->routeIs('mdrrmo.profile.*') ? 'active' : '' }}">
                    <span class="fi-nav-icon">◉</span>
                    <span>My Profile</span>
                </a>
            </nav>

            @include('layouts.partials.sidebar-account', [
                'roleLabel' => 'MDRRMO Officer'
            ])

        </aside>

