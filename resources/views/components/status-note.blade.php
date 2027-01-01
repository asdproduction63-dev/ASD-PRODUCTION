{{-- Pesan berhasil di latar terang, diumumkan pembaca layar. --}}
<p {{ $attributes->class('flex gap-3 rounded-[2px] border border-[#1d6b3c] bg-[#eef7f1] px-4 py-3 text-base text-[#14532d]') }} role="status">
    <x-icon name="check" class="mt-1 size-4 shrink-0" /> <span>{{ $slot }}</span>
</p>
