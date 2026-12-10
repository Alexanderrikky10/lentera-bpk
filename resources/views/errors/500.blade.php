<x-layouts.error
    code="500"
    title="Terjadi kesalahan pada server"
    message="Permintaan Anda tidak dapat diproses saat ini. Tim teknis dapat menelusuri kejadian ini melalui log aplikasi. Silakan coba lagi beberapa saat lagi."
    primary-label="Muat ulang halaman"
    :primary-href="url()->current()"
    secondary-label="Ke beranda"
    :secondary-href="route('landing')"
/>
