@extends('bdrrmo.layouts.app')

@section('title', $pageTitle)

@section('content')

    <div class="page-heading">
        <h1>{{ $pageTitle }}</h1>

        <p class="muted">
            This section is currently under development.
        </p>
    </div>

    <section class="content-card">
        <p>
            The {{ $pageTitle }} module will be implemented here.
        </p>

        <a href="{{ route('bdrrmo.dashboard') }}">
            Return to Dashboard
        </a>
    </section>

@endsection
