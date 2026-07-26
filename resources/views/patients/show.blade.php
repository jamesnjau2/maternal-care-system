<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">{{ $patient->name }} — Patient Profile</h1>
        <p><strong>Patient ID:</strong> {{ $patient->patient_id }}</p>
        <p><strong>ANC Card No:</strong> {{ $patient->anc_card_number }}</p>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded my-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex gap-4 mt-4 flex-wrap">
            <a href="{{ route('visits.index', $patient) }}" class="text-blue-600 underline">Antenatal Visit History</a>
            <a href="{{ route('complications.create', $patient) }}" class="text-red-600 underline">Record Complication</a>
            <a href="{{ route('referrals.create', $patient) }}" class="text-red-600 underline">Record Referral</a>
            <a href="{{ route('newborns.create', $patient) }}" class="text-green-600 underline">Record Newborn</a>
            <a href="{{ route('family-planning.create', $patient) }}" class="text-green-600 underline">Family Planning</a>
        </div>
    </div>
</x-app-layout>