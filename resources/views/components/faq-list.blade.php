@props(['items'])
<div {{ $attributes }}>
    @foreach ($items as $item)
        <details class="group border-t border-asd-line-strong py-1.5 [&_summary::-webkit-details-marker]:hidden">
            <summary class="flex min-h-11 list-none items-center justify-between gap-4 py-3.5 text-[19px] leading-[1.4] font-semibold">
                {{ $item['q'] }}
                <span class="shrink-0 text-2xl leading-none text-asd-red transition-transform group-open:rotate-45" aria-hidden="true">+</span>
            </summary>
            <p class="pb-[18px] text-[17px] leading-[1.6] text-asd-muted">{{ $item['a'] }}</p>
        </details>
    @endforeach
</div>
