<?php

namespace Tests\Feature;

use App\Models\Joke;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JokeIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_filtered_jokes(): void
    {
        Joke::create([
            'external_id' => 10,
            'type' => 'general',
            'setup' => 'A Laravel developer walks into a route.',
            'punchline' => 'The controller returns JSON.',
            'raw_payload' => [],
            'fetched_at' => now()->subMinute(),
        ]);

        Joke::create([
            'external_id' => 20,
            'type' => 'programming',
            'setup' => 'A PHP variable enters a function.',
            'punchline' => 'It leaves by reference.',
            'raw_payload' => [],
            'fetched_at' => now(),
        ]);

        $response = $this->getJson('/jokes?type=programming&setup=variable');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.external_id', 20)
            ->assertJsonPath('meta.total', 1);
    }

    public function test_it_validates_query_filters(): void
    {
        $this->getJson('/jokes?per_page=101')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('per_page');
    }
}
