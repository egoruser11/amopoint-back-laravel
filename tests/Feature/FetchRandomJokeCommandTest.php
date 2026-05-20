<?php

namespace Tests\Feature;

use App\Http\Services\JokeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class FetchRandomJokeCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_joke_service_fetches_and_stores_a_random_joke(): void
    {
        config(['services.jokes.url' => 'https://example.test/random_joke']);

        Http::fake([
            'example.test/random_joke' => Http::response([
                'type' => 'general',
                'setup' => 'Why did the developer write a test?',
                'punchline' => 'To avoid surprises in production.',
                'id' => 42,
            ]),
        ]);

        app(JokeService::class)->fetchAndStoreRandomJoke();

        Http::assertSentCount(1);

        $this->assertDatabaseHas('jokes', [
            'external_id' => 42,
            'type' => 'general',
            'setup' => 'Why did the developer write a test?',
            'punchline' => 'To avoid surprises in production.',
        ]);
    }
}
