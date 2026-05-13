<?php

namespace App\Repositories;

use App\Models\Translation;
use App\Repositories\Contracts\TranslationRepositoryInterface;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class TranslationRepository extends BaseRepository implements TranslationRepositoryInterface
{
    public function __construct(Translation $model)
    {
        parent::__construct($model);
    }

    public function searchByKey(string $key)
    {
        return $this->model->byKey($key)->get();
    }

    public function searchByValue(string $value)
    {
        return $this->model->byValue($value)->get();
    }

    public function filterByLocale(int $localeId)
    {
        return $this->model->byLocale($localeId)->get();
    }

    public function filterByTags(array $tagIds)
    {
        return $this->model->byTags($tagIds)->get();
    }

    public function getTranslationsWithFilters(array $filters)
    {
        $query = $this->model->newQuery();

        if (isset($filters['key'])) {
            $query->byKey($filters['key']);
        }

        if (isset($filters['value'])) {
            $query->byValue($filters['value']);
        }

        if (isset($filters['locale_id'])) {
            $query->byLocale($filters['locale_id']);
        }

        if (isset($filters['tag_ids']) && is_array($filters['tag_ids'])) {
            $query->byTags($filters['tag_ids']);
        }

        $perPage = $filters['per_page'] ?? 15;

        return $query->paginate($perPage);
    }

    public function exportForFrontend(?string $locale = null, ?array $tags = null)
    {
        $cacheKey = 'translations_export_' . ($locale ?? 'all') . '_' . md5(json_encode($tags));
        
        return Cache::remember($cacheKey, 300, function () use ($locale, $tags) {
            $query = DB::table('translations')
                ->join('locales', 'translations.locale_id', '=', 'locales.id')
                ->select('translations.key', 'translations.value', 'locales.code as locale');

            if ($locale) {
                $query->where('locales.code', $locale);
            }

            if ($tags && count($tags) > 0) {
                $query->join('tag_translation', 'translations.id', '=', 'tag_translation.translation_id')
                    ->join('tags', 'tag_translation.tag_id', '=', 'tags.id')
                    ->whereIn('tags.name', $tags);
            }

            $translations = $query->get();

            $result = [];
            foreach ($translations as $translation) {
                if (!isset($result[$translation->locale])) {
                    $result[$translation->locale] = [];
                }
                $result[$translation->locale][$translation->key] = $translation->value;
            }

            return $result;
        });
    }

    public function attachTags(int $translationId, array $tagIds)
    {
        $translation = $this->model->findOrFail($translationId);
        $translation->tags()->attach($tagIds);
        
        $this->clearExportCache();
        
        return $translation->load('tags');
    }

    public function syncTags(int $translationId, array $tagIds)
    {
        $translation = $this->model->findOrFail($translationId);
        $translation->tags()->sync($tagIds);
        
        $this->clearExportCache();
        
        return $translation->load('tags');
    }

    public function create(array $data)
    {
        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $translation = parent::create($data);

        if (!empty($tagIds)) {
            $translation->tags()->attach($tagIds);
        }

        $this->clearExportCache();

        return $translation->load('tags');
    }

    public function update($id, array $data)
    {
        $tagIds = $data['tag_ids'] ?? null;
        unset($data['tag_ids']);

        $translation = parent::update($id, $data);

        if ($tagIds !== null) {
            $translation->tags()->sync($tagIds);
        }

        $this->clearExportCache();

        return $translation->load('tags');
    }

    public function delete($id)
    {
        $result = parent::delete($id);
        $this->clearExportCache();
        
        return $result;
    }

    protected function clearExportCache()
    {
        Cache::flush();
    }
}
