@props(['action', 'method' => 'POST', 'account' => null, 'submitLabel' => 'Simpan'])

@php
    $isEdit = $account !== null;
    $currentRole = old('role', $account?->role?->value ?? 'admin');
@endphp

<form method="POST" action="{{ $action }}" class="max-w-xl space-y-4">
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    @if ($errors->has('user'))
        <div class="rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[13px] font-medium text-accent">
            {{ $errors->first('user') }}
        </div>
    @endif

    @if ($errors->hasAny(['name', 'username', 'email', 'role', 'password']))
        <div role="alert" class="rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[12.5px] font-medium text-accent">
            Ada isian yang belum sesuai. Periksa kembali pesan pada kolom bertanda
            <span aria-hidden="true">*</span> di bawah ini.
        </div>
    @endif

    <p class="rounded-xl border border-brand/15 bg-brand/[0.04] px-4 py-3 text-[12.5px] text-muted">
        Kolom bertanda <span class="font-semibold text-accent" aria-hidden="true">*</span> wajib diisi.
        Ikuti keterangan di bawah setiap kolom, lalu tekan
        <span class="font-semibold text-ink">{{ $submitLabel }}</span>.
    </p>

    <div>
        <label for="name" class="label">
            Nama lengkap <span class="text-accent" aria-hidden="true">*</span>
        </label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="255"
            required
            autofocus
            value="{{ old('name', $account?->name) }}"
            placeholder="Contoh: Administrator"
            aria-describedby="name-hint"
            class="field"
        >
        <p id="name-hint" class="mt-1 text-[11.5px] text-muted-soft">
            Wajib diisi. Tulis nama lengkap pemilik akun, maksimal 255 karakter.
        </p>
        @error('name')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="username" class="label">
                Nama pengguna <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <input
                id="username"
                name="username"
                type="text"
                maxlength="50"
                required
                autocomplete="off"
                value="{{ old('username', $account?->username) }}"
                placeholder="admin2"
                aria-describedby="username-hint"
                class="field"
            >
            <p id="username-hint" class="mt-1 text-[11.5px] text-muted-soft">
                Wajib diisi. Dipakai untuk masuk; huruf kecil, angka, titik, garis bawah, atau tanda hubung, 3–50 karakter.
            </p>
            @error('username')
                <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="label">
                Email <span class="text-accent" aria-hidden="true">*</span>
            </label>
            <input
                id="email"
                name="email"
                type="email"
                maxlength="255"
                required
                autocomplete="off"
                value="{{ old('email', $account?->email) }}"
                placeholder="nama@lentera.test"
                aria-describedby="email-hint"
                class="field"
            >
            <p id="email-hint" class="mt-1 text-[11.5px] text-muted-soft">
                Wajib diisi. Gunakan alamat email aktif, maksimal 255 karakter.
            </p>
            @error('email')
                <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="role" class="label">
            Peran <span class="text-accent" aria-hidden="true">*</span>
        </label>
        <select id="role" name="role" class="field" required aria-describedby="role-hint">
            @foreach (\App\Enums\Role::cases() as $roleOption)
                <option value="{{ $roleOption->value }}" @selected($currentRole === $roleOption->value)>
                    {{ $roleOption->label() }}
                </option>
            @endforeach
        </select>
        <p id="role-hint" class="mt-1 text-[11.5px] text-muted-soft">
            Wajib dipilih. Superuser dapat mengelola akun dan menghapus permanen berita.
        </p>
        @error('role')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="label">
                Kata sandi @unless ($isEdit)<span class="text-accent" aria-hidden="true">*</span>@endunless
            </label>
            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                @required(! $isEdit)
                autocomplete="new-password"
                aria-describedby="password-hint"
                class="field"
            >
            @if ($isEdit)
                <p id="password-hint" class="mt-1 text-[11.5px] text-muted-soft">
                    Kosongkan bila tidak ingin mengubah kata sandi. Bila diisi, minimal 8 karakter.
                </p>
            @else
                <p id="password-hint" class="mt-1 text-[11.5px] text-muted-soft">
                    Wajib diisi. Minimal 8 karakter.
                </p>
            @endif
            @error('password')
                <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">
                Ulangi kata sandi @unless ($isEdit)<span class="text-accent" aria-hidden="true">*</span>@endunless
            </label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                minlength="8"
                @required(! $isEdit)
                autocomplete="new-password"
                aria-describedby="password-confirmation-hint"
                class="field"
            >
            <p id="password-confirmation-hint" class="mt-1 text-[11.5px] text-muted-soft">
                @if ($isEdit)
                    Ketik ulang kata sandi yang sama bila menggantinya.
                @else
                    Wajib diisi. Ketik ulang kata sandi yang sama dengan kolom sebelumnya.
                @endif
            </p>
        </div>
    </div>

    <div class="flex items-center gap-2">
        <button type="submit" class="btn-primary">
            {{ $submitLabel }}
        </button>
        <a href="{{ route('users.index') }}" class="btn-secondary">
            Batal
        </a>
    </div>
</form>
