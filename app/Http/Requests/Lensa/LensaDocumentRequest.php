<?php

namespace App\Http\Requests\Lensa;

use App\Services\LensaService;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;

class LensaDocumentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isSuperuser() || $user->isAdmin());
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $isUpdate = $this->route('document') !== null;

        return [
            'name' => ['required', 'string', 'max:200'],
            'lensa_category_id' => ['required', 'integer', Rule::exists('lensa_categories', 'id')],
            'activity_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:5000'],
            'file' => [
                $isUpdate ? 'nullable' : 'required',
                'file',
                'max:51200',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (! $value instanceof UploadedFile) {
                        return;
                    }

                    $mime = (string) $value->getMimeType();
                    $imageExtension = LensaService::IMAGE_MIMES[$mime] ?? null;
                    $videoExtension = LensaService::VIDEO_MIMES[$mime] ?? null;

                    if ($imageExtension === null && $videoExtension === null) {
                        $fail('Berkas harus berupa foto JPG/PNG/WebP atau video MP4/WebM.');

                        return;
                    }

                    $extension = strtolower($value->getClientOriginalExtension());
                    $allowedExtensions = $imageExtension !== null
                        ? ($imageExtension === 'jpg' ? ['jpg', 'jpeg'] : [$imageExtension])
                        : [(string) $videoExtension];

                    if (! in_array($extension, $allowedExtensions, true)) {
                        $fail('Ekstensi berkas tidak sesuai dengan tipe berkasnya.');

                        return;
                    }

                    $limit = $imageExtension !== null
                        ? LensaService::IMAGE_MAX_BYTES
                        : LensaService::VIDEO_MAX_BYTES;
                    $limitMb = (int) ($limit / 1024 / 1024);

                    if ((int) $value->getSize() > $limit) {
                        $label = $imageExtension !== null ? 'Foto' : 'Video';
                        $fail("{$label} maksimal {$limitMb} MB.");
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama kegiatan wajib diisi.',
            'name.max' => 'Nama kegiatan maksimal 200 karakter.',
            'lensa_category_id.required' => 'Kategori kegiatan wajib dipilih.',
            'lensa_category_id.exists' => 'Kategori kegiatan tidak valid.',
            'activity_date.required' => 'Tanggal kegiatan wajib diisi.',
            'activity_date.date' => 'Tanggal kegiatan tidak valid.',
            'activity_date.before_or_equal' => 'Tanggal kegiatan tidak boleh melebihi hari ini.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'file.required' => 'Berkas dokumentasi wajib dipilih.',
            'file.file' => 'Berkas dokumentasi tidak valid.',
            'file.max' => 'Ukuran berkas maksimal 50 MB.',
            'file.uploaded' => 'Berkas gagal diunggah. Periksa batas ukuran upload PHP.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'name' => 'nama kegiatan',
            'lensa_category_id' => 'kategori kegiatan',
            'activity_date' => 'tanggal kegiatan',
            'description' => 'deskripsi',
            'file' => 'berkas dokumentasi',
        ];
    }
}
