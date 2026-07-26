<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Complications & Referral Report ({{ $from }} to {{ $to }})</h1>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Patient</th>
                    <th class="border p-2">Type</th>
                    <th class="border p-2">Date</th>
                    <th class="border p-2">Description</th>
                    <th class="border p-2">Referral Outcome</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($complications as $c)
                    <tr>
                        <td class="border p-2">{{ $c->patient->name }}</td>
                        <td class="border p-2">{{ $c->type }}</td>
                        <td class="border p-2">{{ $c->date_identified }}</td>
                        <td class="border p-2">{{ $c->description }}</td>
                        <td class="border p-2">{{ $c->referral->outcome ?? '—' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border p-2 text-center text-gray-500">No complications found in this range.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>