@extends('layouts.app')

@section('title', 'Add BDRRMO Officer')

@section('page-title', 'Add BDRRMO Officer')

@section('page-description', 'Create an account for a barangay disaster risk reduction officer.')

@section('content')
    <div class="fi-content">

        <div class="fi-card">
            <div class="fi-card-header">
                <div>
                    <h2>Officer Account Information</h2>
                    <p>Enter the officer's details and assigned barangay.</p>
                </div>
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

            <form action="{{ route('mdrrmo.officers.store') }}" method="POST">
                @csrf

                <div class="fi-form-grid">
                    <div class="fi-form-group">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" name="name" class="fi-input" value="{{ old('name') }}" required>
                        @error('name')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" class="fi-input" value="{{ old('email') }}" required>
                        @error('email')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="phone">Contact Number</label>
                        <input type="text" id="phone" name="phone" class="fi-input" value="{{ old('phone') }}">
                        @error('phone')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="barangay">Assigned Barangay</label>
                        <select id="barangay" name="barangay" class="fi-input" required>
                            <option value="">Select Barangay</option>

                            @foreach ($barangays as $barangay)
                                <option value="{{ $barangay }}" @selected(old('barangay') === $barangay)>
                                    {{ $barangay }}
                                </option>
                            @endforeach
                        </select>
                        @error('barangay')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" class="fi-input" required
                            autocomplete="new-password">
                        @error('password')
                            <small class="fi-field-error">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="fi-form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" class="fi-input"
                            required autocomplete="new-password">
                    </div>
                </div>

                <div class="fi-form-actions">
                    <a href="{{ route('mdrrmo.officers.index') }}" class="fi-btn fi-btn-secondary">
                        Cancel
                    </a>

                    <button type="submit" class="fi-btn fi-btn-primary">
                        Create Officer Account
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
