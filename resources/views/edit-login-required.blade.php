<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-lg font-semibold text-gray-900">
            {{ __('auth.login_required_to_edit_title') }}
        </h2>
        <p class="mt-2 text-sm text-gray-600">
            {{ __('auth.login_required_to_edit_message') }}
        </p>
    </div>

    <div class="flex flex-col gap-4">
        <a href="{{ route('login', ['redirect' => $redirect]) }}"
           class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            {{ __('Log in') }}
        </a>
        <a href="{{ route('register', ['redirect' => $redirect]) }}"
           class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
            {{ __('Register') }}
        </a>
    </div>
</x-guest-layout>
