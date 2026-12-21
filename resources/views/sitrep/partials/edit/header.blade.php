<div class="sitrep-edit-header">
    <div>
        <h2>Edit Municipal Situational Report</h2>
        <p>Report No. {{ $sitrep->report_no }}</p>
    </div>

    <a href="{{ route('sitreps.show', $sitrep) }}" class="fi-button fi-button-secondary">
        Back to Report
    </a>
</div>
