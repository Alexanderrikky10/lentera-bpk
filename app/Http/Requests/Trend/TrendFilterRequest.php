<?php

namespace App\Http\Requests\Trend;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TrendFilterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'granularity' => ['nullable', Rule::in(['day', 'week', 'month'])],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'category_id' => ['nullable', 'integer', Rule::exists('categories', 'id')],
            'issue_id' => ['nullable', 'integer', Rule::exists('issues', 'id')],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'granularity.in' => 'Granularitas trend tidak valid.',
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
        ];
    }

    public function granularity(): string
    {
        return (string) ($this->validated()['granularity'] ?? 'month');
    }

    public function fromDate(): string
    {
        return (string) ($this->validated()['date_from'] ?? now()->startOfYear()->toDateString());
    }

    public function toDate(): string
    {
        return (string) ($this->validated()['date_to'] ?? now()->toDateString());
    }

    /**
     * Filter kategori & isu saja (periode diatur terpisah).
     *
     * @return array<string, mixed>
     */
    public function dimensionFilters(): array
    {
        $validated = $this->validated();

        return array_filter([
            'category_id' => $validated['category_id'] ?? null,
            'issue_id' => $validated['issue_id'] ?? null,
        ], fn (mixed $value) => filled($value));
    }
}
