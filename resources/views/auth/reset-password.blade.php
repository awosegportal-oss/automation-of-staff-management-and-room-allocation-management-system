<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <label for="email" class="block text-sm font-medium text-white">Email</label>
            <input id="email" class="block mt-1 w-full rounded-md border-gray-300 bg-white text-gray-900 focus:border-blue-400 focus:ring-blue-400" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password" class="block text-sm font-medium text-white">Password</label>
            <input id="password" class="block mt-1 w-full rounded-md border-gray-300 bg-white text-gray-900 focus:border-blue-400 focus:ring-blue-400" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="mt-4">
            <label for="password_confirmation" class="block text-sm font-medium text-white">Confirm Password</label>
            <input id="password_confirmation" class="block mt-1 w-full rounded-md border-gray-300 bg-white text-gray-900 focus:border-blue-400 focus:ring-blue-400" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md text-sm font-medium hover:bg-blue-700">
                Reset Password
            </button>
        </div>
    </form>
</x-guest-layout>
