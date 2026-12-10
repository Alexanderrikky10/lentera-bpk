<x-layouts.error
    code="404"
    title="Halaman tidak ditemukan"
    message="Alamat yang Anda buka tidak tersedia atau sudah dipindahkan. Periksa kembali tautan, lalu kembali ke beranda."
    primary-label="Ke beranda"
    :primary-href="route('landing')"
    secondary-label="Masuk"
    :secondary-href="route('login')"
/>
