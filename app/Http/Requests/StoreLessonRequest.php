<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLessonRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content_markdown' => ['required', 'string'],
            'tool_name' => ['nullable', 'string', 'max:100'],
            'tool_command_example' => ['nullable', 'string', 'max:500'],
        ];
    }
}
