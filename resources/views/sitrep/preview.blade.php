@extends('layouts.app')

@section('content')
        <div class="sitrep-preview-page">

            <div class="sitrep-preview-header">
                <div>
                    <h1>Municipal SitRep Preview</h1>
                    <p>{{ $sitrep->report_no }} — {{ $sitrep->subject }}</p>
                </div>

                <div class="sitrep-preview-actions">
                    <a href="{{ route('sitreps.show', $sitrep) }}" class="preview-btn secondary">
                        Back to Report
                    </a>

                    <a href="{{ route('sitreps.pdf.download', $sitrep) }}" class="preview-btn primary">
                        Download PDF
                    </a>

                    <a href="{{ route('sitreps.doc', $sitrep) }}" class="preview-btn secondary">
                        Download DOC
                    </a>
                </div>
            </div>

            <div class="sitrep-pdf-container">
    <iframe src="{{ route('sitreps.preview', $sitrep) }}" title="Municipal Situational Report PDF Preview">
    </iframe>
            </div>

        </div>
@endsection

@push('styles')
    <style>
        .sitrep-preview-page {
            width: 100%;
        }

        .sitrep-preview-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .sitrep-preview-header h1 {
            margin: 0 0 5px;
            font-size: 24px;
            color: var(--fi-text, #1f2937);
        }

        .sitrep-preview-header p {
            margin: 0;
            color: var(--fi-muted, #6b7280);
        }

        .sitrep-preview-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .preview-btn {
            display: inline-flex;
            align-items: center;
            padding: 9px 14px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .preview-btn.primary {
            background: var(--fi-primary, #2563eb);
            color: white;
        }

        .preview-btn.secondary {
            background: var(--fi-surface, white);
            color: var(--fi-text, #374151);
            border: 1px solid var(--fi-border, #d1d5db);
        }

        .sitrep-pdf-container {
            width: 100%;
            height: calc(100vh - 230px);
            min-height: 700px;
            overflow: hidden;
            border: 1px solid var(--fi-border, #d1d5db);
            border-radius: 10px;
            background: #e5e7eb;
        }

        .sitrep-pdf-container iframe {
            display: block;
            width: 100%;
            height: 100%;
            border: 0;
            background: white;
        }

        @media (max-width: 700px) {
            .sitrep-preview-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .sitrep-pdf-container {
                height: 75vh;
                min-height: 500px;
            }
        }
    </style>
@endpush
