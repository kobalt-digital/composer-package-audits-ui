<x-audits-ui::layout>
    <form class="mb-4">
        <label for="search" class="sr-only">{{ __('Search') }}</label>
        <input type="text" name="search" id="search" class="block px-4 py-2 rounded-md border border-gray-300 shadow-sm shadow focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Search" />
    </form>

    <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg mb-4">
        <div class="overflow-x-scroll">
            <table class="min-w-full divide-y divide-gray-300">
                <thead class="bg-gray-50">
                    <tr>
                        @foreach ($auditModel->attributes as $attribute)
                            @if (!$attribute->hidden)
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900" title="{{ $attribute->name }}">{{ $attribute->label }}</th>
                            @endif
                        @endforeach
                        
                        <th><!-- Actions --></th>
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
                                    <a href="{{ route('audits-ui.model.show', [$auditModel->slug, $item->id]) }}" class="text-indigo-600 hover:text-indigo-900">View</a>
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
