<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title'           => ['required', 'string', 'max:255'],
            'slug'            => [
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('pagebuilder_pages', 'slug'),
            ],
            'status'          => ['nullable', 'in:draft,published'],
            'seo_title'       => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'seo_keywords'    => ['nullable', 'string', 'max:255'],
            'featured_image'  => ['nullable', 'string', 'max:500'],
            'content'         => ['nullable', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'A page title is required.',
            'slug.unique'    => 'This slug is already in use.',
            'slug.alpha_dash'=> 'The slug may only contain letters, numbers, dashes and underscores.',
        ];
    }
}
