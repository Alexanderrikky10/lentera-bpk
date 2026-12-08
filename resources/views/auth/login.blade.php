<x-layouts.guest title="Masuk">
    <div class="w-full max-w-[400px]">
        <div class="mb-6 flex items-center justify-center gap-2.5">
            <span class="grid h-10 w-10 shrink-0 grid-cols-2 gap-[3px] rounded-xl bg-brand p-2">
                <span class="rounded-[2px] bg-white"></span>
                <span class="rounded-[2px] bg-white/70"></span>
                <span class="rounded-[2px] bg-white/70"></span>
                <span class="rounded-[2px] bg-white"></span>
            </span>
            <span class="text-base font-bold tracking-tight text-ink">LENTERA</span>
        </div>

        <div class="rounded-2xl border border-line bg-white p-6 sm:p-7">
            <h1 class="text-lg font-bold tracking-tight text-ink">Masuk</h1>
            <p class="mt-1 text-[12.5px] leading-relaxed text-muted-soft">
                Khusus Superuser dan Admin BPK RI Perwakilan Provinsi Kalimantan Barat.
            </p>

            <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="label">Email</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="nama@bpk.go.id"
                        class="field"
                    >
                    @error('email')
                        <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="label">Kata sandi</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="field"
                    >
                    @error('password')
                        <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-[12.5px] text-muted">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-black/20 text-brand focus:ring-brand/30">
                    Ingat saya
                </label>

                <button type="submit" class="btn-primary w-full">
                    Masuk
                </button>
            </form>
        </div>

        <p class="mt-5 text-center text-[11.5px] text-muted-soft">Lensa Tren dan Analisis Pemberitaan</p>
    </div>
</x-layouts.guest>
