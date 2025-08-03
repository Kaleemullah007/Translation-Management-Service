<?php

namespace Tests\Unit;

use App\Models\Translation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TranslationTest extends TestCase
{
    use RefreshDatabase;

    public function test_translation_can_be_created()
    {

        Sanctum::actingAs($this->user, ['*']);
        $translation = Translation::create([
            'locale' => 'en',
            'key' => 'welcome',
            'content' => 'Welcome',
            'tags' => 'web',
        ]);

        $this->assertDatabaseHas('translations', [
            'locale' => 'en',
            'key' => 'welcome',
            'content' => 'Welcome',
        ]);
    }

    public function test_translation_can_be_updated()
    {

        Sanctum::actingAs($this->user, ['*']);
        $translation = Translation::factory()->create();

        $translation->update(['content' => 'Updated content']);

        $this->assertEquals('Updated content', $translation->content);
        $this->assertDatabaseHas('translations', ['content' => 'Updated content']);
    }
}
