<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Record Complication — {{ $patient->name }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('complications.store', $patient) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Type</label>
                <select name="type" class="border rounded w-full p-2" required>
                    <option value="">-- Select Type --</option>
                    <option value="antenatal" @selected(old('type') == 'antenatal')>Antenatal</option>
                    <option value="postnatal_maternal" @selected(old('type') == 'postnatal_maternal')>Postnatal (Maternal)</option>
                    <option value="neonatal" @selected(old('type') == 'neonatal')>Neonatal</option>
                </select>
            </div>

            <div>
                <label class="block font-medium">Description</label>
                <textarea name="description" class="border rounded w-full p-2" required>{{ old('description') }}</textarea>
            </div>

            <div>
                <label class="block font-medium">Date Identified</label>
                <input type="date" name="date_identified" value="{{ old('date_identified') }}" class="border rounded w-full p-2" required>
            </div>

            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                Save Complication
            </button>
        </form>
    </div>
</x-app-layout>