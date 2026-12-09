<?php

namespace App\Http\Requests\News;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreNewsRequest extends FormRequest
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
        return [
            'title' => ['required', 'string', 'max:255'],
            'media_name' => ['required', 'string', 'max:100'],
            'published_at' => ['required', 'date', 'before_or_equal:today'],
            'url' => ['required', 'string', 'max:2048', 'url:http,https'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'summary' => ['required', 'string', 'max:5000'],
            'issue_name' => ['nullable', 'string', 'max:150'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul berita wajib diisi.',
            'title.max' => 'Judul berita maksimal 255 karakter.',
            'media_name.required' => 'Nama media wajib diisi.',
            'media_name.max' => 'Nama media maksimal 100 karakter.',
            'published_at.required' => 'Tanggal publikasi wajib diisi.',
            'published_at.date' => 'Tanggal publikasi tidak valid.',
            'published_at.before_or_equal' => 'Tanggal publikasi tidak boleh melebihi hari ini.',
            'url.required' => 'URL berita wajib diisi.',
            'url.url' => 'URL berita harus berupa alamat http atau https yang valid.',
            'url.max' => 'URL berita maksimal 2048 karakter.',
            'category_id.required' => 'Kategori berita wajib dipilih.',
            'category_id.exists' => 'Kategori berita tidak valid.',
            'summary.required' => 'Ringkasan berita wajib diisi.',
            'summary.max' => 'Ringkasan berita maksimal 5000 karakter.',
            'issue_name.max' => 'Isu/kasus terkait maksimal 150 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title' => 'judul berita',
            'media_name' => 'nama media',
            'published_at' => 'tanggal publikasi',
            'url' => 'URL berita',
            'category_id' => 'kategori berita',
            'summary' => 'ringkasan berita',
            'issue_name' => 'isu/kasus terkait',
        ];
    }
}
