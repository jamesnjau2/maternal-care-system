<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-bold">Antenatal Visits Report ({{ $from }} to {{ $to }})</h1>
            <div class="flex gap-2">
                <a href="{{ route('reports.antenatal-visits.pdf', ['from' => $from, 'to' => $to]) }}" class="bg-gray-700 text-white px-3 py-2 rounded text-sm">Export PDF</a>
                <a href="{{ route('reports.antenatal-visits.excel', ['from' => $from, 'to' => $to]) }}" class="bg-green-700 text-white px-3 py-2 rounded text-sm">Export Excel</a>
            </div>
        </div>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Patient</th>
                    <th class="border p-2">Visit Date</th>
                    <th class="border p-2">Weight</th>
                    <th class="border p-2">BP</th>
                    <th class="border p-2">High Risk</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($visits as $visit)
                    <tr>
                        <td class="border p-2">{{ $visit->patient->name }}</td>
                        <td class="border p-2">{{ $visit->visit_date }}</td>
                        <td class="border p-2">{{ $visit->weight }}</td>
                        <td class="border p-2">{{ $visit->blood_pressure }}</td>
                        <td class="border p-2">{{ $visit->high_risk_flag ? 'Yes' : 'No' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border p-2 text-center text-gray-500">No visits found in this range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>