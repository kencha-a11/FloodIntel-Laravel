@extends('layouts.app')

@section('content')
            <div class="sitrep-show">

                <div class="sitrep-page-header">
                    <div>
                        <h1>Municipal Situational Report</h1>
                        <p>Report No. {{ $sitrep->report_no }}</p>
                    </div>

                    <div class="sitrep-actions">
                        <a href="{{ route('sitreps.index') }}" class="sitrep-btn sitrep-btn-secondary">
                            Back to Generated SitReps
                        </a>

                        <a href="{{ route('sitreps.edit', $sitrep) }}"
                            class="sitrep-btn sitrep-btn-primary">
                            Edit SitRep
                        </a>

        <a href="{{ route('sitreps.app-preview', $sitrep) }}" class="sitrep-btn sitrep-btn-secondary">
            Preview PDF
        </a>

                        <a href="{{ route('sitreps.pdf.download', $sitrep) }}" class="sitrep-btn sitrep-btn-primary">
                            Download PDF
                        </a>

                        <a href="{{ route('sitreps.doc', $sitrep) }}" class="sitrep-btn sitrep-btn-secondary">
                            Download DOC
                        </a>
                    </div>
                </div>

                {{-- GENERAL INFORMATION --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>REPORT INFORMATION</span>
                    </div>

                    <div class="sitrep-info-grid">
                        <div class="sitrep-info-item">
                            <label>Report Number</label>
                            <strong>{{ $sitrep->report_no }}</strong>
                        </div>

                        <div class="sitrep-info-item">
                            <label>Subject</label>
                            <strong>{{ $sitrep->subject ?: '—' }}</strong>
                        </div>

                        <div class="sitrep-info-item">
                            <label>Date and Time</label>
                            <strong>
                                {{ $sitrep->as_of?->format('F d, Y h:i A') ?? '—' }}
                            </strong>
                        </div>

                        <div class="sitrep-info-item">
                            <label>Prepared By</label>
                            <strong>{{ $sitrep->creator?->name ?? '—' }}</strong>
                        </div>

                        <div class="sitrep-info-item">
                            <label>Through</label>
                            <strong>{!! nl2br(e($sitrep->thru ?? '—')) !!}</strong>
                        </div>

                        <div class="sitrep-info-item">
                            <label>From</label>
                            <strong>{!! nl2br(e($sitrep->from_name ?? '—')) !!}</strong>
                        </div>
                    </div>
                </section>

                {{-- SITUATION OVERVIEW --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>I. SITUATION OVERVIEW</span>
                    </div>

                    <h3>Weather Condition</h3>

                    <p class="sitrep-narrative">
                        {!! nl2br(e($sitrep->weather_condition ?? 'No weather information provided.')) !!}
                    </p>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->weather_source ?? '—' }}
                    </p>
                </section>

                {{-- FLOODING SITUATION --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>II. EFFECTS</span>
                    </div>

                    <h3>Flooding Situation</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>City/Municipality/Barangay</th>
                                    <th>Depth of Flooding</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->floods as $flood)
                                    <tr>
                                        <td>{{ $flood->barangay }}</td>
                                        <td>{{ $flood->depth }}</td>
                                        <td>{{ $flood->remarks ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="sitrep-empty">
                                            No flooding records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->flood_source ?? 'MDRRMO Site Inspection & Barangay DRRM' }}
                    </p>

                    <h3>Pampanga River Basin Assessment Levels / Condition of Dikes and Creeks</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Station</th>
                                    <th>Water Level</th>
                                    <th>Alert</th>
                                    <th>Alarm</th>
                                    <th>Critical</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->stations as $station)
                                                <tr>
                                                    <td>{{ $station->station }}</td>
                                                    <td>{{ number_format((float) $station->water_level, 2) }} m</td>
                                                    <td>
                                                        {{ $station->alert_level !== null
    ? number_format((float) $station->alert_level, 2) . ' m'
    : 'N/A' }}
                                                    </td>
                                                    <td>
                                                        {{ $station->alarm_level !== null
    ? number_format((float) $station->alarm_level, 2) . ' m'
    : 'N/A' }}
                                                    </td>
                                                    <td>
                                                        {{ $station->critical_level !== null
    ? number_format((float) $station->critical_level, 2) . ' m'
    : 'N/A' }}
                                                    </td>
                                                </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="sitrep-empty">
                                            No monitoring station data available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->station_source ?? 'Barangay DRRM' }}
                    </p>


                </section>

                {{-- STATUS OF LIFELINES --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>III. STATUS OF LIFELINES</span>
                    </div>

                    {{-- ROADS AND BRIDGES --}}
                    <h3>Roads and Bridges</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Roads / Bridges</th>
                                    <th>Situation / Status</th>
                                    <th>Actions Taken / Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->lifelines->where('category', 'road') as $lifeline)
                                    <tr>
                                        <td>{!! nl2br(e($lifeline->name)) !!}</td>
                                        <td>{!! nl2br(e($lifeline->status)) !!}</td>
                                        <td>{!! nl2br(e($lifeline->remarks ?? '—')) !!}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="sitrep-empty">No road or bridge records available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- POWER INTERRUPTION --}}
                    <h3>Power Interruption</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Affected Barangay</th>
                                    <th>Date and Time of Interruption</th>
                                    <th>Date and Time Restored</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->lifelines->where('category', 'power') as $lifeline)
                                                        <tr>
                                                            <td>{!! nl2br(e($lifeline->name)) !!}</td>
                                                            <td>
                                                                {{ $lifeline->interrupted_at instanceof \Carbon\CarbonInterface
    ? $lifeline->interrupted_at->format('M d, Y h:i A')
    : ($lifeline->interrupted_at ?? '—') }}
                                                            </td>
                                                            <td>
                                                                {{ $lifeline->restored_at instanceof \Carbon\CarbonInterface
    ? $lifeline->restored_at->format('M d, Y h:i A')
    : ($lifeline->restored_at ?? '—') }}
                                                            </td>
                                                            <td>{!! nl2br(e($lifeline->remarks ?? '—')) !!}</td>
                                                        </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sitrep-empty">No power interruption records available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- COMMUNICATIONS --}}
                    <h3>Communications</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Affected Barangay</th>
                                    <th>Date and Time of Interruption</th>
                                    <th>Date and Time Restored</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->lifelines->where('category', 'comms') as $lifeline)
                                                        <tr>
                                                            <td>{!! nl2br(e($lifeline->name)) !!}</td>
                                                            <td>
                                                                {{ $lifeline->interrupted_at instanceof \Carbon\CarbonInterface
    ? $lifeline->interrupted_at->format('M d, Y h:i A')
    : ($lifeline->interrupted_at ?? '—') }}
                                                            </td>
                                                            <td>
                                                                {{ $lifeline->restored_at instanceof \Carbon\CarbonInterface
    ? $lifeline->restored_at->format('M d, Y h:i A')
    : ($lifeline->restored_at ?? '—') }}
                                                            </td>
                                                            <td>{!! nl2br(e($lifeline->remarks ?? '—')) !!}</td>
                                                        </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sitrep-empty">No communications interruption records available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- WATER SUPPLY --}}
                    <h3>Water Supply</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Affected Barangay</th>
                                    <th>Date and Time of Interruption</th>
                                    <th>Date and Time Restored</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->lifelines->where('category', 'water') as $lifeline)
                                                        <tr>
                                                            <td>{!! nl2br(e($lifeline->name)) !!}</td>
                                                            <td>
                                                                {{ $lifeline->interrupted_at instanceof \Carbon\CarbonInterface
    ? $lifeline->interrupted_at->format('M d, Y h:i A')
    : ($lifeline->interrupted_at ?? '—') }}
                                                            </td>
                                                            <td>
                                                                {{ $lifeline->restored_at instanceof \Carbon\CarbonInterface
    ? $lifeline->restored_at->format('M d, Y h:i A')
    : ($lifeline->restored_at ?? '—') }}
                                                            </td>
                                                            <td>{!! nl2br(e($lifeline->remarks ?? '—')) !!}</td>
                                                        </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sitrep-empty">No water interruption records available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- PRE-EMPTIVE EVACUATION --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>IV. PRE-EMPTIVE EVACUATION</span>
                    </div>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Barangay</th>
                                    <th>No. of Barangays</th>
                                    <th>Families / Persons</th>
                                    <th>Evacuation Centers</th>
                                    <th>Evacuation Date</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->evacuations as $evacuation)
                                                        <tr>
                                                            <td>{!! nl2br(e($evacuation->barangay)) !!}</td>
                                                            <td>{{ $evacuation->no_barangays }}</td>
                                                            <td>{{ $evacuation->families }} / {{ $evacuation->persons }}</td>
                                                            <td>{{ $evacuation->centers }}</td>
                                                            <td>
                                                                {{ $evacuation->evacuation_date instanceof \Carbon\CarbonInterface
    ? $evacuation->evacuation_date->format('M d, Y')
    : ($evacuation->evacuation_date ?? '—') }}
                                                            </td>
                                                            <td>{!! nl2br(e($evacuation->remarks ?? '—')) !!}</td>
                                                        </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="sitrep-empty">No pre-emptive evacuation records available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->evacuation_source ?? '—' }}
                    </p>
                </section>

                {{-- AFFECTED POPULATION --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>V. AFFECTED POPULATION</span>
                    </div>

                    <h3>Evacuees Inside and Outside Evacuation Centers</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th rowspan="2">Barangay</th>
                                    <th rowspan="2">Evacuation Centers</th>
                                    <th colspan="2">Inside Evacuation Center</th>
                                    <th colspan="2">Outside Evacuation Center</th>
                                </tr>
                                <tr>
                                    <th>Families</th>
                                    <th>Persons</th>
                                    <th>Families</th>
                                    <th>Persons</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->populations as $population)
                                    <tr>
                                        <td>{!! nl2br(e($population->barangay)) !!}</td>
                                        <td>{{ $population->centers }}</td>
                                        <td>{{ $population->inside_families }}</td>
                                        <td>{{ $population->inside_persons }}</td>
                                        <td>{{ $population->outside_families }}</td>
                                        <td>{{ $population->outside_persons }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="sitrep-empty">No evacuee records available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <h3>Total Affected Population</h3>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Barangay</th>
                                    <th>No. of Households</th>
                                    <th>No. of Families</th>
                                    <th>No. of Individuals</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->populations as $population)
                                                                            <tr>
                                                                                <td>{!! nl2br(e($population->barangay)) !!}</td>
                                    <td>{{ $population->households ?? 'N/A' }}</td>
                                    <td>{{ $population->affected_families ?? 'N/A' }}</td>
                                    <td>{{ $population->affected_individuals ?? 'N/A' }}</td>
                                                                            </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="sitrep-empty">No affected population records available.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->population_source ?? 'MSWD/BDRRMC' }}
                    </p>
                </section>

                {{-- CASUALTIES --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>VI. CASUALTIES</span>
                    </div>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Barangay</th>
                                    <th>Name</th>
                                    <th>Gender</th>
                                    <th>Age</th>
                                    <th>Address</th>
                                    <th>Cause / Date / Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->casualties as $casualty)
                                    <tr>
                                        <td>{{ $casualty->barangay ?? '—' }}</td>
                                        <td>{{ $casualty->name ?? '—' }}</td>
                                        <td>{{ $casualty->gender ?? '—' }}</td>
                                        <td>{{ $casualty->age ?? '—' }}</td>
                                        <td>{{ $casualty->address ?? '—' }}</td>
                                        <td>{{ $casualty->cause_date_remark ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="sitrep-empty">
                                            No casualty records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->casualty_source ?? '—' }}
                    </p>
                </section>

                {{-- DAMAGED HOUSES --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>VII. DAMAGED HOUSES</span>
                    </div>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Barangay</th>
                                    <th>Partially Damaged</th>
                                    <th>Totally Damaged</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->houses as $house)
                                    <tr>
                                        <td>{{ $house->barangay ?? '—' }}</td>
                                        <td>{{ $house->partially_damaged ?? 0 }}</td>
                                        <td>{{ $house->totally_damaged ?? 0 }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="sitrep-empty">
                                            No damaged house records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->house_source ?? '—' }}
                    </p>
                </section>

                {{-- COST OF DAMAGES --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>VIII. COST OF DAMAGES</span>
                    </div>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->damageCosts as $damage)
                                    <tr>
                                        <td>{{ $damage->category ?? '—' }}</td>
                                        <td>
                                            ₱{{ number_format((float) ($damage->amount ?? 0), 2) }}
                                        </td>
                                        <td>{{ $damage->remarks ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="sitrep-empty">
                                            No cost of damage records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <p class="sitrep-source">
                        Source/s: {{ $sitrep->damage_source ?? '—' }}
                    </p>
                </section>

                {{-- OTHER INCIDENTS --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>IX. OTHER INCIDENTS</span>
                    </div>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Incident</th>
                                    <th>Status</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->incidents as $incident)
                                    <tr>
                                        <td>{{ $incident->incident ?? '—' }}</td>
                                        <td>{{ $incident->status ?? '—' }}</td>
                                        <td>{{ $incident->remarks ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="sitrep-empty">
                                            No other incident records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- ASSISTANCE PROVIDED --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>X. ASSISTANCE PROVIDED</span>
                    </div>

                    <div class="sitrep-table-wrapper">
                        <table class="sitrep-table">
                            <thead>
                                <tr>
                                    <th>Agency / Office</th>
                                    <th>Kind of Assistance</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($sitrep->assistances as $assistance)
                                    <tr>
                                        <td>{{ $assistance->agency ?? '—' }}</td>
                                        <td>{{ $assistance->kind_of_assistance ?? '—' }}</td>
                                        <td>{{ $assistance->remarks ?? '—' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="sitrep-empty">
                                            No assistance records available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- ACTIONS TAKEN --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>XI. ACTIONS TAKEN</span>
                    </div>

                    @forelse($sitrep->actions as $index => $action)
                        <div class="sitrep-narrative">
                            <strong>{{ $index + 1 }}.</strong>
                            {{ $action->description ?? '—' }}
                        </div>
                    @empty
                        <p class="sitrep-empty">
                            No actions taken have been recorded.
                        </p>
                    @endforelse
                </section>

                {{-- PHOTOGRAPHIC ATTACHMENTS --}}
                <section class="sitrep-card">
                    <div class="sitrep-section-heading">
                        <span>XII. PHOTOGRAPHIC ATTACHMENTS</span>
                    </div>

                    <h3>Municipal SitRep Attachments</h3>

                    <div class="sitrep-photo-grid">
                        @forelse($sitrep->photos as $photo)
                            <div class="sitrep-photo-card">
                                <a href="{{ $photo->url }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ $photo->url }}" alt="Municipal SitRep photographic attachment" loading="lazy">
                                </a>

                                <p>Municipal SitRep Attachment</p>
                            </div>
                        @empty
                            <p class="sitrep-empty">
                                No municipal SitRep photographs attached.
                            </p>
                        @endforelse
                    </div>

                    <h3>Original Field Report Evidence</h3>

                    @forelse($sitrep->fieldReports as $fieldReport)
                        @if($fieldReport->photos->isNotEmpty())
                            <div class="sitrep-field-photo-group">
                                <h4>
                                    Field Report #{{ $fieldReport->id }}
                                    @if($fieldReport->reportType)
                                        — {{ $fieldReport->reportType->name }}
                                    @endif
                                </h4>

                                <div class="sitrep-photo-grid">
                                    @foreach($fieldReport->photos as $fieldPhoto)
                                        @if($fieldPhoto->photo_url)
                                            <div class="sitrep-photo-card">
                                                <a href="{{ $fieldPhoto->photo_url }}" target="_blank" rel="noopener noreferrer">
                                                    <img src="{{ $fieldPhoto->photo_url }}"
                                                        alt="{{ $fieldPhoto->original_filename ?? 'Field report evidence' }}" loading="lazy">
                                                </a>

                                                <p>
                                                    {{ $fieldPhoto->original_filename ?? 'Field report evidence' }}
                                                </p>

                                                @if($fieldPhoto->captured_at)
                                                    <small>
                                                        Captured:
                                                        {{ $fieldPhoto->captured_at->format('M d, Y h:i A') }}
                                                    </small>
                                                @endif

                                                @if($fieldPhoto->latitude && $fieldPhoto->longitude)
                                                    <small>
                                                        Coordinates:
                                                        {{ $fieldPhoto->latitude }},
                                                        {{ $fieldPhoto->longitude }}
                                                    </small>
                                                @endif
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    @empty
                        <p class="sitrep-empty">
                            No linked field report photographs available.
                        </p>
                    @endforelse
                </section>


            {{-- SOURCE BARANGAY SITREPS --}}
            <section class="sitrep-card">
                <div class="sitrep-section-heading">
                    <span>CONSOLIDATED BARANGAY REPORTS</span>
                </div>

                <p class="sitrep-description">
                    The following approved barangay SitReps were used as sources for this municipal report.
                </p>

                <div class="sitrep-table-wrapper">
                    <table class="sitrep-table">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Barangay</th>
                                <th>Field Reports</th>
                                <th>Families</th>
                                <th>Worst Level</th>
                                <th>Evacuation Status</th>
                                <th>Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sitrep->bdrrmoSitreps as $barangaySitrep)
                                <tr>
                                    <td>{{ $barangaySitrep->reference }}</td>
                                    <td>{{ $barangaySitrep->barangay }}</td>
                                    <td>{{ $barangaySitrep->report_count }}</td>
                                    <td>{{ $barangaySitrep->families }}</td>
                                    <td>{{ $barangaySitrep->worst_level ?? '—' }}</td>
                                    <td>{{ $barangaySitrep->evacuation_status ?? '—' }}</td>
                                    <td>
                                        {{ $barangaySitrep->submitted_at?->format('M d, Y h:i A') ?? '—' }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="sitrep-empty">
                                        No linked barangay SitReps found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

        </div>
@endsection

@push('styles')
        <style>
            .sitrep-show {
                width: 100%;
                max-width: 1400px;
                margin: 0 auto;
            }

            .sitrep-page-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                flex-wrap: wrap;
                gap: 16px;
                margin-bottom: 24px;
            }

            .sitrep-page-header h1 {
                margin: 0 0 5px;
                font-size: 25px;
                font-weight: 700;
                color: var(--fi-text, #1f2937);
            }

            .sitrep-page-header p {
                margin: 0;
                color: var(--fi-muted, #6b7280);
            }

            .sitrep-actions {
                display: flex;
                flex-wrap: wrap;
                gap: 8px;
            }

            .sitrep-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 9px 14px;
                border-radius: 7px;
                text-decoration: none;
                font-size: 13px;
                font-weight: 600;
            }

            .sitrep-btn-primary {
                background: var(--fi-primary, #2563eb);
                color: #fff;
            }

            .sitrep-btn-secondary {
                background: var(--fi-surface, #fff);
                color: var(--fi-text, #374151);
                border: 1px solid var(--fi-border, #d1d5db);
            }

            .sitrep-card {
                background: var(--fi-surface, #fff);
                border: 1px solid var(--fi-border, #e5e7eb);
                border-radius: 10px;
                padding: 22px;
                margin-bottom: 20px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, .04);
            }

            .sitrep-section-heading {
                background: #eaf1fb;
                border-left: 4px solid #2563eb;
                padding: 12px 15px;
                margin-bottom: 18px;
                color: #1e3a5f;
                font-weight: 700;
                font-size: 14px;
            }

            .sitrep-info-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 20px;
            }

            .sitrep-info-item label {
                display: block;
                margin-bottom: 5px;
                color: var(--fi-muted, #6b7280);
                font-size: 12px;
            }

            .sitrep-info-item strong {
                display: block;
                color: var(--fi-text, #1f2937);
                font-size: 14px;
                font-weight: 600;
                overflow-wrap: anywhere;
            }

            .sitrep-card h3 {
                margin: 18px 0 12px;
                font-size: 15px;
                color: var(--fi-text, #1f2937);
            }

            .sitrep-narrative,
            .sitrep-description {
                color: var(--fi-text, #374151);
                font-size: 14px;
                line-height: 1.7;
                white-space: normal;
            }

            .sitrep-source {
                margin-top: 12px;
                color: var(--fi-muted, #6b7280);
                font-size: 12px;
                font-style: italic;
            }

            .sitrep-table-wrapper {
                width: 100%;
                overflow-x: auto;
            }

            .sitrep-table {
                width: 100%;
                border-collapse: collapse;
                font-size: 13px;
            }

            .sitrep-table th,
            .sitrep-table td {
                padding: 11px 12px;
                border: 1px solid var(--fi-border, #e5e7eb);
                text-align: left;
                vertical-align: top;
            }

            .sitrep-table th {
                background: #f3f6fa;
                color: #374151;
                font-weight: 700;
                white-space: nowrap;
            }

            .sitrep-table td {
                color: var(--fi-text, #374151);
            }

            .sitrep-empty {
                text-align: center !important;
                color: var(--fi-muted, #6b7280) !important;
                padding: 20px !important;
            }

            @media (max-width: 700px) {
                .sitrep-info-grid {
                    grid-template-columns: 1fr;
                }

                .sitrep-page-header {
                    align-items: flex-start;
                    flex-direction: column;
                }

                .sitrep-actions {
                    width: 100%;
                }
            }

            .sitrep-photo-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
        margin-top: 12px;
    }

    .sitrep-photo-card {
        min-width: 0;
        padding: 10px;
        border: 1px solid var(--fi-border, #e5e7eb);
        border-radius: 8px;
        background: var(--fi-background, #f9fafb);
    }

    .sitrep-photo-card a {
        display: block;
    }

    .sitrep-photo-card img {
        display: block;
        width: 100%;
        height: 190px;
        object-fit: cover;
        border-radius: 6px;
        background: #e5e7eb;
    }

    .sitrep-photo-card p {
        margin: 9px 0 4px;
        font-size: 13px;
        font-weight: 600;
        color: var(--fi-text, #374151);
        overflow-wrap: anywhere;
    }

    .sitrep-photo-card small {
        display: block;
        margin-top: 4px;
        color: var(--fi-muted, #6b7280);
        font-size: 11px;
        overflow-wrap: anywhere;
    }

    .sitrep-field-photo-group {
        margin-top: 22px;
    }

    .sitrep-field-photo-group h4 {
        margin-bottom: 10px;
        color: var(--fi-text, #374151);
        font-size: 14px;
    }
        </style>
@endpush
