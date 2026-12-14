<x-layouts.guest title="Masuk">
    <div data-motion-reveal class="w-full max-w-[440px]">
        <a href="{{ route('landing') }}" class="mb-4 inline-flex items-center gap-1.5 text-[12.5px] font-medium text-white/70 transition hover:text-white">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" />
            </svg>
            Kembali ke beranda
        </a>

        <div class="rounded-[1.75rem] border border-white/25 bg-white p-6 text-ink shadow-[0_35px_90px_-25px_rgba(0,0,0,0.7)] sm:p-8">
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand p-2">
                    <svg viewBox="96 40 320 460" class="h-full w-full" aria-hidden="true" focusable="false">
                        <defs>
                            <mask id="lentera-mark-login">
                                <rect x="96" y="40" width="320" height="460" fill="#fff"/>
                                <circle cx="256" cy="92" r="24" fill="#000"/>
                                <rect x="136" y="196" width="240" height="232" rx="24" fill="#000"/>
                            </mask>
                        </defs>
                        <g fill="#ffffff" mask="url(#lentera-mark-login)">
                            <circle cx="256" cy="92" r="44"/>
                            <rect x="184" y="124" width="144" height="40" rx="12"/>
                            <rect x="104" y="164" width="304" height="296" rx="44"/>
                            <rect x="152" y="460" width="208" height="32" rx="12"/>
                        </g>
                        <rect x="144" y="200" width="84" height="84" rx="14" fill="#FDB715"/>
                        <rect x="284" y="200" width="84" height="84" rx="14" fill="#ffffff"/>
                        <rect x="144" y="340" width="84" height="84" rx="14" fill="#ffffff"/>
                        <rect x="284" y="340" width="84" height="84" rx="14" fill="#ffffff"/>
                    </svg>
                </span>
                <div class="min-w-0">
                    <p class="text-[15px] font-bold leading-tight tracking-[0.18em] text-ink">LENTERA</p>
                    <p class="truncate text-[11.5px] text-muted-soft">BPK RI Perwakilan Kalimantan Barat</p>
                </div>
            </div>

            <h1 class="mt-6 text-[21px] font-bold leading-tight tracking-tight text-ink">Masukkan Username</h1>
            <p class="mt-1.5 text-[12.5px] leading-relaxed text-muted">
                Gunakan username dan kata sandi akun yang diberikan oleh Superuser untuk mengelola arsip dan analisis pemberitaan. Mode pemantauan publik tidak memerlukan akun.
            </p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[12.5px] font-medium text-accent">
                        Ada isian yang belum sesuai. Periksa kembali pesan pada kolom bertanda
                        <span aria-hidden="true">*</span> di bawah ini.
                    </div>
                @endif

                <p class="rounded-xl border border-brand/15 bg-brand/[0.04] px-4 py-3 text-[12.5px] text-muted">
                    Kolom bertanda <span class="font-semibold text-accent" aria-hidden="true">*</span> wajib diisi.
                    Isi username dan kata sandi akun Anda, lalu tekan
                    <span class="font-semibold text-ink">Masuk</span>.
                </p>

                <div>
                    <label for="username" class="label">
                        Username <span class="text-accent" aria-hidden="true">*</span>
                    </label>
                    <input
                        id="username"
                        name="username"
                        type="text"
                        value="{{ old('username') }}"
                        required
                        autofocus
                        autocomplete="username"
                        autocapitalize="none"
                        spellcheck="false"
                        maxlength="50"
                        placeholder="superuser"
                        aria-describedby="username-hint{{ $errors->has('username') ? ' username-error' : '' }}"
                        class="field"
                        @error('username') aria-invalid="true" @enderror
                    >
                    <p id="username-hint" class="mt-1 text-[11.5px] text-muted-soft">
                        Wajib diisi. Tulis username akun yang diberikan Superuser (bukan email), maksimal 50 karakter.
                    </p>
                    @error('username')
                        <p id="username-error" class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="label">
                        Kata sandi <span class="text-accent" aria-hidden="true">*</span>
                    </label>
                    <div x-data="{ show: false }" class="relative">
                        <input
                            id="password"
                            name="password"
                            type="password"
                            x-bind:type="show ? 'text' : 'password'"
                            required
                            autocomplete="current-password"
                            placeholder="••••••••"
                            aria-describedby="password-hint{{ $errors->has('password') ? ' password-error' : '' }}"
                            class="field pr-11"
                            @error('password') aria-invalid="true" @enderror
                        >
                        <button
                            type="button"
                            x-on:click="show = !show"
                            x-bind:aria-label="show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute right-2 top-1/2 flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-muted-soft transition hover:bg-black/[0.04] hover:text-ink"
                        >
                            <svg x-show="! show" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <svg x-show="show" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12c1.292 4.338 5.31 7.5 10.066 7.5.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </button>
                    </div>
                    <p id="password-hint" class="mt-1 text-[11.5px] text-muted-soft">
                        Wajib diisi. Tulis kata sandi akun Anda; klik ikon mata untuk melihat isinya.
                    </p>
                    @error('password')
                        <p id="password-error" class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-[12.5px] text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-black/20 text-brand focus:ring-brand/30">
                    Ingat saya
                </label>

                <button type="submit" class="btn-primary w-full py-3">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" />
                    </svg>
                    Masuk
                </button>
            </form>

            <a href="{{ route('pemantau.index') }}" class="mt-5 flex items-center justify-between gap-2 rounded-xl border border-line bg-canvas/60 px-3.5 py-2.5 text-[12.5px] font-medium text-muted transition hover:border-brand/30 hover:text-brand">
                <span class="flex items-center gap-2">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                    </svg>
                    Lihat mode pemantau (tanpa akun)
                </span>
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                </svg>
            </a>

            <x-pwa-install
                label="Instal Aplikasi"
                class="mt-3 w-full rounded-xl border border-brand/25 bg-brand/[0.06] px-3.5 py-2.5 text-[12.5px] font-semibold text-brand transition hover:border-brand/40 hover:bg-brand/10"
            />
        </div>

        <p class="mt-5 text-center text-[11.5px] text-white/55">Lensa Tren dan Analisis Pemberitaan</p>
    </div>
</x-layouts.guest>
