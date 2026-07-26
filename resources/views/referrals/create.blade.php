<x-app-layout>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Record Referral — {{ $patient->name }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('referrals.store', $patient) }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Related Complication (optional)</label>
                <select name="complication_id" class="border rounded w-full p-2">
                    <option value="">-- None --</option>
                    @foreach ($complications as $complication)
                        <option value="{{ $complication->id }}" @selected(old('complication_id') == $complication->id)>
                            {{ $complication->type }} — {{ $complication->date_identified }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">Reason for Referral</label>
                <input type="text" name="reason" value="{{ old('reason') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Receiving Facility</label>
                <input type="text" name="receiving_facility" value="{{ old('receiving_facility') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Referral Date</label>
                <input type="date" name="referral_date" value="{{ old('referral_date') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Outcome</label>
                <select name="outcome" class="border rounded w-full p-2" required>
                    <option value="pending" selected>Pending</option>
                    <option value="admitted">Admitted</option>
                    <option value="treated_and_returned">Treated and Returned</option>
                    <option value="deceased">Deceased</option>
                </select>
            </div>

            <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded">
                Save Referral
            </button>
        </form>
    </div>
</x-app-layout>