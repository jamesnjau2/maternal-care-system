<x-app-layout>
    <div class="max-w-md mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Two-Factor Verification</h1>
        <p class="mb-4">Enter the 6-digit code from your authenticator app.</p>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('2fa.check') }}" class="space-y-4">
            @csrf
            <input type="text" name="one_time_password" class="border rounded w-full p-2" required autofocus>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Verify</button>
        </form>
    </div>
</x-app-layout>