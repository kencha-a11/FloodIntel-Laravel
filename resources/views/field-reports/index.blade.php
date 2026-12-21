@extends('field-reports.layouts.app')

@section('title', 'Field Reporter Dashboard - FloodIntel')

@section('content')

    <div class="fr-page-heading">
        <h1>Field Reporter Dashboard</h1>
        <p>
            Welcome, {{ auth()->user()->name }}.
            Submit flood observations and monitor your reports.
        </p>
    </div>

    @if (session('success'))
        <div class="fr-alert fr-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="fr-alert fr-alert-error">
            <strong>Please correct the following errors:</strong>
            <ul style="margin: 8px 0 0; padding-left: 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- REPORT STATISTICS --}}
    <section class="stats" style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:18px;margin-bottom:32px;">

        <div class="fr-card">
            <span class="fr-muted">Total Submitted</span>
            <strong style="display:block;font-size:30px;margin-top:10px;">
                {{ $totalReports }}
            </strong>
        </div>

        <div class="fr-card">
            <span class="fr-muted">Awaiting Review</span>
            <strong style="display:block;font-size:30px;margin-top:10px;">
                {{ $awaitingReview }}
            </strong>
        </div>

        <div class="fr-card">
            <span class="fr-muted">Accepted Reports</span>
            <strong style="display:block;font-size:30px;margin-top:10px;">
                {{ $acceptedReports }}
            </strong>
        </div>

        <div class="fr-card">
            <span class="fr-muted">Submitted This Week</span>
            <strong style="display:block;font-size:30px;margin-top:10px;">
                {{ $reportsThisWeek }}
            </strong>
        </div>

    </section>

    {{-- CREATE REPORT --}}
    <section class="fr-section" id="new-report">

        <div class="fr-section-heading">
            <h2>New Field Report</h2>
            <p>Select the type of field report you want to submit.</p>
        </div>

        @if ($reportTypes->isNotEmpty())

            <div style="display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:18px;">

                @foreach ($reportTypes as $reportType)

                    <div class="fr-card" style="display:flex;flex-direction:column;">

                        <h3 style="margin:0 0 10px;">
                            {{ $reportType->name }}
                        </h3>

                        <p class="fr-muted" style="font-size:14px;line-height:1.6;">
                            {{ $reportType->description ?? 'Submit a field report for this category.' }}
                        </p>

                        <p class="fr-muted" style="font-size:13px;margin-top:auto;padding-top:10px;">
                            {{ $reportType->fields->count() }} report fields
                        </p>

                        <div>
                            <a href="{{ route('field-reports.create', $reportType) }}" class="fr-btn">
                                Create Report
                            </a>
                        </div>

                    </div>

                @endforeach

            </div>

        @else

            <div class="fr-card" style="text-align:center;">
                <h3>No active report types</h3>
                <p class="fr-muted">
                    No active report types are currently available.
                    Please contact the administrator.
                </p>
            </div>

        @endif

    </section>

    {{-- RECENT REPORTS --}}
    <section class="fr-section" id="my-reports">

        <div class="fr-section-heading">
            <h2>My Recent Submissions</h2>
            <p>Monitor the review status of your submitted reports.</p>
        </div>

        @if ($recentReports->isNotEmpty())

            <div style="overflow-x:auto;background:#fff;border:1px solid #e2e8f0;border-radius:10px;">

                <table style="width:100%;border-collapse:collapse;min-width:650px;">

                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="text-align:left;padding:15px 18px;">Report ID</th>
                            <th style="text-align:left;padding:15px 18px;">Report Type</th>
                            <th style="text-align:left;padding:15px 18px;">Barangay</th>
                            <th style="text-align:left;padding:15px 18px;">Date Submitted</th>
                            <th style="text-align:left;padding:15px 18px;">Status</th>
                            <th style="text-align:left;padding:15px 18px;">Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($recentReports as $report)

                            @php
                                $status = strtolower($report->status ?? 'unknown');

                                $statusClass = match ($status) {
                                    'pending' => 'background:#fef3c7;color:#92400e;',
                                    'verified' => 'background:#dcfce7;color:#166534;',
                                    'rejected' => 'background:#fee2e2;color:#991b1b;',
                                    default => 'background:#e2e8f0;color:#334155;',
                                };

                                $statusLabel = match ($status) {
                                    'pending' => 'Pending Review',
                                    'verified' => 'Accepted',
                                    'rejected' => 'Rejected',
                                    default => ucfirst(str_replace('_', ' ', $status)),
                                };
                            @endphp

                            <tr>
                                <td style="padding:15px 18px;border-top:1px solid #e2e8f0;">
                                    #{{ $report->id }}
                                </td>

                                <td style="padding:15px 18px;border-top:1px solid #e2e8f0;">
                                    {{ $report->reportType->name ?? 'Unknown' }}
                                </td>

                                <td style="padding:15px 18px;border-top:1px solid #e2e8f0;">
                                    {{ $report->barangay ?? 'Not specified' }}
                                </td>

                                <td style="padding:15px 18px;border-top:1px solid #e2e8f0;">
                                    {{ $report->submitted_at
                                        ? $report->submitted_at->format('M d, Y h:i A')
                                        : 'Not available' }}
                                </td>

                                <td style="padding:15px 18px;border-top:1px solid #e2e8f0;">
                                    <span style="display:inline-block;padding:5px 10px;border-radius:20px;font-size:12px;font-weight:bold;{{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td style="padding:15px 18px;border-top:1px solid #e2e8f0;">
                                    <a href="{{ route('field-reports.show', $report->id) }}"
                                       style="font-weight:600;text-decoration:none;">
                                        View Report
                                    </a>
                                </td>
                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="fr-card" style="text-align:center;">
                <h3>No reports submitted yet.</h3>
                <p class="fr-muted">
                    Choose a report type above to submit your first field report.
                </p>
            </div>

        @endif

    </section>

    {{-- PROFILE --}}
    <section class="fr-section" id="profile">

        <div class="fr-section-heading">
            <h2>My Profile</h2>
            <p>Manage your account information and password.</p>
        </div>

        {{-- PROFILE INFORMATION --}}
        <div class="fr-card">

            <h3 style="margin-top:0;">Edit Profile Information</h3>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="fr-form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', auth()->user()->name) }}"
                        required
                    >

                    @error('name')
                        <small style="color:#dc2626;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="fr-form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', auth()->user()->email) }}"
                        required
                    >

                    @error('email')
                        <small style="color:#dc2626;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="fr-form-group">
                    <label for="phone">Phone Number</label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', auth()->user()->phone) }}"
                    >

                    @error('phone')
                        <small style="color:#dc2626;">{{ $message }}</small>
                    @enderror
                </div>

                <button type="submit" class="fr-btn">
                    Save Profile
                </button>

            </form>

        </div>

        {{-- CHANGE PASSWORD --}}
        <div class="fr-card" style="margin-top:20px;">

            <h3 style="margin-top:0;">Change Password</h3>

            <form method="POST" action="{{ route('profile.password.update') }}">
                @csrf
                @method('PUT')

                <div class="fr-form-group">
                    <label for="current_password">Current Password</label>
                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        autocomplete="current-password"
                        required
                    >

                    @error('current_password')
                        <small style="color:#dc2626;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="fr-form-group">
                    <label for="password">New Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        autocomplete="new-password"
                        required
                    >

                    @error('password')
                        <small style="color:#dc2626;">{{ $message }}</small>
                    @enderror
                </div>

                <div class="fr-form-group">
                    <label for="password_confirmation">Confirm New Password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="fr-btn">
                    Change Password
                </button>

            </form>

        </div>

    </section>

@endsection
