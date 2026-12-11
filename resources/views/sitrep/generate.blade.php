<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Situational Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 700px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 8px;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 7px;
            box-sizing: border-box;
        }

        button {
            margin-top: 24px;
            padding: 12px 20px;
            background: #1d4ed8;
            color: white;
            border: 0;
            border-radius: 5px;
            cursor: pointer;
        }

        .error {
            color: #b91c1c;
            margin-top: 12px;
        }

        .help {
            color: #555;
            font-size: 14px;
            margin-top: 6px;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Generate Situational Report</h2>

        <p>
            Generate a draft SitRep using verified field reports
            submitted within the selected reporting period.
        </p>

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('sitrep.generate.store') }}">
            @csrf

            <label for="subject">Report Subject</label>
            <input type="text" id="subject" name="subject" value="{{ old('subject', 'Flood Situation Report') }}"
                required>

            <label for="start_at">Reporting Period Start</label>
            <input type="datetime-local" id="start_at" name="start_at" value="{{ old('start_at') }}" required>

            <label for="end_at">Reporting Period End</label>
            <input type="datetime-local" id="end_at" name="end_at" value="{{ old('end_at') }}" required>

            <p class="help">
                Only verified field reports will be included.
                Reports without an observation timestamp will use their
                submission timestamp.
            </p>

            <button type="submit">
                Generate SitRep Draft
            </button>
        </form>

        <p>
            <a href="{{ route('command-center.index') }}">
                Back to Command Center
            </a>
        </p>
    </div>

</body>

</html>
