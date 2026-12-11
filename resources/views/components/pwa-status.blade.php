{{--
    Status PWA: banner offline (bawah) dan notifikasi versi baru (atas).
    Keduanya disembunyikan dengan atribut `hidden` sampai pwa.js menampilkannya.
--}}
<div
    data-pwa-offline-banner
    hidden
    role="status"
    aria-live="polite"
    class="pointer-events-none fixed inset-x-0 bottom-0 z-[60] px-3 pb-3 sm:px-4 sm:pb-4"
>
    <p class="pointer-events-auto mx-auto flex w-full max-w-3xl items-start gap-2 rounded-xl border border-gold/50 bg-[#3a2c00] px-3.5 py-2.5 text-[12px] font-medium leading-relaxed text-gold shadow-lg">
        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m0 3.75h.008M10.34 3.94l-7.5 12.99A1.5 1.5 0 004.14 19.5h15.72a1.5 1.5 0 001.3-2.57l-7.5-12.99a1.5 1.5 0 00-2.6 0z" />
        </svg>
        <span>
            Anda sedang offline. Halaman publik yang sudah dibuka tetap bisa dibaca; area admin membutuhkan koneksi internet.
        </span>
    </p>
</div>

<div
    data-pwa-update
    hidden
    role="status"
    aria-live="polite"
    class="fixed inset-x-0 top-0 z-[70] px-3 pt-3 sm:px-4 sm:pt-4"
>
    <div class="mx-auto flex w-full max-w-3xl flex-wrap items-center gap-x-3 gap-y-2 rounded-xl border border-line bg-white px-3.5 py-2.5 text-[12.5px] text-ink shadow-lg">
        <svg class="h-4 w-4 shrink-0 text-brand" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992V4.356m0 4.992l-3.181-3.183a8.25 8.25 0 00-13.803 3.7M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7" />
        </svg>
        <p class="min-w-0 flex-1 font-medium">Versi baru LENTERA tersedia.</p>
        <button type="button" data-pwa-update-reload class="btn-primary px-3 py-1.5 text-[12px]">Muat ulang</button>
        <button
            type="button"
            data-pwa-update-dismiss
            class="rounded-lg px-2 py-1 text-[12px] font-medium text-muted transition hover:bg-black/[0.04] hover:text-ink"
        >
            Nanti
        </button>
    </div>
</div>
