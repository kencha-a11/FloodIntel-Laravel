@extends('bdrrmo.layouts.app')

@section('title', 'Edit Field Reporter')

@section('content')
    <div class="page-heading">
        <h1>Edit Field Reporter</h1>
        <p class="muted">
            Update the account details for {{ $member->name }}.
        </p>
    </div>

    <section class="content-card">
        <form method="POST" action="{{ route('bdrrmo.team.update', $member) }}">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $member->name) }}" required>
                @error('name') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $member->email) }}" required>
                @error('email') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}">
                @error('phone') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Assigned Barangay</label>
                <input type="text" value="{{ $barangay }}" disabled>
                <small class="muted">
                    Barangay reassignment is not available to BDRRMO officers.
                </small>
            </div>

            <hr>

            <h3>Change Password</h3>
            <p class="muted">Leave these fields empty to keep the current password.</p>

            <div class="form-group">
                <label for="password">New Password</label>
                <input id="password" name="password" type="password">
                @error('password') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm New Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password">
            </div>

            <div class="form-actions">
                <button type="submit" class="button button-primary">
                    Save Changes
                </button>

                <a href="{{ route('bdrrmo.team.index') }}" class="button button-secondary">
                    Cancel
                </a>
            </div>
        </form>
    </section>
@endsection

@push('styles')
    <style>
        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        .form-group input {
            width: 100%;
            max-width: 550px;
            min-height: 42px;
            padding: 10px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
        }

        .form-group small {
            display: block;
            margin-top: 5px;
        }

        .error {
            color: #b91c1c;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .button {
            display: inline-block;
            border: 0;
            border-radius: 5px;
            padding: 10px 15px;
            text-decoration: none;
            cursor: pointer;
        }

        .button-primary {
            background: #123b5d;
            color: white;
        }

        .button-secondary {
            background: #e5e7eb;
            color: #374151;
        }
    </style>
@endpush
