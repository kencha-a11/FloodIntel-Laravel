<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'FloodIntel') | Flood Monitoring System</title>

<link rel="stylesheet" href="{{ asset('css/floodintel/01-variables.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/02-layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/03-cards-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/04-buttons-forms.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/05-tables-status-alerts.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/06-details-map.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/07-responsive-layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/08-mdrrmo-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/09-simple-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/shared.css') }}">

    @stack('styles')
</head>

<body>

    <div class="fi-layout">

        {{-- Sidebar --}}
        @include('layouts.partials.mdrrmo-sidebar')

        {{-- Main Application --}}
        <main class="fi-main">

            {{-- Top Header --}}
            <header class="fi-header">

                <div class="fi-header-left">

                    <button type="button" class="fi-menu-toggle" id="fi-menu-toggle" aria-label="Toggle navigation"
                        aria-controls="fi-sidebar" aria-expanded="false">
                        ☰
                    </button>

                    <div class="fi-page-heading">

                        <h1>@yield('page-title', 'Dashboard')</h1>

                        <p>
                            @yield('page-description', 'FloodIntel Municipal Monitoring System')
                        </p>

                    </div>

                </div>

                <div class="fi-header-right">

                    <div class="fi-system-status">
                        <span class="fi-status-dot"></span>
                        <span>Monitoring System</span>
                    </div>

                    @auth
                        <div class="fi-user">

                            <div class="fi-user-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <div class="fi-user-details">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>Municipal Operations</small>
                            </div>

                        </div>
                    @else
                        <div class="fi-user">
                            MDRRMO
                        </div>
                    @endauth

                </div>

            </header>

            {{-- Page Content --}}
            <section class="fi-content @yield('content-class')">

                @yield('content')

            </section>

            <footer class="fi-footer">
                <span>FloodIntel</span>
                <span>Municipal Disaster Monitoring & Reporting System</span>
            </footer>

        </main>

    </div>
    <script src="{{ asset('js/floodintel-sidebar.js') }}"></script>

    @stack('scripts')

</body>

</html>



