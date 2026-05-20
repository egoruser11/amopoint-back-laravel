<?php

namespace App\Http\Services;

use App\Models\Joke;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class JokeService
{
    /**
     * @param  array<string, mixed>  $filters
     * @return LengthAwarePaginator<int, Joke>
     */
    public function paginate(array $filters): LengthAwarePaginator
    {
        $perPage = (int) ($filters['per_page'] ?? 15);

        return Joke::query()
            ->when(Arr::has($filters, 'external_id'), fn ($query) => $query->where('external_id', $filters['external_id']))
            ->when($filters['type'] ?? null, fn ($query, $type) => $query->where('type', $type))
            ->when($filters['setup'] ?? null, fn ($query, $setup) => $query->where('setup', 'like', "%{$setup}%"))
            ->when($filters['punchline'] ?? null, fn ($query, $punchline) => $query->where('punchline', 'like', "%{$punchline}%"))
            ->when($filters['fetched_from'] ?? null, fn ($query, $date) => $query->where('fetched_at', '>=', $date))
            ->when($filters['fetched_to'] ?? null, fn ($query, $date) => $query->where('fetched_at', '<=', $date))
            ->when($filters['created_from'] ?? null, fn ($query, $date) => $query->where('created_at', '>=', $date))
            ->when($filters['created_to'] ?? null, fn ($query, $date) => $query->where('created_at', '<=', $date))
            ->latest('fetched_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    public function fetchAndStoreRandomJoke(): Joke
    {
        $url = config('services.jokes.url');

        if (! is_string($url) || $url === '') {
            throw new RuntimeException('Joke API URL is not configured.');
        }

        try {
            $response = Http::retry(2, 200)
                ->timeout(10)
                ->acceptJson()
                ->get($url);
        } catch (ConnectionException $exception) {
            throw new RuntimeException("Joke API connection failed: {$exception->getMessage()}", previous: $exception);
        }

        if (! $response->successful()) {
            throw new RuntimeException("Joke API request failed with status {$response->status()}.");
        }

        $payload = $response->json();

        if (! is_array($payload) || empty($payload['setup']) || empty($payload['punchline'])) {
            throw new RuntimeException('Joke API returned an unexpected payload.');
        }

        return Joke::create([
            'external_id' => $payload['id'] ?? null,
            'type' => $payload['type'] ?? null,
            'setup' => $payload['setup'],
            'punchline' => $payload['punchline'],
            'raw_payload' => $payload,
            'fetched_at' => now(),
        ]);
    }
}
