<x-app-layout>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-6">Facility Dashboard</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="bg-white border rounded p-4 text-center">
                <p class="text-3xl font-bold">{{ $totalPatients }}</p>
                <p class="text-sm text-gray-500">Total Patients</p>
            </div>
            <div class="bg-white border rounded p-4 text-center">
                <p class="text-3xl font-bold">{{ $ancCoverage }}</p>
                <p class="text-sm text-gray-500">ANC Coverage</p>
            </div>
            <div class="bg-white border rounded p-4 text-center">
                <p class="text-3xl font-bold text-red-600">{{ $highRiskCount }}</p>
                <p class="text-sm text-gray-500">High-Risk Patients</p>
            </div>
            <div class="bg-white border rounded p-4 text-center">
                <p class="text-3xl font-bold">{{ $deliveriesCount }}</p>
                <p class="text-sm text-gray-500">Deliveries</p>
            </div>
        </div>
    </div>
</x-app-layout>