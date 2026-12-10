<?php

namespace App\Services;

use App\Models\LensaCategory;
use App\Models\LensaDocument;
use App\Models\LensaFolder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LensaService
{
    /**
     * Disk privat untuk seluruh berkas dokumentasi.
     */
    public const DISK = 'local';

    /**
     * Foto yang diizinkan: MIME => ekstensi.
     *
     * @var array<string, string>
     */
    public const IMAGE_MIMES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Video yang diizinkan: MIME => ekstensi.
     *
     * @var array<string, string>
     */
    public const VIDEO_MIMES = [
        'video/mp4' => 'mp4',
        'application/mp4' => 'mp4',
        'video/webm' => 'webm',
    ];

    public const IMAGE_MAX_BYTES = 10 * 1024 * 1024;

    public const VIDEO_MAX_BYTES = 50 * 1024 * 1024;

    /**
     * Tahun yang bisa dipilih: 2000 sampai tahun berjalan + tahun folder yang sudah ada.
     *
     * @return array<int, int>
     */
    public function availableYears(): array
    {
        $currentYear = (int) now()->year;
        $years = range(2000, max(2000, $currentYear));

        $folderYears = LensaFolder::query()
            ->distinct()
            ->pluck('year')
            ->map(fn (mixed $year) => (int) $year)
            ->all();

        $years = array_values(array_unique(array_merge($years, $folderYears, [$currentYear])));
        rsort($years);

        return $years;
    }

    /**
     * Ringkasan 12 bulan pada satu tahun (jumlah folder & dokumentasi).
     *
     * @return array<int, array{month: int, label: string, folders: int, documents: int}>
     */
    public function monthOverview(int $year): array
    {
        $folders = LensaFolder::query()
            ->where('year', $year)
            ->withCount('documents')
            ->get();

        $overview = [];

        foreach (LensaFolder::MONTHS as $month => $label) {
            $rows = $folders->where('month', $month);

            $overview[] = [
                'month' => $month,
                'label' => $label,
                'folders' => $rows->count(),
                'documents' => (int) $rows->sum('documents_count'),
            ];
        }

        return $overview;
    }

    /**
     * @return Collection<int, LensaFolder>
     */
    public function foldersForPeriod(int $year, int $month): Collection
    {
        return LensaFolder::query()
            ->where('year', $year)
            ->where('month', $month)
            ->with('creator')
            ->withCount('documents')
            ->orderBy('title')
            ->get();
    }

    public function paginateDocuments(LensaFolder $folder): LengthAwarePaginator
    {
        return $folder->documents()
            ->with(['category', 'creator'])
            ->orderByDesc('activity_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();
    }

    /**
     * @return Collection<int, LensaCategory>
     */
    public function categories(): Collection
    {
        return LensaCategory::query()->orderBy('name')->get();
    }

    /**
     * Daftar kategori kegiatan beserta jumlah dokumentasi yang memakainya.
     */
    public function paginateCategories(string $search = ''): LengthAwarePaginator
    {
        return LensaCategory::query()
            ->when($search !== '', fn ($query) => $query->where('name', 'like', '%'.$search.'%'))
            ->withCount('documents')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();
    }

    public function updateCategory(LensaCategory $category, string $name): LensaCategory
    {
        $category->update(['name' => $this->cleanName($name)]);

        return $category;
    }

    /**
     * Hapus kategori kegiatan; ditolak bila masih dipakai dokumentasi.
     */
    public function deleteCategory(LensaCategory $category): void
    {
        $total = $category->documents()->count();

        if ($total > 0) {
            throw ValidationException::withMessages([
                'category' => "Kategori \"{$category->name}\" masih dipakai {$total} dokumentasi sehingga tidak bisa dihapus.",
            ]);
        }

        $category->delete();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createFolder(array $data, int $year, int $month, int $userId): LensaFolder
    {
        $this->guardPeriod($year, $month);

        return LensaFolder::create([
            'year' => $year,
            'month' => $month,
            'title' => $this->cleanName((string) $data['title']),
            'description' => filled($data['description'] ?? null)
                ? trim((string) $data['description'])
                : null,
            'created_by' => $userId,
        ]);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateFolder(LensaFolder $folder, array $data): LensaFolder
    {
        $folder->update([
            'title' => $this->cleanName((string) $data['title']),
            'description' => filled($data['description'] ?? null)
                ? trim((string) $data['description'])
                : null,
        ]);

        return $folder;
    }

    /**
     * Hapus folder; ditolak bila masih berisi dokumentasi.
     */
    public function deleteFolder(LensaFolder $folder): void
    {
        $total = $folder->documents()->count();

        if ($total > 0) {
            throw ValidationException::withMessages([
                'folder' => "Folder \"{$folder->title}\" masih berisi {$total} dokumentasi sehingga tidak bisa dihapus.",
            ]);
        }

        $folder->delete();
    }

    public function addCategory(string $name): LensaCategory
    {
        return LensaCategory::create([
            'name' => $this->cleanName($name),
        ]);
    }

    /**
     * Simpan dokumentasi baru beserta berkasnya.
     *
     * @param  array<string, mixed>  $data
     */
    public function createDocument(
        LensaFolder $folder,
        array $data,
        UploadedFile $file,
        int $userId,
    ): LensaDocument {
        $stored = $this->storeFile($folder, $file);

        try {
            return DB::transaction(fn (): LensaDocument => LensaDocument::create([
                'lensa_folder_id' => $folder->id,
                'lensa_category_id' => (int) $data['lensa_category_id'],
                'name' => trim((string) $data['name']),
                'activity_date' => $data['activity_date'],
                'description' => filled($data['description'] ?? null)
                    ? trim((string) $data['description'])
                    : null,
                'media_type' => $stored['media_type'],
                'file_path' => $stored['path'],
                'file_name' => $stored['file_name'],
                'mime_type' => $stored['mime_type'],
                'file_size' => $stored['file_size'],
                'created_by' => $userId,
            ]));
        } catch (\Throwable $exception) {
            Storage::disk(self::DISK)->delete($stored['path']);

            throw $exception;
        }
    }

    /**
     * Ubah dokumentasi; berkas hanya diganti bila file baru dikirim.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateDocument(LensaDocument $document, array $data, ?UploadedFile $file = null): LensaDocument
    {
        $stored = null;
        $oldPath = $document->file_path;

        if ($file !== null) {
            $folder = $document->folder()->firstOrFail();
            $stored = $this->storeFile($folder, $file);
        }

        try {
            DB::transaction(function () use ($document, $data, $stored): void {
                $attributes = [
                    'lensa_category_id' => (int) $data['lensa_category_id'],
                    'name' => trim((string) $data['name']),
                    'activity_date' => $data['activity_date'],
                    'description' => filled($data['description'] ?? null)
                        ? trim((string) $data['description'])
                        : null,
                ];

                if ($stored !== null) {
                    $attributes = array_merge($attributes, [
                        'media_type' => $stored['media_type'],
                        'file_path' => $stored['path'],
                        'file_name' => $stored['file_name'],
                        'mime_type' => $stored['mime_type'],
                        'file_size' => $stored['file_size'],
                    ]);
                }

                $document->update($attributes);
            });
        } catch (\Throwable $exception) {
            if ($stored !== null) {
                Storage::disk(self::DISK)->delete($stored['path']);
            }

            throw $exception;
        }

        if ($stored !== null) {
            Storage::disk(self::DISK)->delete($oldPath);
        }

        return $document;
    }

    public function deleteDocument(LensaDocument $document): void
    {
        $path = $document->file_path;

        DB::transaction(fn () => $document->delete());

        Storage::disk(self::DISK)->delete($path);
    }

    /**
     * Path fisik berkas (null bila hilang).
     */
    public function filePath(LensaDocument $document): ?string
    {
        if (! Storage::disk(self::DISK)->exists($document->file_path)) {
            return null;
        }

        return Storage::disk(self::DISK)->path($document->file_path);
    }

    public function guardPeriod(int $year, int $month): void
    {
        abort_unless($year >= 2000 && $year <= 2100, 404);
        abort_unless($month >= 1 && $month <= 12, 404);
    }

    /**
     * Simpan berkas privat dan kembalikan metadata-nya.
     *
     * @return array{path: string, file_name: string, mime_type: string, media_type: string, file_size: int}
     */
    protected function storeFile(LensaFolder $folder, UploadedFile $file): array
    {
        if (! $file->isValid()) {
            throw ValidationException::withMessages([
                'file' => 'Berkas gagal diunggah. Coba lagi.',
            ]);
        }

        $mime = (string) $file->getMimeType();
        $mime = $mime === 'application/mp4' ? 'video/mp4' : $mime;
        $imageExtension = self::IMAGE_MIMES[$mime] ?? null;
        $videoExtension = self::VIDEO_MIMES[$mime] ?? null;

        if ($imageExtension === null && $videoExtension === null) {
            throw ValidationException::withMessages([
                'file' => 'Berkas harus berupa foto JPG/PNG/WebP atau video MP4/WebM.',
            ]);
        }

        $mediaType = $imageExtension !== null ? 'image' : 'video';
        $extension = $imageExtension ?? (string) $videoExtension;
        $size = (int) $file->getSize();
        $limit = $mediaType === 'image' ? self::IMAGE_MAX_BYTES : self::VIDEO_MAX_BYTES;

        if ($size > $limit) {
            $limitMb = (int) ($limit / 1024 / 1024);

            throw ValidationException::withMessages([
                'file' => "Ukuran berkas maksimal {$limitMb} MB untuk {$mediaType}.",
            ]);
        }

        $directory = 'lensa/'.$folder->year.'/'.$folder->month.'/'.$folder->id;
        $storedName = Str::uuid()->toString().'.'.$extension;
        $path = $file->storeAs($directory, $storedName, self::DISK);

        if ($path === false) {
            throw ValidationException::withMessages([
                'file' => 'Berkas gagal disimpan. Coba lagi.',
            ]);
        }

        $originalName = trim((string) $file->getClientOriginalName());

        if ($originalName === '') {
            $originalName = 'dokumentasi.'.$extension;
        }

        return [
            'path' => $path,
            'file_name' => Str::limit($originalName, 250, ''),
            'mime_type' => $mime,
            'media_type' => $mediaType,
            'file_size' => $size,
        ];
    }

    protected function cleanName(string $name): string
    {
        $cleaned = preg_replace('/\s+/u', ' ', trim($name));

        return $cleaned ?? trim($name);
    }
}
