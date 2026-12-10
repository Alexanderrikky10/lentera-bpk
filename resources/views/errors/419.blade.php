<x-layouts.error
    code="419"
    title="Sesi Anda berakhir"
    message="Halaman ini terlalu lama dibiarkan sehingga token keamanan kedaluwarsa. Muat ulang halaman, lalu ulangi langkah terakhir Anda."
    primary-label="Ke beranda"
    :primary-href="route('landing')"
    secondary-label="Masuk"
    :secondary-href="route('login')"
/>
