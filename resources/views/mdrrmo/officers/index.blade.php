@extends('layouts.app')

@section('title', 'BDRRMO Officers')

@section('page-title', 'BDRRMO Officers')

@section('page-description', 'Manage BDRRMO officer accounts across Apalit.')

@section('content')
        <div class="fi-content">

            @if (session('success'))
                <div class="fi-alert fi-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="fi-alert fi-alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Summary --}}
            <div class="fi-stats-grid">
    <div class="fi-stat-card">
        <span class="fi-stat-label">Total Officers</span>
        <strong class="fi-stat-value">{{ $totalOfficers }}</strong>
    </div>

                <div class="fi-stat-card">
                    <span class="fi-stat-label">Active Officers</span>
                    <strong class="fi-stat-value">{{ $activeOfficers }}</strong>
                </div>

                <div class="fi-stat-card">
                    <span class="fi-stat-label">Inactive Officers</span>
                    <strong class="fi-stat-value">{{ $inactiveOfficers }}</strong>
                </div>
            </div>

            {{-- Officer list --}}
            <div class="fi-card">

                <div class="fi-card-header">
                    <div>
                        <h2>Officer Accounts</h2>
                        <p>View and manage registered barangay officers.</p>
                    </div>

                    <a href="{{ route('mdrrmo.officers.create') }}" class="fi-btn fi-btn-primary">
                        + Add Officer
                    </a>
                </div>

                <form method="GET" action="{{ route('mdrrmo.officers.index') }}" class="fi-filter-form">

                    <input type="text" name="search" value="{{ $search }}" class="fi-input"
                        placeholder="Search name, email, phone, or barangay...">

                    <button type="submit" class="fi-btn fi-btn-primary">
                        Search
                    </button>

                    @if ($search !== '')
                        <a href="{{ route('mdrrmo.officers.index') }}" class="fi-btn fi-btn-secondary">
                            Clear
                        </a>
                    @endif
                </form>

                <div class="fi-table-wrapper">
                    <table class="fi-table">
                        <thead>
                            <tr>
                                <th>Officer</th>
                                <th>Contact</th>
                                <th>Assigned Barangay</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($officers as $officer)
                                <tr>
                                    <td>
                                        <strong>{{ $officer->name }}</strong>
                                        <div class="fi-muted">
                                            {{ $officer->email }}
                                        </div>
                                    </td>

                                    <td>
                                        {{ $officer->phone ?: 'Not provided' }}
                                    </td>

                                    <td>{{ $officer->barangay ?: 'Not assigned' }}</td>

                                    <td>
                                        @if ($officer->is_active)
                                            <span class="fi-badge fi-badge-green">
                                                Active
                                            </span>
                                        @else
                                            <span class="fi-badge fi-badge-gray">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        <div class="fi-action-group">
                                            <a href="{{ route('mdrrmo.officers.show', $officer) }}"
                                                class="fi-btn fi-btn-secondary fi-btn-sm">
                                                View
                                            </a>

                                            <a href="{{ route('mdrrmo.officers.edit', $officer) }}"
                                                class="fi-btn fi-btn-secondary fi-btn-sm">
                                                Edit
                                            </a>

                                            <form action="{{ route('mdrrmo.officers.status', $officer) }}" method="POST"
                                                onsubmit="return confirm('Are you sure you want to {{ $officer->is_active ? 'deactivate' : 'activate' }} this account?');">
                                                @csrf
                                                @method('PATCH')

                                                <input type="hidden" name="is_active" value="{{ $officer->is_active ? 0 : 1 }}">

                                                <button type="submit"
                                                    class="fi-btn fi-btn-sm {{ $officer->is_active ? 'fi-btn-danger' : 'fi-btn-primary' }}">
                                                    {{ $officer->is_active ? 'Deactivate' : 'Activate' }}
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="fi-empty-state">
                                        No BDRRMO officer accounts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="fi-pagination">
                    {{ $officers->links() }}
                </div>
            </div>
        </div>
@endsection
