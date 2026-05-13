<?php

namespace App\Repositories\Contracts;

interface TranslationRepositoryInterface extends RepositoryInterface
{
    public function searchByKey(string $key);
    
    public function searchByValue(string $value);
    
    public function filterByLocale(int $localeId);
    
    public function filterByTags(array $tagIds);
    
    public function getTranslationsWithFilters(array $filters);
    
    public function exportForFrontend(?string $locale = null, ?array $tags = null);
    
    public function attachTags(int $translationId, array $tagIds);
    
    public function syncTags(int $translationId, array $tagIds);
}
