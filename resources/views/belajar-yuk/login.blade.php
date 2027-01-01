<x-layouts.app
    title="Masuk Area Belajar | Belajar Yuk!! | ASD Production"
    description="Masuk ke area belajar Belajar Yuk!! untuk membuka materi kelas yang Anda ikuti."
    :floating-whatsapp="false">

    @php
        $fieldErrors = collect(['email', 'password'])->filter(fn ($f) => $errors->has($f))->mapWithKeys(fn ($f) => [$f => $errors->first($f)])->all();
    @endphp

    <x-page-opener learn :crumbs="[['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')], ['label' => 'Masuk']]"
        heading="Area belajar"
        lead="Masuk dengan akun peserta untuk membuka materi kelas yang Anda ikuti.">
        <x-slot:below>
            <x-check-list :ruled="false" :items="[
                'Akun diberikan admin setelah pendaftaran kelas dikonfirmasi.',
                'Materi hanya bisa dibuka peserta kelas yang bersangkutan.',
            ]" />
        </x-slot:below>
        <x-slot:media>
            <div class="rounded-[4px] bg-white p-[clamp(22px,3vw,40px)] text-asd-ink">
                @if ($demoAccount)
                    <div class="mb-6 rounded-[2px] border border-dashed border-asd-field px-4 py-3 text-base" role="note" data-demo-account>
                        <p class="font-semibold">Pratinjau · akun contoh (data tiruan)</p>
                        <p class="mt-1">Email <code class="bg-asd-mist px-1.5 py-0.5 break-all select-all">{{ $demoAccount['email'] }}</code>
                            · password <code class="bg-asd-mist px-1.5 py-0.5 select-all">{{ $demoAccount['password'] }}</code></p>
                        <p class="mt-1 text-[15px] text-asd-muted">Hanya tampil di lingkungan lokal, tidak ada di server produksi.</p>
                    </div>
                @endif
                @if (session('logout_notice'))
                    <x-status-note class="mb-6">{{ session('logout_notice') }}</x-status-note>
                @endif

                <form method="POST" action="{{ route('participant.login.store') }}" novalidate
                      x-data="loginForm({ old: @js(['email' => old('email')]), errors: @js($fieldErrors) })"
                      @submit="submit($event)" class="flex flex-col gap-5">
                    @csrf
                    <h2 class="asd-heading-card">Masuk</h2>

                    <x-form-alert :fields="[
                        'email' => ['id' => 'login-email', 'label' => 'Email'],
                        'password' => ['id' => 'login-password', 'label' => 'Password'],
                    ]" />

                    <div>
                        <label for="login-email" class="mb-2 block text-base font-semibold">Email</label>
                        <input id="login-email" name="email" type="email" autocomplete="username" inputmode="email" required aria-required="true"
                               placeholder="nama@email.com" value="{{ old('email') }}" maxlength="190"
                               x-model="fields.email" @blur="validate('email')" @input="revalidate('email')"
                               :aria-invalid="errors.email ? 'true' : 'false'" aria-describedby="login-email-error"
                               class="asd-field">
                        <p id="login-email-error" class="mt-1.5 text-base text-asd-red-dark empty:hidden" x-text="errors.email || ''" aria-live="polite">{{ $fieldErrors['email'] ?? '' }}</p>
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <label for="login-password" class="text-base font-semibold">Password</label>
                            <a href="{{ $forgotUrl }}" target="_blank" rel="noopener" class="inline-flex min-h-11 items-center text-base font-semibold text-asd-red-dark underline underline-offset-4">Lupa password?</a>
                        </div>
                        <div class="relative">
                            {{-- Nilai password sengaja tidak pernah diisi ulang dari server --}}
                            <input id="login-password" name="password" :type="showPassword ? 'text' : 'password'" type="password"
                                   autocomplete="current-password" required aria-required="true" maxlength="255"
                                   x-model="fields.password" @blur="validate('password')" @input="revalidate('password')"
                                   :aria-invalid="errors.password ? 'true' : 'false'" aria-describedby="login-password-error"
                                   class="asd-field pr-36">
                            <button type="button" @click="showPassword = ! showPassword" :aria-pressed="showPassword ? 'true' : 'false'"
                                    class="absolute top-1 right-1 min-h-11 rounded-[2px] px-3 text-base font-semibold text-asd-muted hover:text-asd-ink">
                                <span x-text="showPassword ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                                <span class="sr-only">password</span>
                            </button>
                        </div>
                        <p id="login-password-error" class="mt-1.5 text-base text-asd-red-dark empty:hidden" x-text="errors.password || ''" aria-live="polite">{{ $fieldErrors['password'] ?? '' }}</p>
                    </div>

                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-base">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-5 shrink-0 accent-asd-red">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn-primary w-full" :disabled="sending" :class="sending && 'opacity-70'">
                        <span x-text="sending ? 'Memeriksa…' : 'Masuk'">Masuk</span>
                    </button>

                    <p class="text-base text-asd-muted">
                        Belum punya akun? <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center font-semibold text-asd-red-dark underline underline-offset-4">Daftar kelas dulu</a>
                    </p>
                </form>
            </div>
        </x-slot:media>
    </x-page-opener>
</x-layouts.app>
