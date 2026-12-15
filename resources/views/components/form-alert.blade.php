@props(['fields' => []])
{{--
    Pesan gagal di atas formulir (dipakai di dalam x-data formulir, butuh variabel Alpine "errors").
      - session('form_failure'): kegagalan bukan karena isian (terlalu banyak kiriman / sesi kedaluwarsa)
      - ringkasan kesalahan isian dari server, tiap butir menaut ke isiannya
    fields = ['nama_isian' => ['id' => 'id-elemen', 'label' => 'Label'], ...] dalam urutan formulir.
--}}
@php
    $failure = session('form_failure');
    $invalid = collect($fields)
        ->map(fn ($meta, $name) => $meta + ['message' => $errors->first($name) ?: $errors->first($name.'.*')])
        ->filter(fn ($meta) => $meta['message']);
@endphp

@if ($failure)
    <div class="flex gap-3 rounded-2xl bg-brand-yellow/10 px-4 py-3 text-sm text-yellow-100 ring-1 ring-brand-yellow/40" role="alert">
        <x-icon name="close" class="mt-0.5 size-4 shrink-0 text-brand-yellow" stroke-width="2.4" />
        <div>
            <p class="font-semibold text-white">Formulir belum terkirim</p>
            <p class="mt-0.5">{{ $failure }}</p>
            <a href="{{ \App\Support\MockData::brand()['whatsapp_url'] }}" target="_blank" rel="noopener"
               class="mt-2 inline-flex items-center gap-1.5 font-semibold text-brand-yellow hover:underline">
                <x-icon name="whatsapp" class="size-4" /> Hubungi lewat WhatsApp
            </a>
        </div>
    </div>
@endif

@if ($invalid->isNotEmpty())
    {{-- Disembunyikan begitu semua isian diperbaiki di browser --}}
    <div x-show="Object.keys(errors).length" class="rounded-2xl bg-brand-red/10 px-4 py-3 text-sm text-red-200 ring-1 ring-brand-red/40" role="alert">
        <p class="font-semibold text-white">Ada {{ $invalid->count() }} isian yang perlu diperbaiki:</p>
        <ul class="mt-1.5 list-disc space-y-0.5 pl-5">
            @foreach ($invalid as $meta)
                <li><a href="#{{ $meta['id'] }}" class="underline-offset-4 hover:text-white hover:underline">{{ $meta['label'] }}</a>: {{ $meta['message'] }}</li>
            @endforeach
        </ul>
    </div>
@endif
