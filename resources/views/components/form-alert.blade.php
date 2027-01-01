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
    <div class="flex gap-3 px-4 py-3 rounded-[2px] border border-asd-focus bg-[#fff8e6] text-base text-asd-ink" role="alert">
        <x-icon name="close" class="mt-1 size-4 shrink-0 text-asd-red" stroke-width="2.4" />
        <div>
            <p class="font-semibold">Formulir belum terkirim</p>
            <p class="mt-0.5">{{ $failure }}</p>
            <a href="{{ \App\Support\MockData::brand()['whatsapp_url'] }}" target="_blank" rel="noopener"
               class="mt-2 inline-flex min-h-11 items-center gap-1.5 font-semibold hover:underline text-asd-red-dark">
                <x-icon name="whatsapp" class="size-4" /> Hubungi lewat WhatsApp
            </a>
        </div>
    </div>
@endif

@if ($invalid->isNotEmpty())
    {{-- Disembunyikan begitu semua isian diperbaiki di browser --}}
    <div x-show="Object.keys(errors).length" class="px-4 py-3 rounded-[2px] border border-asd-red bg-[#fdf1f2] text-base text-asd-red-deep" role="alert">
        <p class="font-semibold">Ada {{ $invalid->count() }} isian yang perlu diperbaiki:</p>
        <ul class="mt-1.5 list-disc space-y-0.5 pl-5">
            @foreach ($invalid as $meta)
                <li><a href="#{{ $meta['id'] }}" class="underline-offset-4 hover:underline font-semibold underline">{{ $meta['label'] }}</a>: {{ $meta['message'] }}</li>
            @endforeach
        </ul>
    </div>
@endif
