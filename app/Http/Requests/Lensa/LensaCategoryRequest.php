<?php

namespace App\Http\Requests\Lensa;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LensaCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        return $user !== null && ($user->isSuperuser() || $user->isAdmin());
    }

    protected function prepareForValidation(): void
    {
        $name = preg_replace('/\s+/u', ' ', trim((string) $this->input('category_name')));

        $this->merge(['category_name' => $name ?? trim((string) $this->input('category_name'))]);
    }

    /**
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        $ignoreId = $this->route('category')?->id;

        return [
            'category_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('lensa_categories', 'name')->ignore($ignoreId),
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'category_name.required' => 'Nama kategori wajib diisi.',
            'category_name.max' => 'Nama kategori maksimal 100 karakter.',
            'category_name.unique' => 'Nama kategori sudah ada.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'category_name' => 'nama kategori',
        ];
    }
}
