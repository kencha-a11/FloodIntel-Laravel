@extends('layouts.app')

@section('title', 'Officer Details')

@section('page-title', 'Officer Details')

@section('page-description', 'View BDRRMO officer account information.')

@section('content')
    <div class="fi-content">

        <div class="fi-card">

            <div class="fi-card-header">
                <div>
                    <h2>{{ $officer->name }}</h2>
                    <p>BDRRMO Officer Account</p>
                </div>

                <div class="fi-action-group">
                    <a href="{{ route('mdrrmo.officers.index') }}" class="fi-btn fi-btn-secondary">
                        Back to Officers
                    </a>

                    <a href="{{ route('mdrrmo.officers.edit', $officer) }}" class="fi-btn fi-btn-primary">
                        Edit Officer
                    </a>
                </div>
            </div>

            @if ($officer->is_active)
                <span class="fi-badge fi-badge-green">Active Account</span>
            @else
                <span class="fi-badge fi-badge-gray">Inactive Account</span>
            @endif

            <div class="fi-detail-grid">

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Full Name</span>
                    <strong>{{ $officer->name }}</strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Email Address</span>
                    <strong>{{ $officer->email }}</strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Contact Number</span>
                    <strong>{{ $officer->phone ?: 'Not provided' }}</strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Assigned Barangay</span>
                    <strong>{{ $officer->barangay ?: 'Not assigned' }}</strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Account Role</span>
                    <strong>BDRRMO Officer</strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Account Status</span>
                    <strong>{{ $officer->is_active ? 'Active' : 'Inactive' }}</strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Account Created</span>
                    <strong>
                        {{ $officer->created_at?->format('F d, Y h:i A') ?? 'Unavailable' }}
                    </strong>
                </div>

                <div class="fi-detail-item">
                    <span class="fi-detail-label">Last Updated</span>
                    <strong>
                        {{ $officer->updated_at?->format('F d, Y h:i A') ?? 'Unavailable' }}
                    </strong>
                </div>

            </div>
        </div>
    </div>
@endsection
