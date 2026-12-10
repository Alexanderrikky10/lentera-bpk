<?php

namespace App\Models;

use Database\Factories\LensaDocumentFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'lensa_folder_id',
    'lensa_category_id',
    'name',
    'activity_date',
    'description',
    'media_type',
    'file_path',
    'file_name',
    'mime_type',
    'file_size',
    'created_by',
])]
class LensaDocument extends Model
{
    /** @use HasFactory<LensaDocumentFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'file_size' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<LensaFolder, $this>
     */
    public function folder(): BelongsTo
    {
        return $this->belongsTo(LensaFolder::class, 'lensa_folder_id');
    }

    /**
     * @return BelongsTo<LensaCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(LensaCategory::class, 'lensa_category_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isImage(): bool
    {
        return $this->media_type === 'image';
    }

    public function isVideo(): bool
    {
        return $this->media_type === 'video';
    }

    public function humanSize(): string
    {
        $size = (int) $this->file_size;

        if ($size >= 1024 * 1024) {
            return number_format($size / (1024 * 1024), 1, ',', '.').' MB';
        }

        return number_format(max(1, (int) round($size / 1024)), 0, ',', '.').' KB';
    }
}
