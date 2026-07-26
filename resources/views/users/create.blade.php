<x-app-layout>
    <div class="max-w-lg mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Add User</h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('users.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block font-medium">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Password</label>
                <input type="password" name="password" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Confirm Password</label>
                <input type="password" name="password_confirmation" class="border rounded w-full p-2" required>
            </div>

            <div>
                <label class="block font-medium">Role</label>
                <select name="role" class="border rounded w-full p-2" required>
                    <option value="admin">Admin</option>
                    <option value="clinician">Clinician</option>
                    <option value="facility_manager">Facility Manager</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Create User</button>
        </form>
    </div>
</x-app-layout>