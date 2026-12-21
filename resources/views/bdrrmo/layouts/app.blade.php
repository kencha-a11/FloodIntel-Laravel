<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'BDRRMO Portal - FloodIntel')</title>

    <link rel="stylesheet" href="{{ asset('css/floodintel/01-variables.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/02-layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/03-cards-dashboard.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/04-buttons-forms.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/05-tables-status-alerts.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/06-details-map.css') }}">
<link rel="stylesheet" href="{{ asset('css/floodintel/07-responsive-layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/modules/bdrrmo-dashboard.css') }}">

    @stack('styles')
</head>

<body>

    <div class="fi-layout">

        {{-- BDRRMO Sidebar --}}
        @include('bdrrmo.layouts.partials.sidebar')

        {{-- Main Workspace --}}
        <main class="fi-main">

            {{-- Page Header --}}
            <header class="fi-header">

                <div class="fi-header-left">

                    <button type="button" class="fi-menu-toggle" id="fi-menu-toggle" aria-label="Toggle navigation"
                        aria-controls="fi-sidebar" aria-expanded="false">
                        ☰
                    </button>

                    <div class="fi-header-content">

                        <h1>@yield('page-title', 'Dashboard')</h1>

                        <p>
                            @yield(
    'page-description',
    'Barangay Disaster Risk Reduction and Management Office'
)
                        </p>

                    </div>

                </div>

                <div class="fi-header-right">

                    @auth
                        <div class="fi-user">

                            <div class="fi-user-avatar">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>

                            <div class="fi-user-details">
                                <strong>{{ auth()->user()->name }}</strong>
                                <small>BDRRMO Officer</small>
                            </div>

                        </div>
                    @endauth

                </div>

            </header>

            {{-- Page Content --}}
            <section class="fi-content @yield('content-class')">

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="fi-alert fi-alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Error Message --}}
                @if(session('error'))
                    <div class="fi-alert fi-alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                {{-- Validation Errors --}}
                @if($errors->any())
                    <div class="fi-alert fi-alert-danger">

                        <strong>Please check the following errors:</strong>

                        <ul>
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>

                    </div>
                @endif

                @yield('content')

            </section>

            {{-- Footer --}}
            <footer class="fi-footer">
                <span>FloodIntel</span>
                <span>Barangay Disaster Monitoring System</span>
            </footer>

        </main>

    </div>
    <script src="{{ asset('js/floodintel-sidebar.js') }}"></script>

    @stack('scripts')

</body>

</html>





