<?php

namespace Tests\Feature;

use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TranslationApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_translation()
    {

        Sanctum::actingAs($this->user, ['*']);
        $response = $this->postJson('/api/translations', [
            'locale' => 'en',
            'key' => 'greeting',
            'content' => 'Hello',
            'tags' => 'mobile',
        ]);

        $response->assertCreated();
        $this->assertDatabaseHas('translations', [
            'locale' => 'en',
            'key' => 'greeting',
            'content' => 'Hello',
        ]);
    }

    public function test_can_update_translation()
    {

        Sanctum::actingAs($this->user, ['*']);
        $translation = Translation::factory()->create();

        $response = $this->postJson('/api/translations/'.$translation->id, [
            'content' => 'Updated content',
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('translations', [
            'id' => $translation->id,
            'content' => 'Updated content',
        ]);
    }

    public function test_can_search_translation_by_tag()
    {

        Sanctum::actingAs($this->user, ['*']);
        Translation::factory()->create(['tags' => 'web']);

        $response = $this->getJson('/api/translations?tags=web');

        $response->assertOk();
        $response->assertJsonFragment(['tags' => 'web']);
    }

    public function test_can_export_translations()
    {

        Sanctum::actingAs($this->user, ['*']);
        Translation::factory()->create(['locale' => 'en', 'key' => 'welcome', 'content' => 'Welcome']);
        Translation::factory()->create(['locale' => 'fr', 'key' => 'welcome', 'content' => 'Bienvenue']);

        $response = $this->getJson('/api/translations/export');

        $response->assertOk();
        $response->assertJsonStructure([
            'en' => ['welcome'],
            'fr' => ['welcome'],
        ]);
    }
}
