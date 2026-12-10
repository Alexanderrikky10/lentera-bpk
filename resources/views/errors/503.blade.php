<x-layouts.error
    code="503"
    title="Layanan sedang tidak tersedia"
    message="Aplikasi sedang dalam pemeliharaan atau menerima beban tinggi. Silakan coba beberapa saat lagi."
    primary-label="Coba lagi"
    :primary-href="url()->current()"
    secondary-label="Ke beranda"
    :secondary-href="route('landing')"
/>
