<?php

namespace Database\Seeders;

use App\Http\Services\JokeService;
use Illuminate\Database\Seeder;

class JokeSeeder extends Seeder
{
    /**
     * Seed the jokes table from the external API.
     */
    public function run(JokeService $jokeService): void
    {
        for ($i = 0; $i < 2; $i++) {
            $jokeService->fetchAndStoreRandomJoke();
        }
    }
}
