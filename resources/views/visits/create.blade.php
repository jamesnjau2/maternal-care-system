<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">
            New Antenatal Visit — {{ $patient->name }}
        </h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('visits.store', $patient) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Visit Date</label>
                <input type="date" name="visit_date" value="{{ old('visit_date') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Weight (kg)</label>
                <input type="number" step="0.01" name="weight" value="{{ old('weight') }}" class="border rounded w-full p-2">
            </div>

            <div>
                <label class="block font-medium">Blood Pressure</label>
                <input type="text" name="blood_pressure" placeholder="e.g. 120/80" value="{{ old('blood_pressure') }}" class="border rounded w-full p-2">
            </div>

            <div>
                <label class="block font-medium">Fetal Heart Rate (bpm)</label>
                <input type="number" name="fetal_heart_rate" value="{{ old('fetal_heart_rate') }}" class="border rounded w-full p-2">
            </div>

            <div>
                <label class="block font-medium">Urinalysis</label>
                <input type="text" name="urinalysis" value="{{ old('urinalysis') }}" class="border rounded w-full p-2">
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="tetanus_toxoid_given" value="1" id="tt">
                <label for="tt">Tetanus Toxoid Given</label>
            </div>

            <div>
                <label class="block font-medium">Supplementation</label>
                <input type="text" name="supplementation" placeholder="e.g. Iron, Folic Acid" value="{{ old('supplementation') }}" class="border rounded w-full p-2">
            </div>

            <div>
                <label class="block font-medium">Complications Noted</label>
                <textarea name="complications_noted" class="border rounded w-full p-2">{{ old('complications_noted') }}</textarea>
            </div>

            <div>
                <label class="block font-medium">Next Appointment Date</label>
                <input type="date" name="next_appointment_date" value="{{ old('next_appointment_date') }}" class="border rounded w-full p-2">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">
                Save Visit
            </button>
        </form>
    </div>
</x-app-layout>