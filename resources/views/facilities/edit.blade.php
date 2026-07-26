<x-app-layout>
    <div class="max-w-lg mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Edit Facility</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('facilities.update', $facility) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium">Facility Name</label>
                <input type="text" name="name" value="{{ old('name', $facility->name) }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Level</label>
                <select name="level" class="border rounded w-full p-2" required>
                    <option value="1" @selected($facility->level == '1')>Level 1 (Dispensary/Health Centre)</option>
                    <option value="2" @selected($facility->level == '2')>Level 2 (Hospital)</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Location</label>
                <input type="text" name="location" value="{{ old('location', $facility->location) }}" class="border rounded w-full p-2">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save Changes</button>
        </form>
    </div>
</x-app-layout>