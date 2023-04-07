@props([
    'modelInfo' => null,
    'audits' => null,
    'item' => null,
    'selectedAudit' => null,
])

@php
    $model = null;
@endphp

@if ($selectedAudit)
    @php
        $ids = $audits->pluck('id')->toArray();
        $currentAudit = array_search($selectedAudit->id, $ids);
        $nextAudit = array_search($selectedAudit->id, $ids) + 1;
        $prevAudit = array_search($selectedAudit->id, $ids) - 1;
        
        if ($currentAudit - 1 < 0) {
            $prevAudit = null;
        }
        
        if ($currentAudit + 1 > count($ids) - 1) {
            $nextAudit = null;
        }
        
        $prevAudit = $prevAudit !== null ? $audits->get($prevAudit) : null;
        $nextAudit = $nextAudit !== null ? $audits->get($nextAudit) : null;
        $currentAudit = $audits->get($currentAudit);
        
        $modelId = request()->route('model_id');
        $model = request()->route('model');
    @endphp
@endif

<div class="mb-4 flex justify-between">
    <div>
        <a href="{{ $model ? route('audits-ui.model.index', ['model' => $model]) : url()->previous() }}"
            @class([
                'relative inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50 focus:z-10 focus:border-[#f24725] focus:outline-none focus:ring-1 focus:ring-[#f24725]',
            ])>

            <!-- Heroicon name: mini/chevron-left -->
            <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                aria-hidden="true">
                <path fill-rule="evenodd"
                    d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z"
                    clip-rule="evenodd" />
            </svg>

            {{ __('Back') }}
        </a>
    </div>

    @if ($selectedAudit)
        <span class="isolate inline-flex rounded-md shadow-sm border">

            <a href="{{ route('audits-ui.model.audit.show', ['model' => $model, 'model_id' => $modelId, 'audit_id' => optional($prevAudit)->id ?? $currentAudit->id]) }}"
                @class([
                    'relative inline-flex items-center rounded-l-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50 focus:z-10 focus:border-[#f24725] focus:outline-none focus:ring-1 focus:ring-[#f24725]',
                    'cursor-not-allowed text-gray-200' => !$prevAudit,
                ])>
                <span class="sr-only">Previous</span>
                <!-- Heroicon name: mini/chevron-left -->
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M12.79 5.23a.75.75 0 01-.02 1.06L8.832 10l3.938 3.71a.75.75 0 11-1.04 1.08l-4.5-4.25a.75.75 0 010-1.08l4.5-4.25a.75.75 0 011.06.02z"
                        clip-rule="evenodd" />
                </svg>
            </a>

            <a href="{{ route('audits-ui.model.audit.show', ['model' => $model, 'model_id' => $modelId, 'audit_id' => optional($nextAudit)->id ?? $currentAudit->id]) }}"
                @class([
                    'relative -ml-px inline-flex items-center rounded-r-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50 focus:z-10 focus:border-[#f24725] focus:outline-none focus:ring-1 focus:ring-[#f24725]',
                    'cursor-not-allowed text-gray-200' => !$nextAudit,
                ])>
                <span class="sr-only">Next</span>
                <!-- Heroicon name: mini/chevron-right -->
                <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                    aria-hidden="true">
                    <path fill-rule="evenodd"
                        d="M7.21 14.77a.75.75 0 01.02-1.06L11.168 10 7.23 6.29a.75.75 0 111.04-1.08l4.5 4.25a.75.75 0 010 1.08l-4.5 4.25a.75.75 0 01-1.06-.02z"
                        clip-rule="evenodd" />
                </svg>
            </a>

        </span>
    @endif
</div>

<div class="grid grid-cols-3 gap-4 mb-4">
    <div class="col-span-1 bg-white md:rounded-md py-4 shadow-sm border px-3">
        <h3 class="px-3 text-xl font-semibold mb-3">{{ __('Audits') }}</h3>

        <ul class="space-y-2">
            <li @class([
                'transition rounded-md',
                'bg-gray-100' => $selectedAudit === null,
            ])>
                <a class="w-full text-sm block px-3 py-2"
                    href="{{ route('audits-ui.model.show', [$modelInfo->slug, $item->id]) }}">
                    {{ __('Current information') }}
                </a>
            </li>
            @foreach ($audits as $audit)
                <li @class([
                    'hover:bg-gray-100 transition rounded-md',
                    'bg-gray-100' => optional($selectedAudit)->id === $audit->id,
                ])>
                    <a class="w-full text-sm flex justify-between align-center px-3 py-2"
                        href="{{ route('audits-ui.model.audit.show', [$modelInfo->slug, $item->id, $audit->id]) }}">
                        <div class="flex items-center">
                            @if ($audit->event === 'created')
                                <span class="mr-2 text-green-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6" />
                                    </svg>
                                </span>
                            @endif

                            @if ($audit->event === 'deleted')
                                <span class="mr-2 text-red-600">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-3 h-3">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </span>
                            @endif
                            {{ $audit->created_at->format('d M Y - H:i') }}
                        </div>
                        <small>
                            {{ $count = count(array_filter(array_merge($audit->old_values, $audit->new_values))) }}
                            {{ trans_choice('change|changes', $count) }}
                        </small>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @if (!$selectedAudit)
        <div class="col-span-2 bg-white md:rounded-md py-4 shadow-sm border">
            <table class="w-full">
                <tbody>
                    @foreach ($modelInfo->attributes as $attribute)
                        <tr class="border-b border-gray-200">
                            <td class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"
                                title="{{ $attribute->name }}">{{ $attribute->label }}</td>
                            <td class="px-3 py-3.5 text-left text-sm text-gray-500">
                                <x-audits-ui::attribute :attribute="$attribute" :value="($attribute->value)($item)" :link="($attribute->link)($item)" />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
