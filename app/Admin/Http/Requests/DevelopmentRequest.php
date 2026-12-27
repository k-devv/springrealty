<?php

namespace App\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DevelopmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:140'],
            'developer' => ['nullable', 'string', 'max:120'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'hero_description' => ['nullable', 'string', 'max:500'],
            'nav_description' => ['nullable', 'string', 'max:120'],
            'position' => ['nullable', 'integer', 'min:1', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
            'card_file' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,avif,gif', 'max:5120'],
            'hero_file' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp,avif,gif', 'max:5120'],
            'gallery_files' => ['nullable', 'array', 'max:20'],
            'gallery_files.*' => ['image', 'mimes:jpeg,jpg,png,webp,avif,gif', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'remove_card' => ['nullable', 'boolean'],
            'remove_hero' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'card_file' => 'card image',
            'hero_file' => 'hero image',
            'gallery_files.*' => 'gallery image',
        ];
    }
}
