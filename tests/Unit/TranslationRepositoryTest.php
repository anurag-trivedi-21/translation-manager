<?php

namespace Tests\Unit;

use App\Models\Locale;
use App\Models\Translation;
use App\Repositories\TranslationRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected $repository;
    protected $locale;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->repository = new TranslationRepository(new Translation());
        $this->locale = Locale::factory()->create();
    }

    public function test_can_create_translation(): void
    {
        $data = [
            'key' => 'test.key',
            'value' => 'Test Value',
            'locale_id' => $this->locale->id,
        ];

        $translation = $this->repository->create($data);

        $this->assertInstanceOf(Translation::class, $translation);
        $this->assertEquals('test.key', $translation->key);
        $this->assertEquals('Test Value', $translation->value);
    }

    public function test_can_update_translation(): void
    {
        $translation = Translation::factory()->create([
            'locale_id' => $this->locale->id,
        ]);

        $updated = $this->repository->update($translation->id, [
            'value' => 'Updated Value',
        ]);

        $this->assertEquals('Updated Value', $updated->value);
    }

    public function test_can_delete_translation(): void
    {
        $translation = Translation::factory()->create([
            'locale_id' => $this->locale->id,
        ]);

        $result = $this->repository->delete($translation->id);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('translations', ['id' => $translation->id]);
    }

    public function test_can_search_by_key(): void
    {
        Translation::factory()->create([
            'key' => 'auth.login',
            'locale_id' => $this->locale->id,
        ]);
        Translation::factory()->create([
            'key' => 'auth.logout',
            'locale_id' => $this->locale->id,
        ]);

        $results = $this->repository->searchByKey('login');

        $this->assertCount(1, $results);
        $this->assertStringContainsString('login', $results->first()->key);
    }

    public function test_can_filter_by_locale(): void
    {
        $locale2 = Locale::factory()->create();

        Translation::factory()->create(['locale_id' => $this->locale->id]);
        Translation::factory()->create(['locale_id' => $this->locale->id]);
        Translation::factory()->create(['locale_id' => $locale2->id]);

        $results = $this->repository->filterByLocale($this->locale->id);

        $this->assertCount(2, $results);
        foreach ($results as $translation) {
            $this->assertEquals($this->locale->id, $translation->locale_id);
        }
    }

    public function test_export_returns_correct_format(): void
    {
        Translation::factory()->create([
            'key' => 'auth.login',
            'value' => 'Login',
            'locale_id' => $this->locale->id,
        ]);
        Translation::factory()->create([
            'key' => 'auth.logout',
            'value' => 'Logout',
            'locale_id' => $this->locale->id,
        ]);

        $export = $this->repository->exportForFrontend($this->locale->code);

        $this->assertIsArray($export);
        $this->assertArrayHasKey($this->locale->code, $export);
        $this->assertArrayHasKey('auth.login', $export[$this->locale->code]);
        $this->assertEquals('Login', $export[$this->locale->code]['auth.login']);
    }
}
