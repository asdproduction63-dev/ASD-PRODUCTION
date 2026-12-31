@props(['items' => [], 'light' => false])
{{-- light = di latar terang atau kuning. $items: [['label' => ..., 'href' => ...?], ...]; item terakhir = halaman saat ini --}}
<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => $light ? 'text-sm text-asd-ink' : 'text-sm text-neutral-400']) }}>
    <ol class="-my-3 flex flex-wrap items-center gap-x-2">
        <li><a href="{{ route('home') }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'hover:text-brand-yellow' => ! $light])>Beranda</a></li>
        @foreach ($items as $item)
            <li aria-hidden="true" @class(['text-neutral-600' => ! $light])>/</li>
            <li>
                @if (! $loop->last && ! empty($item['href']))
                    <a href="{{ $item['href'] }}" @class(['inline-flex min-h-11 items-center underline-offset-4 hover:underline', 'hover:text-brand-yellow' => ! $light])>{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" @class([$light ? 'font-semibold' : 'text-neutral-200'])>{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
