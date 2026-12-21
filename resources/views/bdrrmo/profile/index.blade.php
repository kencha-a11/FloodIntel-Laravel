@extends('bdrrmo.layouts.app')

@section('title', 'My Profile')

@section('content')

    <div class="page-heading">
        <h1>My Profile</h1>
        <p class="muted">Manage your BDRRMO officer account information.</p>
    </div>

    @if (session('success'))
        <div class="profile-alert success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="profile-alert error">
            <strong>Please correct the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="profile-grid">

        {{-- ACCOUNT INFORMATION --}}
        <section class="content-card">
            <h2>Account Information</h2>
            <p class="muted">Your account details and barangay assignment.</p>

            <form method="POST" action="{{ route('bdrrmo.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                        maxlength="255">
                    @error('name')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                        maxlength="255">
                    @error('email')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="phone">Phone Number</label>
                    <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20">
                    @error('phone')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Assigned Barangay</label>
                    <input type="text" value="{{ $user->barangay ?? 'Not assigned' }}" disabled>
                    <small class="muted">
                        Your barangay assignment can only be changed through an authorized administrative process.
                    </small>
                </div>

                <div class="form-group">
                    <label>Account Role</label>
                    <input type="text" value="BDRRMO Officer" disabled>
                </div>

                <div class="form-group">
                    <label>Account Status</label>
                    <input type="text" value="{{ $user->is_active ? 'Active' : 'Inactive' }}" disabled>
                </div>

                <button type="submit" class="profile-button">
                    Save Changes
                </button>
            </form>
        </section>

        {{-- CHANGE PASSWORD --}}
        <section class="content-card" id="change-password">
            <h2>Change Password</h2>
            <p class="muted">Update your account password securely.</p>

            <form method="POST" action="{{ route('bdrrmo.profile.password.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="current_password">Current Password</label>
                    <input type="password" id="current_password" name="current_password" required
                        autocomplete="current-password">
                    @error('current_password')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password">New Password</label>
                    <input type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
                    @error('password')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required minlength="8"
                        autocomplete="new-password">
                </div>

                <button type="submit" class="profile-button">
                    Change Password
                </button>
            </form>
        </section>

    </div>

@endsection

@push('styles')
    <style>
        .profile-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            align-items: start;
        }

        .profile-grid .content-card {
            margin-bottom: 0;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group input {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, .12);
        }

        .form-group input:disabled {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .profile-button {
            background: #123b5d;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 11px 18px;
            cursor: pointer;
            font-weight: 600;
        }

        .profile-button:hover {
            background: #1d527d;
        }

        .profile-alert {
            padding: 14px 16px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .profile-alert.success {
            background: #dcfce7;
            color: #166534;
        }

        .profile-alert.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .profile-alert ul {
            margin-bottom: 0;
        }

        .field-error {
            display: block;
            color: #dc2626;
            margin-top: 5px;
        }

        @media (max-width: 900px) {
            .profile-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush
