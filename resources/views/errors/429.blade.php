<x-layouts.error
    code="429"
    title="Terlalu banyak permintaan"
    message="Anda mengirim terlalu banyak permintaan dalam waktu singkat. Tunggu sekitar satu menit, lalu coba lagi."
    primary-label="Ke beranda"
    :primary-href="route('landing')"
    secondary-label="Masuk"
    :secondary-href="route('login')"
/>
