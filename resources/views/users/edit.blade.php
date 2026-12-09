<x-layouts.app title="Ubah Pengguna" :subtitle="'Mengubah akun: '.$account->name">
    <x-card>
        <x-user-form
            :action="route('users.update', $account)"
            method="PUT"
            :account="$account"
            submit-label="Simpan Perubahan"
        />
    </x-card>
</x-layouts.app>
