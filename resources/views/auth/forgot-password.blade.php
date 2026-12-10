<x-guest-layout>
    <div class="mb-4 text-sm text-gray-300">
        Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-white">Email</label>
            <input id="email" class="block mt-1 w-full rounded-md border-gray-300 bg-white text-gray-900 focus:border-blue-400 focus:ring-blue-400" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                Email Password Reset Link
            </button>
        </div>
    </form>
</x-guest-layout>
