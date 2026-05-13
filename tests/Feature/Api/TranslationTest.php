<?php

namespace Tests\Feature\Api;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TranslationTest extends TestCase
{
    use RefreshDatabase;

    protected $user;
    protected $token;
    protected $locale;

    protected function setUp(): void
    {
        parent::setUp();
        
        $this->user = User::factory()->create();
        $this->token = $this->user->createToken('test-token')->plainTextToken;
        $this->locale = Locale::factory()->create(['code' => 'en']);
    }

    public function test_can_create_translation(): void
    {
        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->postJson('/api/translations', [
                'key' => 'auth.login',
                'value' => 'Login',
                'locale_id' => $this->locale->id,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'id',
                'key',
                'value',
                'locale_id',
            ]);

        $this->assertDatabaseHas('translations', [
            'key' => 'auth.login',
            'value' => 'Login',
        ]);
    }

    public function test_can_get_translations(): void
    {
        Translation::factory()->count(5)->create(['locale_id' => $this->locale->id]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/translations');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'key', 'value', 'locale_id'],
                ],
            ]);
    }

    public function test_can_get_single_translation(): void
    {
        $translation = Translation::factory()->create(['locale_id' => $this->locale->id]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson("/api/translations/{$translation->id}");

        $response->assertStatus(200)
            ->assertJson([
                'id' => $translation->id,
                'key' => $translation->key,
            ]);
    }

    public function test_can_update_translation(): void
    {
        $translation = Translation::factory()->create(['locale_id' => $this->locale->id]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->putJson("/api/translations/{$translation->id}", [
                'value' => 'Updated Value',
            ]);

        $response->assertStatus(200)
            ->assertJson([
                'id' => $translation->id,
                'value' => 'Updated Value',
            ]);

        $this->assertDatabaseHas('translations', [
            'id' => $translation->id,
            'value' => 'Updated Value',
        ]);
    }

    public function test_can_delete_translation(): void
    {
        $translation = Translation::factory()->create(['locale_id' => $this->locale->id]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->deleteJson("/api/translations/{$translation->id}");

        $response->assertStatus(200);

        $this->assertDatabaseMissing('translations', [
            'id' => $translation->id,
        ]);
    }

    public function test_can_filter_translations_by_key(): void
    {
        Translation::factory()->create([
            'key' => 'auth.login',
            'locale_id' => $this->locale->id,
        ]);
        Translation::factory()->create([
            'key' => 'auth.logout',
            'locale_id' => $this->locale->id,
        ]);

        $response = $this->withHeader('Authorization', "Bearer {$this->token}")
            ->getJson('/api/translations?key=login');

        $response->assertStatus(200);
        
        $data = $response->json('data');
        $this->assertCount(1, $data);
        $this->assertStringContainsString('login', $data[0]['key']);
    }

    public function test_can_export_translations(): void
    {
        $locale2 = Locale::factory()->create(['code' => 'fr']);

        Translation::factory()->create([
            'key' => 'auth.login',
            'value' => 'Login',
            'locale_id' => $this->locale->id,
        ]);
        Translation::factory()->create([
            'key' => 'auth.login',
            'value' => 'Connexion',
            'locale_id' => $locale2->id,
        ]);

        $response = $this->getJson('/api/translations/export');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'en',
                'fr',
            ]);
    }

    public function test_export_can_filter_by_locale(): void
    {
        $locale2 = Locale::factory()->create(['code' => 'fr']);

        Translation::factory()->create([
            'key' => 'auth.login',
            'value' => 'Login',
            'locale_id' => $this->locale->id,
        ]);
        Translation::factory()->create([
            'key' => 'auth.login',
            'value' => 'Connexion',
            'locale_id' => $locale2->id,
        ]);

        $response = $this->getJson('/api/translations/export?locale=en');

        $response->assertStatus(200)
            ->assertJsonStructure(['en'])
            ->assertJsonMissing(['fr' => []]);
    }
}
