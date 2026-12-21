@extends('layouts.app')

@section('title', 'My Profile')

@section('page-title', 'My Profile')

@section('page-description', 'Manage your MDRRMO account information and password.')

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

        {{-- Profile information --}}
        <div class="fi-card">
            <div class="fi-card-header">
                <div>
                    <h2>Profile Information</h2>
                    <p>Update your personal account details.</p>
                </div>
            </div>

            <form action="{{ route('mdrrmo.profile.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="fi-form-grid">
                    <div class="fi-form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="fi-input" value="{{ old('name', $user->name) }}"
                            required>
                        @error('name')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="fi-input"
                            value="{{ old('email', $user->email) }}" required>
                        @error('email')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="phone">Contact Number</label>
                        <input type="text" id="phone" name="phone" class="fi-input"
                            value="{{ old('phone', $user->phone) }}">
                        @error('phone')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label>Account Role</label>
                        <input type="text" class="fi-input" value="{{ ucfirst(str_replace('_', ' ', $user->role)) }}"
                            disabled>
                    </div>
                </div>

                <div class="fi-form-actions">
                    <button type="submit" class="fi-btn fi-btn-primary">
                        Save Profile
                    </button>
                </div>
            </form>
        </div>

        {{-- Password --}}
        <div class="fi-card">
            <div class="fi-card-header">
                <div>
                    <h2>Change Password</h2>
                    <p>Use your current password to authorize this change.</p>
                </div>
            </div>

            <form action="{{ route('mdrrmo.profile.password.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="fi-form-grid">
                    <div class="fi-form-group">
                        <label for="current_password">Current Password</label>
                        <input type="password" id="current_password" name="current_password" class="fi-input" required
                            autocomplete="current-password">
                        @error('current_password')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password" class="fi-input" required
                            autocomplete="new-password">
                        @error('password')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="fi-input"
                            required autocomplete="new-password">
                    </div>
                </div>

                <div class="fi-form-actions">
                    <button type="submit" class="fi-btn fi-btn-primary">
                        Change Password
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
