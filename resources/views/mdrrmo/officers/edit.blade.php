@extends('layouts.app')

@section('title', 'Edit BDRRMO Officer')

@section('page-title', 'Edit BDRRMO Officer')

@section('page-description', 'Update officer account information and barangay assignment.')

@section('content')
    <div class="fi-content">

        <div class="fi-card">
            <div class="fi-card-header">
                <div>
                    <h2>Edit Account</h2>
                    <p>Update the details for {{ $officer->name }}.</p>
                </div>

                <a href="{{ route('mdrrmo.officers.show', $officer) }}" class="fi-btn fi-btn-secondary">
                    View Details
                </a>
            </div>

            @if ($errors->any())
                <div class="fi-alert fi-alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mdrrmo.officers.update', $officer) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="fi-form-grid">
                    <div class="fi-form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="fi-input" value="{{ old('name', $officer->name) }}"
                            required>
                        @error('name')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="fi-input"
                            value="{{ old('email', $officer->email) }}" required>
                        @error('email')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="phone">Contact Number</label>
                        <input type="text" id="phone" name="phone" class="fi-input"
                            value="{{ old('phone', $officer->phone) }}">
                        @error('phone')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="barangay">Assigned Barangay</label>
                        <select id="barangay" name="barangay" class="fi-input" required>
                            <option value="">Select Barangay</option>

                            @foreach ($barangays as $barangay)
                                <option value="{{ $barangay }}" @selected(old('barangay', $officer->barangay) === $barangay)>
                                    {{ $barangay }}
                                </option>
                            @endforeach
                        </select>
                        @error('barangay')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>
                </div>

                <div class="fi-section-divider"></div>

                <h3>Change Password</h3>
                <p class="fi-muted">
                    Leave these fields blank if you do not want to change the password.
                </p>

                <div class="fi-form-grid">
                    <div class="fi-form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password" class="fi-input" autocomplete="new-password">
                        @error('password')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="password_confirmation">Confirm New Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="fi-input"
                            autocomplete="new-password">
                    </div>
                </div>

                <div class="fi-form-actions">
                    <a href="{{ route('mdrrmo.officers.index') }}" class="fi-btn fi-btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="fi-btn fi-btn-primary">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
