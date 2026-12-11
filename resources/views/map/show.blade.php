<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Report - Command Center</title>
    <!-- Assuming you are using Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md overflow-hidden">

        <!-- Header -->
        <div class="bg-gray-800 text-white p-6 flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold">Field Report Review</h1>
                <p class="text-gray-300 text-sm">UUID: {{ $fieldReport->client_uuid }}</p>
            </div>
            <span class="px-3 py-1 rounded-full text-sm font-bold uppercase
                @if($fieldReport->status === 'pending') bg-yellow-500 text-yellow-900
                @elseif($fieldReport->status === 'verified') bg-green-500 text-green-900
                @else bg-red-500 text-red-900 @endif">
                {{ $fieldReport->status }}
            </span>
        </div>

        <div class="p-6">
            <!-- Basic Info -->
            <div class="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <p class="text-sm text-gray-500">Barangay</p>
                    <p class="font-semibold">{{ $fieldReport->barangay }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Observed At</p>
                    <p class="font-semibold">{{ $fieldReport->observed_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>

            <!-- FLOOD INTEL PANEL (Now using the $floodIntel variable passed from controller) -->
            @if($floodIntel)
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                    <h3 class="text-lg font-bold text-blue-900 mb-2">Automated Flood Intel</h3>

                    @if(!empty($floodIntel['error']))
                        <p class="text-red-600 font-bold">{{ $floodIntel['error'] }}</p>
                    @else
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                            <div>
                                <p class="text-gray-500">Base Elevation</p>
                                <p class="font-semibold">{{ $floodIntel['base_elevation'] }} m</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Reported Depth</p>
                                <p class="font-semibold">{{ $floodIntel['reported_depth'] }} m</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Abs. Water Level</p>
                                <p class="font-semibold">{{ $floodIntel['absolute_water_level'] }} m</p>
                            </div>
                            <div>
                                <p class="text-gray-500">Risk Assessment</p>
                                <p class="font-bold uppercase text-{{ $floodIntel['color'] }}-600">
                                    {{ $floodIntel['risk_level'] }}
                                </p>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Dynamic Values (The core form data) -->
            <h3 class="text-lg font-bold border-b pb-2 mb-4">Report Details</h3>
            <div class="space-y-3 mb-6">
                @foreach($fieldReport->values as $value)
                    <div class="flex justify-between border-b border-gray-100 pb-2">
                        <span
                            class="text-gray-600">{{ $value->reportField->label ?? $value->reportField->field_key }}</span>
                        <span class="font-medium">{{ $value->value }}</span>
                    </div>
                @endforeach
            </div>

            <!-- Actions -->
            @if($fieldReport->status === 'pending')
                <div class="flex space-x-4 border-t pt-6">
                    <form action="{{ route('command-center.review', $fieldReport) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="status" value="verified">
                        <button type="submit"
                            class="w-full bg-green-600 text-white font-bold py-2 px-4 rounded hover:bg-green-700">
                            Verify Report
                        </button>
                    </form>

                    <form action="{{ route('command-center.review', $fieldReport) }}" method="POST" class="flex-1">
                        @csrf
                        <input type="hidden" name="status" value="rejected">
                        <button type="submit"
                            class="w-full bg-red-600 text-white font-bold py-2 px-4 rounded hover:bg-red-700">
                            Reject Report
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>

</body>

</html>