</div>
@else
@php
    $new = $selectedAudit->new_values;
    $old = $selectedAudit->old_values;
    
    $changed = array_unique(array_merge(array_keys($old), array_keys($new)));
    
    $attributes = $modelInfo->attributes->filter(fn($attribute) => in_array($attribute->name, $changed));
@endphp

<div class="col-span-2 bg-white md:rounded-md py-4 shadow-sm border">
    <h3 class="px-3 text-xl font-semibold mb-3">{{ __('Info') }}</h3>

    <table class="w-full">
        <tbody>
            <tr class="border-b border-gray-200">
                <td class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ __('IP') }}</td>
                <td class="px-3 py-3.5 text-left text-sm text-gray-500">
                    {{ $audit->ip_address }}
                </td>
            </tr>
            <tr class="border-b border-gray-200">
                <td class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">{{ __('User') }}</td>
                <td class="px-3 py-3.5 text-left text-sm text-gray-500">
                    @if ($audit->user)
                        {{ $audit->user->name ?? __('Name unknown') }}<br>
                        {{ $audit->user->email ?? __('Email unknown') }}<br>

                        <button
                            class="underline hover:no-underline toggle-more-info">{{ __('Show more info') }}</button>

                        <div class="hidden more-info break-all bg-gray-100 rounded p-4 mt-4">
                            <ul>
                                @foreach ($audit->user->getAttributes() as $key => $value)
                                    @if (in_array($key, ['password', 'remember_token']))
                                    @else
                                        <li>{{ $key }}: <strong>{{ $value }}</strong></li>
                                    @endif
                                @endforeach
                            </ul>
                        </div>
                    @else
                        <p>{{ __('User unknown') }}</p>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>

    <h3 class="px-3 text-xl font-semibold mb-3 mt-10">{{ __('Changed attributes') }}</h3>

    <table class="w-full">
        <tbody>
            @foreach ($attributes as $attribute)
                <tr class="border-b border-gray-200">
                    <td class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900"
                        title="{{ $attribute->name }}">{{ $attribute->label }}</td>
                    <td class="px-3 py-3.5 text-left text-sm text-gray-500">
                        <span class="flex items-center space-x-3">
                            @if (isset($old[$attribute->name]) || isset($new[$attribute->name]))
                                @if (isset($old[$attribute->name]))
                                    <x-audits-ui::attribute :attribute="$attribute" :value="($attribute->value)($item, $old)" :link="($attribute->link)($item, $old)" />
                                @else
                                    <x-audits-ui::attribute :attribute="$attribute" value="-" />
                                @endif

                                <span>
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M17.25 8.25L21 12m0 0l-3.75 3.75M21 12H3" />
                                    </svg>
                                </span>

                                @if ($attribute->relation)
                                    <x-audits-ui::attribute :attribute="$attribute" :value="($attribute->value)($item, $new)" :link="($attribute->link)($item, $new)" new />
                                @elseif (isset($old[$attribute->name]) && isset($new[$attribute->name]))
                                    @if (!$attribute->hidden)
                                        <x-audits-ui::changes :old="$old[$attribute->name]" :new="$new[$attribute->name]" />
                                    @else
                                        <small class="italic">{{ __('(hidden)') }}</small>
                                    @endif
                                @elseif (isset($new[$attribute->name]))
                                    <x-audits-ui::attribute :attribute="$attribute" :value="$new[$attribute->name]" new />
                                @else
                                    <x-audits-ui::attribute :attribute="$attribute" value="-" new />
                                @endif
                            @else
                                <x-audits-ui::attribute :attribute="$attribute" :value="($attribute->value)($item)" :link="($attribute->link)($item)" />
                            @endif
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif

<script>
    document.querySelector('.toggle-more-info').addEventListener('click', function() {
        this.nextElementSibling.classList.toggle('hidden');
    });
</script>
