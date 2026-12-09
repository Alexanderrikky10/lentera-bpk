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

    <div>
        <label for="name" class="label">Nama lengkap</label>
        <input
            id="name"
            name="name"
            type="text"
            maxlength="255"
            required
            autofocus
            value="{{ old('name', $account?->name) }}"
            placeholder="Contoh: Administrator"
            class="field"
        >
        @error('name')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="username" class="label">Nama pengguna</label>
            <input
                id="username"
                name="username"
                type="text"
                maxlength="50"
                required
                autocomplete="off"
                value="{{ old('username', $account?->username) }}"
                placeholder="admin2"
                class="field"
            >
            <p class="mt-1 text-[11.5px] text-muted-soft">Dipakai untuk masuk. Huruf kecil, tanpa spasi.</p>
            @error('username')
                <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="label">Email</label>
            <input
                id="email"
                name="email"
                type="email"
                maxlength="255"
                required
                autocomplete="off"
                value="{{ old('email', $account?->email) }}"
                placeholder="nama@lentera.test"
                class="field"
            >
            @error('email')
                <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="role" class="label">Peran</label>
        <select id="role" name="role" class="field" required>
            @foreach (\App\Enums\Role::cases() as $roleOption)
                <option value="{{ $roleOption->value }}" @selected($currentRole === $roleOption->value)>
                    {{ $roleOption->label() }}
                </option>
            @endforeach
        </select>
        <p class="mt-1 text-[11.5px] text-muted-soft">Superuser dapat mengelola akun dan menghapus permanen berita.</p>
        @error('role')
            <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="password" class="label">Kata sandi</label>
            <input
                id="password"
                name="password"
                type="password"
                minlength="8"
                @required(! $isEdit)
                autocomplete="new-password"
                class="field"
            >
            @if ($isEdit)
                <p class="mt-1 text-[11.5px] text-muted-soft">Kosongkan bila tidak ingin mengubah kata sandi.</p>
            @else
                <p class="mt-1 text-[11.5px] text-muted-soft">Minimal 8 karakter.</p>
            @endif
            @error('password')
                <p class="mt-1 text-[12px] text-accent">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="label">Ulangi kata sandi</label>
            <input
                id="password_confirmation"
                name="password_confirmation"
                type="password"
                minlength="8"
                autocomplete="new-password"
                class="field"
            >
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
