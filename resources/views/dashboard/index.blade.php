<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('dashboard.title') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 flex flex-wrap gap-4">
                <a href="{{ route('dashboard.migrate-legacy') }}"
                   class="inline-flex items-center px-4 py-2 bg-amber-600 text-white rounded-md hover:bg-amber-700">
                    {{ __('dashboard.migrate_legacy') }}
                </a>
                <a href="{{ route('dashboard.create-account') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                    {{ __('dashboard.create_account') }}
                </a>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('dashboard.your_accounts') }}</h3>

                    @if ($accounts->isEmpty())
                        <p class="text-gray-600">{{ __('dashboard.no_accounts') }}</p>
                    @else
                        <div class="space-y-4">
                            @foreach ($accounts as $account)
                                <div class="flex flex-wrap items-start justify-between gap-4 p-4 border rounded-lg">
                                    <div class="flex-1 min-w-0">
                                        <div class="flex flex-wrap items-center gap-2 mb-2">
                                            <span href=""
                                               class="font-medium text-indigo-600 hover:text-indigo-800">
                                                {{ $account->account_name }}
                                            </span>
                                            <span class="text-sm text-gray-500">
                                                ({{ ucfirst($account->pivot->role) }})
                                            </span>
                                            @if ($account->public)
                                                <span class="text-xs bg-green-100 text-green-800 px-2 py-0.5 rounded">
                                                    {{ __('dashboard.public') }}
                                                </span>
                                            @else
                                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-0.5 rounded">
                                                    {{ __('dashboard.private') }}
                                                </span>
                                            @endif
                                            @if ($account->pivot->role === 'admin')
                                                <button type="button" class="p-1 text-red-600 hover:bg-red-100 rounded"
                                                        data-bs-toggle="modal" data-bs-target="#deleteAccountModal"
                                                        data-account-id="{{ $account->id_account }}"
                                                        data-account-name="{{ $account->account_name }}"
                                                        title="{{ __('dashboard.delete_account') }}">
                                                    <i class="las la-trash text-sm"></i>
                                                </button>
                                            @endif
                                        </div>

                                        {{-- Locales con registros (bolitas con bandera) --}}
                                        <div class="flex flex-wrap items-center gap-2 mt-2">
                                            @foreach ($account->localeCounts ?? [] as $locale => $count)
                                                @php
                                                    $info = $localesInfo[$locale] ?? null;
                                                    $icon = $info['icon'] ?? $locale;
                                                    $name = $info['name'] ?? strtoupper($locale);
                                                    $country = $info['country'] ?? '';
                                                    $label = $country ? "{$name} ({$country})" : $name;
                                                @endphp
                                                <span class="inline-flex items-center gap-1 px-2 py-1 text-sm bg-indigo-50 text-indigo-800 rounded-full">
                                                    <a href="{{ route('homepage') }}/edit/{{ $locale }}/{{ $account->translation_hash }}" class="flex items-center gap-1">
                                                        <img src="/images/{{ $icon }}.svg" alt="" class="w-5 h-4 object-contain" style="min-width: 20px;">
                                                        <span class="text-indigo-800 font-bold">{{ $name }}</span>
                                                        @if ($country)
                                                            <span class="text-xs opacity-75">({{ $country }})</span>
                                                        @endif
                                                    </a>
                                                    <span class="text-xs opacity-75">({{ number_format($count) }})</span>
                                                    @if ($account->pivot->role === 'admin')
                                                        <form action="{{ route('dashboard.delete-locale-records') }}" method="POST" class="inline ml-0.5"
                                                              onsubmit="return confirm({{ json_encode(__('dashboard.delete_locale_confirm', ['locale' => $label])) }});">
                                                            @csrf
                                                            @method('DELETE')
                                                            <input type="hidden" name="account_id" value="{{ $account->id_account }}">
                                                            <input type="hidden" name="locale" value="{{ $locale }}">
                                                            <button type="submit" class="p-0.5 text-red-600 hover:bg-red-100 rounded border-0 bg-transparent cursor-pointer"
                                                                    title="{{ __('dashboard.remove') }} {{ $label }}">
                                                                <i class="las la-trash text-sm"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                </span>
                                            @endforeach
                                            @empty($account->localeCounts ?? [])
                                                <span class="text-sm text-gray-400">{{ __('dashboard.no_locales') }}</span>
                                            @endempty
                                        </div>

                                        {{-- Selector para añadir locale (solo admin) --}}
                                        @if ($account->pivot->role === 'admin' && !empty($account->localesWithoutRecords ?? []))
                                            <div class="mt-3 flex items-center gap-2">
                                                <span class="text-sm text-gray-600">{{ __('dashboard.add_locale') }}:</span>
                                                <select onchange="if(this.value) { window.location.href = '{{ url("/edit") }}/' + this.value + '/{{ $account->translation_hash }}'; this.value = ''; }"
                                                        class="text-sm rounded border-gray-300 py-1">
                                                    <option value="">{{ __('dashboard.select_locale') }}</option>
                                                    @foreach ($account->localesWithoutRecords as $locale)
                                                        @php
                                                            $info = $localesInfo[$locale] ?? null;
                                                            $name = $info['name'] ?? strtoupper($locale);
                                                            $country = $info['country'] ?? '';
                                                            $optLabel = $country ? "{$name} ({$country})" : $name;
                                                        @endphp
                                                        <option value="{{ $locale }}">{{ $optLabel }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        @endif
                                    </div>

                                    @if ($account->pivot->role === 'admin')
                                        <div class="flex gap-2 shrink-0">
                                            <form action="{{ route('dashboard.toggle-public') }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="account_id" value="{{ $account->id_account }}">
                                                <input type="hidden" name="public" value="{{ $account->public ? 0 : 1 }}">
                                                <button type="submit"
                                                        class="text-sm px-3 py-1 rounded {{ $account->public ? 'bg-gray-200 text-gray-700 hover:bg-gray-300' : 'bg-green-200 text-green-800 hover:bg-green-300' }}">
                                                    {{ $account->public ? __('dashboard.private') : __('dashboard.public') }}
                                                </button>
                                            </form>
                                            <a href="{{ route('dashboard.members', $account->id_account) }}"
                                               class="text-sm px-3 py-1 bg-indigo-100 text-indigo-800 rounded hover:bg-indigo-200">
                                                {{ __('dashboard.members') }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Modal confirmación borrar cuenta completa --}}
    <div class="modal fade" id="deleteAccountModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('dashboard.delete_account') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-danger fw-bold">{{ __('dashboard.delete_account_confirm') }}</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('Cancel') }}</button>
                    <form id="deleteAccountForm" action="{{ route('dashboard.delete-account') }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <input type="hidden" name="account_id" id="deleteAccountId" value="">
                        <button type="submit" class="btn btn-danger">{{ __('dashboard.remove') }}</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('deleteAccountModal')?.addEventListener('show.bs.modal', function (e) {
            var btn = e.relatedTarget;
            if (btn) {
                document.getElementById('deleteAccountId').value = btn.getAttribute('data-account-id') || '';
            }
        });
    </script>
</x-app-layout>
