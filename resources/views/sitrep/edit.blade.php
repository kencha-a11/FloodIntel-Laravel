@extends('layouts.app')

@section('title', 'Edit Municipal SitRep')
@section('page-title', 'Edit Municipal SitRep')
@section('page-description', 'Update the municipal report information and weather narrative.')

@section('content')

    <div class="sitrep-edit-page">

        @include('sitrep.partials.edit.header')
        @include('sitrep.partials.edit.validation-errors')

        <form method="POST" action="{{ route('sitreps.update', $sitrep) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('sitrep.partials.edit.report-information')
            @include('sitrep.partials.edit.situation-overview')
            @include('sitrep.partials.edit.flooding-situation')
            @include('sitrep.partials.edit.river-basin')
            @include('sitrep.partials.edit.lifelines')
            @include('sitrep.partials.edit.pre-emptive-evacuation')
            @include('sitrep.partials.edit.affected-population')
            @include('sitrep.partials.edit.casualties')
            @include('sitrep.partials.edit.damaged-houses')
            @include('sitrep.partials.edit.cost-of-damages')
            @include('sitrep.partials.edit.other-incidents')
            @include('sitrep.partials.edit.assistance-provided')
            @include('sitrep.partials.edit.actions-taken')
            @include('sitrep.partials.edit.photographic-attachments')

            @include('sitrep.partials.edit.form-actions')

        </form>
    </div>

@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/sitrep-edit.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('js/sitrep-edit.js') }}" defer></script>
@endpush
