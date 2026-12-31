@props(['items', 'ruled' => true])
<ul {{ $attributes->class(['flex flex-col gap-3' => ! $ruled]) }}>
    @foreach ($items as $item)
        <li @class(['flex gap-2.5 text-[17px] leading-[1.5]', 'border-t border-asd-line-strong py-[13px]' => $ruled])>
            <x-icon name="check" class="mt-0.5 size-5 shrink-0 text-asd-red" stroke-width="2.5" />
            <span>{{ $item }}</span>
        </li>
    @endforeach
</ul>
