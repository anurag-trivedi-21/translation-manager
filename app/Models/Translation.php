<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Translation extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'locale_id',
    ];

    protected $with = ['locale', 'tags'];

    /**
     * Get the locale for this translation.
     */
    public function locale(): BelongsTo
    {
        return $this->belongsTo(Locale::class);
    }

    /**
     * Get tags associated with this translation.
     */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    /**
     * Scope for searching translations by key.
     */
    public function scopeByKey($query, string $key)
    {
        return $query->where('key', 'LIKE', "%{$key}%");
    }

    /**
     * Scope for searching translations by value.
     */
    public function scopeByValue($query, string $value)
    {
        return $query->where('value', 'LIKE', "%{$value}%");
    }

    /**
     * Scope for filtering by locale.
     */
    public function scopeByLocale($query, int $localeId)
    {
        return $query->where('locale_id', $localeId);
    }

    /**
     * Scope for filtering by tags.
     */
    public function scopeByTags($query, array $tagIds)
    {
        return $query->whereHas('tags', function ($q) use ($tagIds) {
            $q->whereIn('tags.id', $tagIds);
        });
    }
}
