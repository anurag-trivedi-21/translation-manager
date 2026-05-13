<?php

namespace Database\Seeders;

use App\Models\Locale;
use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LargeDataSeeder extends Seeder
{
    /**
     * Seed the database with 100k+ translations for performance testing.
     */
    public function run(): void
    {
        $startTime = microtime(true);
        
        echo "Starting large data seeding...\n";

        $localeIds = Locale::pluck('id')->toArray();
        $tagIds = Tag::pluck('id')->toArray();

        if (empty($localeIds)) {
            echo "No locales found. Please run DatabaseSeeder first.\n";
            return;
        }

        $batchSize = 1000;
        $totalRecords = 100000;
        $batches = ceil($totalRecords / $batchSize);

        $categories = ['auth', 'validation', 'messages', 'labels', 'buttons', 'errors', 'navigation', 'forms', 'modals', 'notifications'];
        $words = ['login', 'logout', 'submit', 'cancel', 'save', 'delete', 'edit', 'create', 'update', 'view', 'search', 'filter', 'export', 'import', 'close'];

        for ($batch = 0; $batch < $batches; $batch++) {
            $translations = [];
            
            for ($i = 0; $i < $batchSize; $i++) {
                $recordNumber = ($batch * $batchSize) + $i;
                if ($recordNumber >= $totalRecords) {
                    break;
                }

                $category = $categories[array_rand($categories)];
                $word1 = $words[array_rand($words)];
                $word2 = $words[array_rand($words)];
                
                $translations[] = [
                    'key' => "{$category}.{$word1}_{$word2}_{$recordNumber}",
                    'value' => "Translation value for {$word1} {$word2} #{$recordNumber}",
                    'locale_id' => $localeIds[array_rand($localeIds)],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }

            DB::table('translations')->insert($translations);
            
            $batchNum = $batch + 1;
            $progress = round(($batchNum / $batches) * 100, 2);
            echo "Progress: {$progress}% ($batchNum/$batches batches)\n";
        }

        // Attach random tags to translations
        echo "Attaching tags to translations...\n";
        $translationIds = DB::table('translations')->pluck('id')->toArray();
        $tagAttachments = [];
        
        $attachmentCount = min(50000, count($translationIds));
        for ($i = 0; $i < $attachmentCount; $i++) {
            $translationId = $translationIds[array_rand($translationIds)];
            $tagId = $tagIds[array_rand($tagIds)];
            
            $key = "{$translationId}_{$tagId}";
            if (!isset($tagAttachments[$key])) {
                $tagAttachments[$key] = [
                    'translation_id' => $translationId,
                    'tag_id' => $tagId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }

        foreach (array_chunk($tagAttachments, 1000) as $chunk) {
            DB::table('translation_tag')->insert($chunk);
        }

        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);
        
        echo "\nLarge data seeding completed!\n";
        echo "Total translations: " . DB::table('translations')->count() . "\n";
        echo "Total tag attachments: " . DB::table('translation_tag')->count() . "\n";
        echo "Time taken: {$duration} seconds\n";
    }
}
