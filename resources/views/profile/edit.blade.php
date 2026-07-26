<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>
    @if (auth()->user()->isAdmin())
    <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg mb-6">
        <h2 class="text-lg font-medium">Two-Factor Authentication</h2>
        @if (auth()->user()->two_factor_enabled)
            <p class="text-green-600 mt-2">2FA is currently enabled.</p>
            <form method="POST" action="{{ route('2fa.disable') }}" class="mt-2">
                @csrf
                <button type="submit" class="text-red-600 underline">Disable 2FA</button>
            </form>
        @else
            <p class="text-gray-600 mt-2">2FA is not enabled.</p>
            <a href="{{ route('2fa.setup') }}" class="text-blue-600 underline">Set up 2FA</a>
        @endif
    </div>
@endif
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
