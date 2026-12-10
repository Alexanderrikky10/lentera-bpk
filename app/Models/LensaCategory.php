<?php

namespace App\Models;

use Database\Factories\LensaCategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class LensaCategory extends Model
{
    /** @use HasFactory<LensaCategoryFactory> */
    use HasFactory;

    /**
     * Dokumentasi yang memakai kategori ini.
     *
     * @return HasMany<LensaDocument, $this>
     */
    public function documents(): HasMany
    {
        return $this->hasMany(LensaDocument::class, 'lensa_category_id');
    }
}
