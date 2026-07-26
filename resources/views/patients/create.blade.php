<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Register New Patient</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('patients.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">National ID Number</label>
                <input type="text" name="id_number" value="{{ old('id_number') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Phone Contact</label>
                <input type="text" name="contact" value="{{ old('contact') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Next of Kin</label>
                <input type="text" name="next_of_kin" value="{{ old('next_of_kin') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Last Menstrual Period (LMP)</label>
                <input type="date" name="lmp_date" value="{{ old('lmp_date') }}" class="border rounded w-full p-2">
                <p class="text-sm text-gray-500">Expected Date of Delivery will be calculated automatically.</p>
            </div>

            <div>
                <label class="block font-medium">Facility</label>
                <select name="facility_id" class="border rounded w-full p-2">
                    <option value="">-- Select Facility --</option>
                    @foreach ($facilities as $facility)
                        <option value="{{ $facility->id }}" @selected(old('facility_id') == $facility->id)>
                            {{ $facility->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Register Patient
            </button>
        </form>
    </div>
</x-app-layout>