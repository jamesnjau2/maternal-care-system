<x-app-layout>
    <div class="max-w-md mx-auto py-8">
        <h1 class="text-xl font-bold mb-4">Set Up Two-Factor Authentication</h1>

        <p class="mb-4">Scan this QR code with Google Authenticator or a similar app:</p>

        <div class="bg-white p-4 inline-block border rounded">
            {!! $qrCodeSvg !!}
        </div>
        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded my-4">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('2fa.enable') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label class="block font-medium">Enter the 6-digit code from your app</label>
                <input type="text" name="one_time_password" class="border rounded w-full p-2" required autofocus>
            </div>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Enable 2FA</button>
        </form>
    </div>
</x-app-layout>