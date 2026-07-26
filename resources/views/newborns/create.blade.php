<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Record Newborn — {{ $patient->name }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('newborns.store', $patient) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Date of Birth</label>
                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Weight (kg)</label>
                <input type="number" step="0.01" name="weight" value="{{ old('weight') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Sex</label>
                <select name="sex" class="border rounded w-full p-2" required>
                    <option value="">-- Select --</option>
                    <option value="male" @selected(old('sex') == 'male')>Male</option>
                    <option value="female" @selected(old('sex') == 'female')>Female</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Feeding Method</label>
                <select name="feeding_method" class="border rounded w-full p-2" required>
                    <option value="">-- Select --</option>
                    <option value="breastfeeding" @selected(old('feeding_method') == 'breastfeeding')>Breastfeeding</option>
                    <option value="formula" @selected(old('feeding_method') == 'formula')>Formula</option>
                    <option value="mixed" @selected(old('feeding_method') == 'mixed')>Mixed</option>
                </select>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium">APGAR Score (1 min)</label>
                    <input type="number" name="apgar_score_1min" min="0" max="10" value="{{ old('apgar_score_1min') }}" class="border rounded w-full p-2">
                </div>
                <div>
                    <label class="block font-medium">APGAR Score (5 min)</label>
                    <input type="number" name="apgar_score_5min" min="0" max="10" value="{{ old('apgar_score_5min') }}" class="border rounded w-full p-2">
                </div>
            </div>

            <div>
                <label class="block font-medium">Notes</label>
                <textarea name="notes" class="border rounded w-full p-2">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded">
                Save Newborn Record
            </button>
        </form>
    </div>
</x-app-layout>