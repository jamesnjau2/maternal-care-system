<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-bold">Patients</h1>
            <a href="{{ route('patients.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                + Register Patient
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <form method="GET" class="mb-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="Search by name, patient ID, or phone"
                   class="border rounded w-full p-2">
        </form>

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Patient ID</th>
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Contact</th>
                    <th class="border p-2">ANC Card No.</th>
                    <th class="border p-2">EDD</th>
                    <th class="border p-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td class="border p-2">{{ $patient->patient_id }}</td>
                        <td class="border p-2">{{ $patient->name }}</td>
                        <td class="border p-2">{{ $patient->contact }}</td>
                        <td class="border p-2">{{ $patient->anc_card_number }}</td>
                        <td class="border p-2">{{ $patient->edd }}</td>
                        <td class="border p-2">
                            <a href="{{ route('patients.show', $patient) }}" class="text-blue-600 underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border p-2 text-center text-gray-500">No patients found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $patients->links() }}
        </div>
    </div>
</x-app-layout>