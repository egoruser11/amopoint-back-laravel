<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JokeIndexRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'external_id' => ['sometimes', 'integer', 'min:1'],
            'type' => ['sometimes', 'string', 'max:255'],
            'setup' => ['sometimes', 'string', 'max:255'],
            'punchline' => ['sometimes', 'string', 'max:255'],
            'fetched_from' => ['sometimes', 'date'],
            'fetched_to' => ['sometimes', 'date', 'after_or_equal:fetched_from'],
            'created_from' => ['sometimes', 'date'],
            'created_to' => ['sometimes', 'date', 'after_or_equal:created_from'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
            'page' => ['sometimes', 'integer', 'min:1'],
        ];
    }
}
