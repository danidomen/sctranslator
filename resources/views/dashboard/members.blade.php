<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('dashboard.members') }} - {{ $account->account_name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-4 bg-red-100 text-red-800 rounded">
                    {{ $errors->first() }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('dashboard.add_member') }}</h3>
                    <form method="POST" action="{{ route('dashboard.members.add') }}" class="flex flex-wrap gap-4 items-end">
                        @csrf
                        <input type="hidden" name="account_id" value="{{ $account->id_account }}">
                        <div class="flex-1 min-w-[200px]">
                            <x-input-label for="email" :value="__('dashboard.email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                                          value="{{ old('email') }}" required />
                        </div>
                        <div class="min-w-[120px]">
                            <x-input-label for="role" :value="__('dashboard.role')" />
                            <select name="role" id="role"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm">
                                @foreach (\App\Models\TranslationAccountUser::validRoles() as $r)
                                    <option value="{{ $r }}" {{ $r === 'review' ? 'selected' : '' }}>
                                        {{ ucfirst($r) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <x-primary-button type="submit">{{ __('dashboard.add') }}</x-primary-button>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Current members</h3>
                    <div class="space-y-4">
                        @foreach ($members as $member)
                            <div class="flex flex-wrap items-center justify-between p-3 border rounded">
                                <div>
                                    <span class="font-medium">{{ $member->user->name }}</span>
                                    <span class="text-gray-500 text-sm">({{ $member->user->email }})</span>
                                    <span class="ml-2 text-sm text-gray-600">- {{ ucfirst($member->role) }}</span>
                                </div>
                                @if ($member->user_id !== auth()->id())
                                    <div class="flex gap-2 mt-2 sm:mt-0">
                                        <form action="{{ route('dashboard.members.role') }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="account_id" value="{{ $account->id_account }}">
                                            <input type="hidden" name="user_id" value="{{ $member->user_id }}">
                                            <select name="role"
                                                    onchange="this.form.submit()"
                                                    class="text-sm rounded border-gray-300">
                                                @foreach (\App\Models\TranslationAccountUser::validRoles() as $r)
                                                    <option value="{{ $r }}" {{ $member->role === $r ? 'selected' : '' }}>
                                                        {{ ucfirst($r) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </form>
                                        @if ($member->role !== 'admin')
                                        <form action="{{ route('dashboard.members.remove') }}" method="POST"
                                              class="inline"
                                              onsubmit="return confirm('Remove this member?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="account_id" value="{{ $account->id_account }}">
                                            <input type="hidden" name="user_id" value="{{ $member->user_id }}">
                                            <button type="submit" class="text-red-600 text-sm hover:text-red-800">
                                                {{ __('dashboard.remove') }}
                                            </button>
                                        </form>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('dashboard') }}"
                   class="text-indigo-600 hover:text-indigo-800">
                    &larr; Back to dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
