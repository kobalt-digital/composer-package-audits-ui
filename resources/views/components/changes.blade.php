<span class="flex bg-green-200 whitespace-nowrap text-sm text-gray-500">
  @foreach($characters as [$char, $type])
      @php
        $next = $characters[$loop->iteration] ?? null;
        $prev = $characters[$loop->iteration - 2] ?? null;

        if ($next && $next[1] === 2) {
            continue;
        }
      @endphp
    <span
      @class([
        'bg-green-300' => $type === 2,
        'bg-red-200' => $type === 1,
        'w-2' => $char === " ",
      ])
    >{{ $char }}</span>
  @endforeach
</span>
