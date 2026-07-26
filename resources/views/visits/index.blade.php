<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-bold">Visit History — {{ $patient->name }}</h1>
            <a href="{{ route('visits.create', $patient) }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                + New Visit
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Date</th>
                    <th class="border p-2">Weight</th>
                    <th class="border p-2">BP</th>
                    <th class="border p-2">FHR</th>
                    <th class="border p-2">High Risk</th>
                    <th class="border p-2">Next Appointment</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($visits as $visit)
                    <tr>
                        <td class="border p-2">{{ $visit->visit_date }}</td>
                        <td class="border p-2">{{ $visit->weight }}</td>
                        <td class="border p-2">{{ $visit->blood_pressure }}</td>
                        <td class="border p-2">{{ $visit->fetal_heart_rate }}</td>
                        <td class="border p-2">{{ $visit->high_risk_flag ? 'Yes' : 'No' }}</td>
                        <td class="border p-2">{{ $visit->next_appointment_date }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border p-2 text-center text-gray-500">No visits recorded yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>