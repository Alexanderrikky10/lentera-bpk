<?php

namespace App\Models;

use Database\Factories\LensaFolderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['year', 'month', 'title', 'description', 'created_by'])]
class LensaFolder extends Model
{
    /** @use HasFactory<LensaFolderFactory> */
    use HasFactory;

    /**
     * Nama bulan Indonesia (1–12).
     *
     * @var array<int, string>
     */
    public const MONTHS = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'month' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return HasMany<LensaDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(LensaDocument::class);
    }

    public function monthLabel(): string
    {
        return self::MONTHS[$this->month] ?? (string) $this->month;
    }

    public function periodLabel(): string
    {
        return $this->monthLabel().' '.$this->year;
    }
}
