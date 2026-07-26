<x-app-layout>
    <div class="max-w-3xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-6">Reports</h1>

        <div class="grid gap-4">
            <a href="{{ route('reports.dashboard') }}" class="block bg-white border rounded p-4 hover:bg-gray-50">
                <strong>Facility Dashboard</strong>
                <p class="text-sm text-gray-500">Key indicators: ANC coverage, high-risk count, deliveries</p>
            </a>

            <form method="GET" action="{{ route('reports.antenatal-visits') }}" class="bg-white border rounded p-4">
                <strong>Antenatal Visits Report</strong>
                <div class="flex gap-4 mt-2 items-end">
                    <div>
                        <label class="block text-sm">From</label>
                        <input type="date" name="from" class="border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm">To</label>
                        <input type="date" name="to" class="border rounded p-2" required>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">View</button>
                </div>
            </form>

            <form method="GET" action="{{ route('reports.complications') }}" class="bg-white border rounded p-4">
                <strong>Complications & Referral Report</strong>
                <div class="flex gap-4 mt-2 items-end">
                    <div>
                        <label class="block text-sm">From</label>
                        <input type="date" name="from" class="border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm">To</label>
                        <input type="date" name="to" class="border rounded p-2" required>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">View</button>
                </div>
            </form>

            <form method="GET" action="{{ route('reports.outcomes') }}" class="bg-white border rounded p-4">
                <strong>Maternal & Neonatal Outcomes Report</strong>
                <div class="flex gap-4 mt-2 items-end">
                    <div>
                        <label class="block text-sm">From</label>
                        <input type="date" name="from" class="border rounded p-2" required>
                    </div>
                    <div>
                        <label class="block text-sm">To</label>
                        <input type="date" name="to" class="border rounded p-2" required>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">View</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>