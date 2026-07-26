<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-xl font-bold">Facilities</h1>
            <a href="{{ route('facilities.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Add Facility</a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <table class="w-full border-collapse border">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Name</th>
                    <th class="border p-2">Level</th>
                    <th class="border p-2">Location</th>
                    <th class="border p-2">Patients</th>
                    <th class="border p-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($facilities as $facility)
                    <tr>
                        <td class="border p-2">{{ $facility->name }}</td>
                        <td class="border p-2">Level {{ $facility->level }}</td>
                        <td class="border p-2">{{ $facility->location }}</td>
                        <td class="border p-2">{{ $facility->patients_count }}</td>
                        <td class="border p-2">
                            <a href="{{ route('facilities.edit', $facility) }}" class="text-blue-600 underline">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border p-2 text-center text-gray-500">No facilities yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>