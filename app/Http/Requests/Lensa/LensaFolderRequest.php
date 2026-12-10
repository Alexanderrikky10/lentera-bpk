<?php

namespace App\Http\Requests\Lensa;

use App\Models\LensaFolder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LensaFolderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isSuperuser() || $user->isAdmin());
    }

    /**
     * Rapikan spasi judul sebelum validasi unik.
     */
    protected function prepareForValidation(): void
    {
        $title = preg_replace('/\s+/u', ' ', trim((string) $this->input('title')));

        $this->merge(['title' => $title ?? trim((string) $this->input('title'))]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var LensaFolder|null $folder */
        $folder = $this->route('folder');
        $year = (int) ($folder?->year ?? $this->route('year'));
        $month = (int) ($folder?->month ?? $this->route('month'));

        return [
            'title' => [
                'required',
                'string',
                'max:150',
                Rule::unique('lensa_folders', 'title')
                    ->where(fn ($query) => $query->where('year', $year)->where('month', $month))
                    ->ignore($folder?->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul folder wajib diisi.',
            'title.max' => 'Judul folder maksimal 150 karakter.',
            'title.unique' => 'Judul folder sudah dipakai pada bulan ini.',
            'description.max' => 'Deskripsi folder maksimal 2000 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul folder',
            'description' => 'deskripsi folder',
        ];
    }
}
