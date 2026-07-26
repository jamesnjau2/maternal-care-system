<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Maternal & Neonatal Outcomes ({{ $from }} to {{ $to }})</h1>

        <h2 class="font-bold mt-6 mb-2">Newborns</h2>
        <table class="w-full border-collapse border mb-8">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Patient</th>
                    <th class="border p-2">DOB</th>
                    <th class="border p-2">Weight</th>
                    <th class="border p-2">APGAR (1/5 min)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($newborns as $n)
                    <tr>
                        <td class="border p-2">{{ $n->patient->name }}</td>
                        <td class="border p-2">{{ $n->date_of_birth }}</td>
                        <td class="border p-2">{{ $n->weight }}</td>
                        <td class="border p-2">{{ $n->apgar_score_1min }}/{{ $n->apgar_score_5min }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="border p-2 text-center text-gray-500">No records found.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h2 class="font-bold mb-2">Referrals</h2>
        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Patient</th>
                    <th class="border p-2">Reason</th>
                    <th class="border p-2">Facility</th>
                    <th class="border p-2">Outcome</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($referrals as $r)
                    <tr>
                        <td class="border p-2">{{ $r->patient->name }}</td>
                        <td class="border p-2">{{ $r->reason }}</td>
                        <td class="border p-2">{{ $r->receiving_facility }}</td>
                        <td class="border p-2">{{ $r->outcome }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="border p-2 text-center text-gray-500">No referrals found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>