<x-layouts.app title="Pengguna" subtitle="Kelola akun Superuser dan Admin">
    <div class="mb-4 flex flex-wrap items-center justify-between gap-2">
        <form method="GET" action="{{ route('users.index') }}" class="flex items-center gap-2">
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama, username, atau email…" class="field mt-0 w-64">
            <button type="submit" class="btn-secondary">Cari</button>
        </form>

        <a href="{{ route('users.create') }}" class="btn-primary">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
            </svg>
            Tambah Pengguna
        </a>
    </div>

    @if ($errors->has('user'))
        <div class="mb-4 rounded-xl border border-accent/20 bg-accent/[0.06] px-4 py-3 text-[13px] font-medium text-accent">
            {{ $errors->first('user') }}
        </div>
    @endif

    <x-card>
        @if ($users->isEmpty())
            <x-empty-state
                title="Belum ada akun yang cocok"
                description="Tambahkan akun Superuser atau Admin agar aplikasi bisa dipakai."
            />
        @else
            <p class="mb-2 text-[12px] text-muted-soft">
                Menampilkan {{ $users->firstItem() }}–{{ $users->lastItem() }} dari {{ $users->total() }} akun
            </p>

            <div class="overflow-x-auto">
                <table class="w-full text-[13.5px]">
                    <thead>
                        <tr class="border-b border-line">
                            <th class="table-head px-4 pb-3">Nama &amp; Username</th>
                            <th class="table-head px-4 pb-3">Email</th>
                            <th class="table-head px-4 pb-3">Peran</th>
                            <th class="table-head px-4 pb-3">Status</th>
                            <th class="table-head px-4 pb-3">Berita Diarsipkan</th>
                            <th class="table-head px-4 pb-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line">
                        @foreach ($users as $account)
                            <tr class="hover:bg-black/[0.015]">
                                <td class="table-cell">
                                    <p class="font-semibold text-ink">{{ $account->name }}</p>
                                    <p class="text-[12px] text-muted-soft">{{ $account->username }}</p>
                                </td>
                                <td class="table-cell text-muted">{{ $account->email }}</td>
                                <td class="table-cell">
                                    <x-badge :tone="$account->isSuperuser() ? 'brand' : 'neutral'">
                                        {{ $account->role->label() }}
                                    </x-badge>
                                </td>
                                <td class="table-cell">
                                    <x-badge :tone="$account->is_active ? 'mint' : 'peach'">
                                        {{ $account->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </x-badge>
                                </td>
                                <td class="table-cell">
                                    <x-badge :tone="$account->news_count > 0 ? 'gold' : 'neutral'">
                                        {{ $account->news_count }} berita
                                    </x-badge>
                                </td>
                                <td class="table-cell">
                                    <div class="flex items-center justify-end gap-3">
                                        <a href="{{ route('users.edit', $account) }}" class="text-[13px] font-medium text-brand hover:text-brand/80">
                                            Ubah
                                        </a>

                                        @if ($account->is(auth()->user()))
                                            <span class="text-[12px] text-muted-soft">Akun Anda</span>
                                        @else
                                            <form method="POST" action="{{ route('users.status', $account) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="is_active" value="{{ $account->is_active ? 0 : 1 }}">
                                                <button
                                                    type="submit"
                                                    class="text-[13px] font-medium {{ $account->is_active ? 'text-accent hover:text-accent/80' : 'text-brand hover:text-brand/80' }}"
                                                >
                                                    {{ $account->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <x-confirm-delete
                                                :action="route('users.destroy', $account)"
                                                title="Hapus akun ini?"
                                                message="Akun hanya bisa dihapus bila belum mengarsipkan berita dan tidak terkait hasil clustering."
                                            />
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $users->links() }}
            </div>
        @endif
    </x-card>
</x-layouts.app>

