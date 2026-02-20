<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('dashboard.migrate_legacy') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <p class="text-gray-600 mb-6">
                        Enter your admin or review token from an existing translation account to link it to your user account.
                    </p>

                    @if ($errors->any())
                        <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('dashboard.migrate-legacy.store') }}">
                        @csrf
                        <div>
                            <x-input-label for="token" :value="__('dashboard.token_placeholder')" />
                            <x-text-input id="token" class="block mt-1 w-full" type="text" name="token"
                                          value="{{ old('token') }}" required autofocus />
                            <x-input-error :messages="$errors->get('token')" class="mt-2" />
                        </div>

                        <div class="flex gap-4 mt-6">
                            <x-primary-button type="submit">
                                {{ __('dashboard.add') }}
                            </x-primary-button>
                            <a href="{{ route('dashboard') }}"
                               class="inline-flex items-center px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
