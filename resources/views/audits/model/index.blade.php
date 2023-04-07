<x-audits-ui::layout>
    <form class="flex justify-between mb-4">
        <h1 class="text-3xl font-semibold text-gray-700">{{ $auditModel->name }}</h1>

        <div class="flex">
            <label for="search" class="sr-only">{{ __('Search') }}</label>
            <input type="text" name="search" id="search" class="block px-4 py-2 rounded-md border border-gray-300 shadow-sm shadow focus:border-[#f24725] focus:ring-[#f24725] sm:text-sm w-64 mr-2" placeholder="{{ __('Search') }}" />
            <button type="submit" class="px-4 py-2 bg-[#f24725] text-white rounded-md font-semibold">{{ __('Search') }}</button>
        </div>
    </form>

    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-10 md:rounded-md mb-4">
        <div class="overflow-x-scroll">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        @foreach ($auditModel->attributes as $attribute)
                            <th scope="col" class="px-4 py-3 text-left text-sm font-semibold text-gray-900" title="{{ $attribute->name }}">{{ $attribute->label }}</th>
                        @endforeach
                        
                        <th scope="col" class="px-4 py-3 text-left text-sm font-semibold text-gray-900" title="Actions">{{ __('Actions') }}</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse ($items as $item)
                        <tr>
                            @foreach ($auditModel->attributes as $attribute)
                                <td class="py-2 px-4">
                                    <x-audits-ui::attribute :attribute="$attribute" :value="($attribute->value)($item)" :link="($attribute->link)($item)" />
                                </td>
                            @endforeach
                            
                            <td class="py-2 px-4">
                                @if ($auditModel->slug && $item->id)
                                    <a href="{{ route('audits-ui.model.show', [$auditModel->slug, $item->id]) }}" class="text-indigo-600 hover:text-indigo-900">{{ __('View') }}</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $auditModel->attributes->count() + 1 }}" class="py-6 px-4 text-center text-gray-500">{{ __('No records found') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div>
        {{ $items->links('audits-ui::vendor.pagination.tailwind') }}
    </div>
</x-audits-ui::layout>
