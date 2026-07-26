<x-app-layout>
    <div class="max-w-5xl mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Audit Logs</h1>

        <table class="w-full border-collapse border text-sm">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2">Date/Time</th>
                    <th class="border p-2">User</th>
                    <th class="border p-2">Action</th>
                    <th class="border p-2">Description</th>
                    <th class="border p-2">IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td class="border p-2">{{ $log->created_at->format('Y-m-d H:i:s') }}</td>
                        <td class="border p-2">{{ $log->user->name ?? 'Unknown' }}</td>
                        <td class="border p-2">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</td>
                        <td class="border p-2">{{ $log->description }}</td>
                        <td class="border p-2">{{ $log->ip_address }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="border p-2 text-center text-gray-500">No activity recorded yet.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</x-app-layout>