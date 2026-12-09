<x-layouts.app title="Tambah Pengguna" subtitle="Buat akun Superuser atau Admin baru">
    <x-card>
        <x-user-form :action="route('users.store')" submit-label="Simpan Akun" />
    </x-card>
</x-layouts.app>
