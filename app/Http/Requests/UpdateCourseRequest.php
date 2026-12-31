<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_published' => $this->boolean('is_published'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'team' => ['required', 'in:blue,white,red'],
            'level' => ['required', 'in:Beginner,Intermediate,Advanced'],
            'hours' => ['required', 'integer', 'min:1'],
            'image' => ['required', 'in:analyst.jpg,red-desk.jpg,servers.jpg,shield.jpg,team.jpg'],
            'upload' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'is_published' => ['boolean'],
        ];
    }
}
