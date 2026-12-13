<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $pageId = $this->route('page')?->id ?? $this->route('page');

        return [
            'title'           => ['sometimes', 'required', 'string', 'max:255'],
            'slug'            => [
                'sometimes',
                'nullable',
                'string',
                'max:255',
                'alpha_dash',
                Rule::unique('pagebuilder_pages', 'slug')->ignore($pageId),
            ],
            'status'          => ['sometimes', 'in:draft,published'],
            'seo_title'       => ['nullable', 'string', 'max:255'],
            'seo_description' => ['nullable', 'string', 'max:500'],
            'seo_keywords'    => ['nullable', 'string', 'max:255'],
            'featured_image'  => ['nullable', 'string', 'max:500'],
            'content'         => ['sometimes', 'array'],
        ];
    }
}
