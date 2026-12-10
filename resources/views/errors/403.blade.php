<x-layouts.error
    code="403"
    title="Akses ditolak"
    message="Akun Anda tidak memiliki hak untuk membuka halaman ini. Gunakan akun dengan peran yang sesuai, atau kembali ke beranda."
    primary-label="Ke beranda"
    :primary-href="route('landing')"
    secondary-label="Masuk"
    :secondary-href="route('login')"
/>
