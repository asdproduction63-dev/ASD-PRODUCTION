@props(['items' => []])
{{-- $items: [['label' => ..., 'href' => ...?], ...]; item terakhir = halaman saat ini --}}
<nav aria-label="Breadcrumb" {{ $attributes->merge(['class' => 'text-sm text-neutral-400']) }}>
    <ol class="flex flex-wrap items-center gap-2">
        <li><a href="{{ route('home') }}" class="hover:text-brand-yellow">Beranda</a></li>
        @foreach ($items as $item)
            <li aria-hidden="true" class="text-neutral-600">/</li>
            <li>
                @if (! $loop->last && ! empty($item['href']))
                    <a href="{{ $item['href'] }}" class="hover:text-brand-yellow">{{ $item['label'] }}</a>
                @else
                    <span aria-current="page" class="text-neutral-200">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
