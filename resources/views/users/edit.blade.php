<x-app-layout>
    <div class="max-w-lg mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Edit User — {{ $user->name }}</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.update', $user) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="block font-medium">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Role</label>
                <select name="role" class="border rounded w-full p-2" required>
                    <option value="admin" @selected($user->role == 'admin')>Admin</option>
                    <option value="clinician" @selected($user->role == 'clinician')>Clinician</option>
                    <option value="facility_manager" @selected($user->role == 'facility_manager')>Facility Manager</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" value="1" id="is_active" @checked($user->is_active)>
                <label for="is_active">Account Active</label>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save Changes</button>
        </form>
    </div>
</x-app-layout>