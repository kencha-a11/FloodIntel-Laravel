@extends('bdrrmo.layouts.app')

@section('title', 'Add Field Reporter')

@section('content')
    <div class="page-heading">
        <h1>Add Field Reporter</h1>
        <p class="muted">
            Create a field reporter account assigned to {{ $barangay }}.
        </p>
    </div>

    <section class="content-card">
        <form method="POST" action="{{ route('bdrrmo.team.store') }}">
            @csrf

            <div class="form-group">
                <label for="name">Full Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required>
                @error('name') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required>
                @error('email') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}">
                @error('phone') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label>Assigned Barangay</label>
                <input type="text" value="{{ $barangay }}" disabled>
                <small class="muted">
                    This account will automatically be assigned to your barangay.
                </small>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
                @error('password') <small class="error">{{ $message }}</small> @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="button button-primary">
                    Create Account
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
