@extends('bdrrmo.layouts.app')

@section('title', 'Team Management')

@section('content')
    <div class="page-heading">
        <h1>Team Management</h1>
        <p class="muted">
            Manage field reporters assigned to {{ $barangay }}.
        </p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-warning">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="team-stats">
        <section class="stat-card">
            <h3>Total Field Reporters</h3>
            <div class="number">{{ $totalMembers }}</div>
        </section>

        <section class="stat-card">
            <h3>Active</h3>
            <div class="number">{{ $activeMembers }}</div>
        </section>

        <section class="stat-card">
            <h3>Inactive</h3>
            <div class="number">{{ $inactiveMembers }}</div>
        </section>
    </div>

    <section class="content-card">
        <div class="toolbar">
            <form method="GET" action="{{ route('bdrrmo.team.index') }}" class="search-form">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search name, email, or phone">
                <button type="submit" class="button button-primary">Search</button>
                <a href="{{ route('bdrrmo.team.index') }}" class="button button-secondary">Reset</a>
            </form>

            <a href="{{ route('bdrrmo.team.create') }}" class="button button-primary">
                + Add Field Reporter
            </a>
        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Barangay</th>
                        <th>Account Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($members as $member)
                        <tr>
                            <td>{{ $member->name }}</td>
                            <td>{{ $member->email }}</td>
                            <td>{{ $member->phone ?: 'Not provided' }}</td>
                            <td>{{ $member->barangay }}</td>
                            <td>
                                @if ($member->is_active)
                                    <span class="account-status active">Active</span>
                                @else
                                    <span class="account-status inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('bdrrmo.team.edit', $member) }}" class="button button-secondary">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('bdrrmo.team.status', $member) }}"
                                        onsubmit="return confirm('Are you sure you want to {{ $member->is_active ? 'deactivate' : 'activate' }} this account?');">
                                        @csrf
                                        @method('PATCH')

                                        <input type="hidden" name="is_active" value="{{ $member->is_active ? 0 : 1 }}">

                                        <button type="submit"
                                            class="button {{ $member->is_active ? 'button-danger' : 'button-success' }}">
                                            {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-cell">
                                No field reporters found in {{ $barangay }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrapper">
            {{ $members->links() }}
        </div>
    </section>
@endsection

@push('styles')
    <style>
        .team-stats {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 24px;
        }

        .toolbar,
        .search-form,
        .actions {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .toolbar {
            justify-content: space-between;
            margin-bottom: 20px;
        }

        .search-form input {
            min-height: 40px;
            padding: 9px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            min-width: 230px;
        }

        .button {
            display: inline-block;
            border: 0;
            border-radius: 5px;
            padding: 9px 13px;
            text-decoration: none;
            font-size: 13px;
            cursor: pointer;
            white-space: nowrap;
        }

        .button-primary {
            background: #123b5d;
            color: white;
        }

        .button-secondary {
            background: #e5e7eb;
            color: #374151;
        }

        .button-danger {
            background: #dc2626;
            color: white;
        }

        .button-success {
            background: #15803d;
            color: white;
        }

        .account-status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
        }

        .account-status.active {
            background: #dcfce7;
            color: #166534;
        }

        .account-status.inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions form {
            margin: 0;
        }

        .empty-cell {
            text-align: center;
            padding: 30px;
            color: #6b7280;
        }

        .pagination-wrapper {
            margin-top: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        @media (max-width: 700px) {
            .team-stats {
                grid-template-columns: 1fr;
            }

            .toolbar {
                align-items: stretch;
                flex-direction: column;
            }

            .search-form {
                align-items: stretch;
                flex-direction: column;
            }

            .search-form input {
                width: 100%;
            }
        }
    </style>
@endpush
