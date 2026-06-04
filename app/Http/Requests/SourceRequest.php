<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'status' => ['nullable', 'in:active,inactive,paused'],
            'scraping_frequency' => ['nullable', 'string', 'max:255'],
        ];
    }
}
