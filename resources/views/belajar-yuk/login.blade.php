<x-layouts.app
    title="Masuk Area Belajar | Belajar Yuk!! | ASD Production"
    description="Masuk ke area belajar Belajar Yuk!! untuk membuka materi kelas yang kamu ikuti."
    :floating-whatsapp="false">

    @php
        $fieldErrors = collect(['email', 'password'])->filter(fn ($f) => $errors->has($f))->mapWithKeys(fn ($f) => [$f => $errors->first($f)])->all();
        $input = 'w-full rounded-2xl bg-white/[0.04] px-4 py-3 text-white ring-1 ring-ink-line outline-none transition placeholder:text-neutral-500 focus:bg-white/[0.07] focus:ring-2 focus:ring-brand-yellow';
    @endphp

    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -top-40 -right-40 size-[28rem] rounded-full bg-brand-red/25 blur-3xl" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-32 size-[24rem] rounded-full bg-brand-yellow/15 blur-3xl" aria-hidden="true"></div>

        <div class="relative mx-auto grid max-w-5xl items-center gap-10 px-4 py-14 sm:px-6 md:py-20 lg:grid-cols-[1fr_1.1fr]">
            <div>
                <x-breadcrumb :items="[
                    ['label' => 'Belajar Yuk!!', 'href' => route('belajar-yuk')],
                    ['label' => 'Masuk'],
                ]" />
                <h1 class="mt-4 text-6xl leading-none sm:text-7xl">Area <span class="text-gradient-flow">Belajar</span></h1>
                <p class="mt-5 max-w-md text-lg text-neutral-300">Masuk dengan akun peserta untuk membuka materi kelas yang kamu ikuti.</p>
                <ul class="mt-6 space-y-2 text-sm text-neutral-300">
                    <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand-yellow" /> Akun diberikan admin setelah pendaftaran kelas dikonfirmasi.</li>
                    <li class="flex gap-2"><x-icon name="check" class="mt-0.5 size-4 shrink-0 text-brand-yellow" /> Materi hanya bisa dibuka peserta kelas yang bersangkutan.</li>
                </ul>
            </div>

            <div class="glass-panel relative rounded-3xl p-6 sm:p-8">
                @if ($demoAccount)
                    <div class="mb-6 rounded-2xl bg-white/[0.04] px-4 py-3 text-sm text-neutral-300 border border-dashed border-white/20" role="note" data-demo-account>
                        <p class="font-semibold text-white">Pratinjau · akun contoh (data tiruan)</p>
                        <p class="mt-1">Email <code class="rounded bg-black/40 px-1.5 py-0.5 text-brand-yellow select-all">{{ $demoAccount['email'] }}</code>
                            · password <code class="rounded bg-black/40 px-1.5 py-0.5 text-brand-yellow select-all">{{ $demoAccount['password'] }}</code></p>
                        <p class="mt-1 text-xs text-neutral-400">Hanya tampil di lingkungan lokal, tidak ada di server produksi.</p>
                    </div>
                @endif
                @if (session('logout_notice'))
                    <div class="mb-6 flex gap-3 rounded-2xl bg-emerald-400/10 px-4 py-3 text-sm text-emerald-100 ring-1 ring-emerald-400/40" role="status">
                        <x-icon name="check" class="mt-0.5 size-4 shrink-0 text-emerald-300" />
                        <p>{{ session('logout_notice') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('participant.login.store') }}" novalidate
                      x-data="loginForm({ old: @js(['email' => old('email')]), errors: @js($fieldErrors) })"
                      @submit="submit($event)" class="space-y-5">
                    @csrf
                    <h2 class="text-4xl leading-none">Masuk</h2>

                    <x-form-alert :fields="[
                        'email' => ['id' => 'login-email', 'label' => 'Email'],
                        'password' => ['id' => 'login-password', 'label' => 'Password'],
                    ]" />

                    <div>
                        <label for="login-email" class="mb-1.5 block text-sm font-semibold text-white">Email</label>
                        <input id="login-email" name="email" type="email" autocomplete="username" inputmode="email" required aria-required="true"
                               placeholder="nama@email.com" value="{{ old('email') }}" maxlength="190"
                               x-model="fields.email" @blur="validate('email')" @input="revalidate('email')"
                               :aria-invalid="errors.email ? 'true' : 'false'" aria-describedby="login-email-error"
                               class="{{ $input }}" :class="errors.email && 'ring-2! ring-brand-red!'">
                        <p id="login-email-error" class="mt-1.5 text-sm text-red-300" x-text="errors.email || ''" aria-live="polite">{{ $fieldErrors['email'] ?? '' }}</p>
                    </div>

                    <div>
                        <div class="mb-1.5 flex items-baseline justify-between gap-3">
                            <label for="login-password" class="text-sm font-semibold text-white">Password</label>
                            <a href="{{ $forgotUrl }}" target="_blank" rel="noopener" class="text-xs font-semibold text-brand-yellow hover:underline">Lupa password?</a>
                        </div>
                        <div class="relative">
                            {{-- Nilai password sengaja tidak pernah diisi ulang dari server --}}
                            <input id="login-password" name="password" :type="showPassword ? 'text' : 'password'" type="password"
                                   autocomplete="current-password" required aria-required="true" maxlength="255"
                                   x-model="fields.password" @blur="validate('password')" @input="revalidate('password')"
                                   :aria-invalid="errors.password ? 'true' : 'false'" aria-describedby="login-password-error"
                                   class="{{ $input }} pr-24" :class="errors.password && 'ring-2! ring-brand-red!'">
                            <button type="button" @click="showPassword = ! showPassword" :aria-pressed="showPassword ? 'true' : 'false'"
                                    class="absolute top-1/2 right-2 min-h-9 -translate-y-1/2 rounded-full px-3 text-xs font-semibold text-neutral-300 hover:text-white">
                                <span x-text="showPassword ? 'Sembunyikan' : 'Tampilkan'">Tampilkan</span>
                                <span class="sr-only">password</span>
                            </button>
                        </div>
                        <p id="login-password-error" class="mt-1.5 text-sm text-red-300" x-text="errors.password || ''" aria-live="polite">{{ $fieldErrors['password'] ?? '' }}</p>
                    </div>

                    <label class="flex min-h-11 cursor-pointer items-center gap-3 text-sm text-neutral-300">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))
                               class="size-5 shrink-0 cursor-pointer accent-brand-red [color-scheme:dark] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-yellow">
                        Ingat saya di perangkat ini
                    </label>

                    <button type="submit" class="btn-primary w-full" :disabled="sending" :class="sending && 'opacity-70'">
                        <span x-text="sending ? 'Memeriksa…' : 'Masuk'">Masuk</span>
                    </button>

                    <p class="text-center text-sm text-neutral-400">
                        Belum punya akun? <a href="{{ route('courses.index') }}" class="font-semibold text-brand-yellow hover:underline">Daftar kelas dulu</a>
                    </p>
                </form>
            </div>
        </div>
    </section>
</x-layouts.app>
