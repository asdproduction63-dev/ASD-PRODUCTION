{{-- Tombol keluar akun peserta: POST + CSRF. Pesan gagal (sesi kedaluwarsa / terlalu sering) tampil di bawahnya. --}}
<div {{ $attributes->merge(['class' => 'flex flex-col items-start gap-2']) }}>
    <form method="POST" action="{{ route('participant.logout') }}" x-data="{ busy: false }" @submit="busy = true">
        @csrf
        <button type="submit" class="btn-outline min-h-11 px-4 py-2 text-base" :disabled="busy" :aria-busy="busy ? 'true' : 'false'">
            <x-icon name="logout" class="size-4" />
            <span x-text="busy ? 'Keluar…' : 'Keluar'">Keluar</span>
        </button>
    </form>
    @if (session('form_failure'))
        <p class="max-w-xs text-base text-asd-red-dark" role="alert">{{ session('form_failure') }}</p>
    @endif
</div>
