@props(['action', 'label' => 'Hapus', 'title' => 'Hapus berita ini?', 'message' => 'Berita dipindahkan ke daftar terhapus, tidak dihitung pada statistik, dan dapat dipulihkan.'])

<div x-data="{ open: false }">
    <button
        type="button"
        x-on:click="open = true"
        {{ $attributes->class(['text-[13px] font-medium text-muted hover:text-accent']) }}
    >
        {{ $label }}
    </button>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-40 flex items-center justify-center bg-ink/40 px-4"
    >
        <div class="w-full max-w-sm rounded-2xl border border-line bg-white p-5">
            <h3 class="text-[14.5px] font-semibold text-ink">{{ $title }}</h3>
            <p class="mt-1 text-[12.5px] text-muted">{{ $message }}</p>

            <div class="mt-5 flex justify-end gap-2">
                <button
                    type="button"
                    x-on:click="open = false"
                    class="rounded-xl border border-black/10 px-4 py-2 text-[13px] font-medium text-ink hover:bg-black/[0.03]"
                >
                    Batal
                </button>

                <form method="POST" action="{{ $action }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="rounded-xl bg-accent px-4 py-2 text-[13px] font-semibold text-white hover:bg-accent/90">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
