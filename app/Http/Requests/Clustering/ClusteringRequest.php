<?php

namespace App\Http\Requests\Clustering;

use App\Services\ClusteringService;
use Illuminate\Foundation\Http\FormRequest;

class ClusteringRequest extends FormRequest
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
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
            'threshold' => ['nullable', 'numeric', 'between:'.ClusteringService::MIN_THRESHOLD.','.ClusteringService::MAX_THRESHOLD],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_to.after_or_equal' => 'Tanggal akhir tidak boleh lebih awal dari tanggal awal.',
            'threshold.numeric' => 'Ambang similarity harus berupa angka.',
            'threshold.between' => 'Ambang similarity harus di antara 0,10 dan 0,80.',
        ];
    }

    public function fromDate(): string
    {
        return (string) ($this->validated()['date_from'] ?? now()->startOfYear()->toDateString());
    }

    public function toDate(): string
    {
        return (string) ($this->validated()['date_to'] ?? now()->toDateString());
    }

    public function threshold(): float
    {
        return (float) ($this->validated()['threshold'] ?? ClusteringService::DEFAULT_THRESHOLD);
    }

    /**
     * @return array{date_from: string, date_to: string}
     */
    public function filters(): array
    {
        return [
            'date_from' => $this->fromDate(),
            'date_to' => $this->toDate(),
        ];
    }
}
