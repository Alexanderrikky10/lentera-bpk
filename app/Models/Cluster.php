<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['cluster_run_id', 'label'])]
class Cluster extends Model
{
    /**
     * Proses clustering pemilik cluster ini.
     *
     * @return BelongsTo<ClusterRun, $this>
     */
    public function run(): BelongsTo
    {
        return $this->belongsTo(ClusterRun::class, 'cluster_run_id');
    }

    /**
     * Berita anggota cluster ini.
     *
     * @return BelongsToMany<News, $this>
     */
    public function news(): BelongsToMany
    {
        return $this->belongsToMany(News::class, 'cluster_news', 'cluster_id', 'news_id')
            ->withTimestamps();
    }
}
