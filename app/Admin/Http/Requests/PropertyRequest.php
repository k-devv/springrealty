<?php

namespace App\Admin\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PropertyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() === true;
    }

    public function rules(): array
    {
        return [
            'development_id' => ['required', 'integer', Rule::exists('developments', 'id')],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:20000'],
            'price' => ['required', 'numeric', 'min:0', 'max:999999999999'],
            'address' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:255'],
            'unit_type' => ['nullable', 'string', Rule::in(array_keys(config('properties.unit_types')))],
            'status' => ['required', 'string', Rule::in(array_keys(config('properties.statuses')))],
            'bedrooms' => ['nullable', 'integer', 'min:0', 'max:100'],
            'bathrooms' => ['nullable', 'numeric', 'min:0', 'max:99'],
            'square_feet' => ['nullable', 'integer', 'min:0', 'max:1000000'],
            'size_sqm' => ['nullable', 'numeric', 'min:0', 'max:1000000'],
            'completion_date' => ['nullable', 'string', 'max:255'],
            'payment_plan' => ['nullable', 'string', 'max:5000'],
            'brochure_url' => ['nullable', 'url', 'max:2048'],
            'video_url' => ['nullable', 'string', 'max:2048'],
            'key_features' => ['nullable', 'string', 'max:5000'],
            'year_built' => ['nullable', 'integer', 'min:1900', 'max:'.(date('Y') + 1)],
            'featured' => ['nullable', 'boolean'],
            'is_featured_development' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', 'max:20'],
            'images.*' => ['image', 'mimes:jpeg,jpg,png,webp,avif,gif', 'max:5120'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
            'image_order' => ['nullable', 'array'],
            'image_order.*' => ['integer', 'min:1', 'max:999'],
        ];
    }

    public function attributes(): array
    {
        return [
            'development_id' => 'development',
            'images.*' => 'image',
        ];
    }

    public function messages(): array
    {
        return [
            'images.max' => 'You can upload up to 20 images at a time.',
            'images.*.max' => 'Each image must be 5 MB or smaller.',
            'images.*.mimes' => 'Images must be JPG, PNG, WebP, AVIF or GIF.',
        ];
    }
}
