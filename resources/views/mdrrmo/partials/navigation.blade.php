<style>
    .mdrrmo-nav {
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
        padding: 12px 16px;
        margin-bottom: 25px;
        background: #fff;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .04);
    }

    .mdrrmo-nav a,
    .mdrrmo-nav summary {
        display: block;
        padding: 10px 15px;
        color: #334155;
        text-decoration: none;
        cursor: pointer;
        border-radius: 6px;
        font-size: 14px;
    }

    .mdrrmo-nav a:hover,
    .mdrrmo-nav summary:hover {
        background: #eff6ff;
        color: #1769aa;
    }

    .mdrrmo-nav a.active {
        background: #1769aa;
        color: white;
    }

    .mdrrmo-nav details {
        position: relative;
    }

    .mdrrmo-nav details[open] {
        background: #f8fafc;
        border-radius: 6px;
    }

    .mdrrmo-dropdown {
        position: absolute;
        top: 100%;
        left: 0;
        min-width: 220px;
        background: white;
        border: 1px solid #e5eaf0;
        border-radius: 7px;
        padding: 6px;
        z-index: 100;
        box-shadow: 0 5px 15px rgba(0, 0, 0, .1);
    }

    .mdrrmo-dropdown a {
        white-space: nowrap;
    }
</style>

<nav class="mdrrmo-nav">

    <a href="{{ route('mdrrmo.map') }}" class="{{ request()->routeIs('mdrrmo.map') ? 'active' : '' }}">
        Map
    </a>

    <details>
        <summary>SitReps ▾</summary>
        <div class="mdrrmo-dropdown">
            <a href="{{ route('mdrrmo.sitreps') }}" class="{{ request()->routeIs('mdrrmo.sitreps') ? 'active' : '' }}">
                Barangay SitReps
            </a>
        </div>
    </details>

    <details>
        <summary>Priority ▾</summary>
        <div class="mdrrmo-dropdown">

            <a href="{{ route('mdrrmo.priority.evacuations') }}"
                class="{{ request()->routeIs('mdrrmo.priority.evacuations') ? 'active' : '' }}">
                Evacuation List
            </a>

            <a href="{{ route('mdrrmo.priority.vulnerable-residents') }}"
                class="{{ request()->routeIs('mdrrmo.priority.vulnerable-residents') ? 'active' : '' }}">
                Vulnerable Residents
            </a>

            <a href="{{ route('mdrrmo.priority.deepest-locations') }}"
                class="{{ request()->routeIs('mdrrmo.priority.deepest-locations') ? 'active' : '' }}">
                Deepest Report Locations
            </a>

        </div>
    </details>

    <a href="{{ route('mdrrmo.index') }}" class="{{ request()->routeIs('mdrrmo.index') ? 'active' : '' }}">
        Dashboard
    </a>

</nav>
