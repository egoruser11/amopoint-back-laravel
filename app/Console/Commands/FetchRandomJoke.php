<?php

namespace App\Console\Commands;

use App\Http\Services\JokeService;
use Illuminate\Console\Command;
use RuntimeException;

class FetchRandomJoke extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'jokes:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch a random joke from the external API and store it in the database';

    /**
     * Execute the console command.
     */
    public function handle(JokeService $jokeService): int
    {
        try {
            $joke = $jokeService->fetchAndStoreRandomJoke();
        } catch (RuntimeException $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        $this->info("Joke #{$joke->id} saved.");

        return self::SUCCESS;
    }
}
