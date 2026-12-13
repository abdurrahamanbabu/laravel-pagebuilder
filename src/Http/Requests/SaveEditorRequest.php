<?php

declare(strict_types=1);

namespace AbdurRahaman\PageBuilder\Http\Requests;

use AbdurRahaman\PageBuilder\Support\JsonContentValidator;
use Illuminate\Foundation\Http\FormRequest;

class SaveEditorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'title'   => ['sometimes', 'string', 'max:255'],
            'content' => ['required', 'array'],
            'content.version'  => ['required', 'string'],
            'content.elements' => ['present', 'array'],
            'content.meta'     => ['sometimes', 'array'],
            'content.settings' => ['sometimes', 'array'],
        ];
    }

    public function messages(): array
    {
        return [
            'content.required'         => 'Page content is required.',
            'content.version.required' => 'Content version is required.',
            'content.elements.present' => 'Elements array is required.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $content = $this->input('content');
            if (! is_array($content)) {
                return;
            }
            try {
                JsonContentValidator::validate($content);
            } catch (\Illuminate\Validation\ValidationException $e) {
                foreach ($e->errors() as $key => $messages) {
                    foreach ($messages as $message) {
                        $validator->errors()->add('content.'.$key, $message);
                    }
                }
            }
        });
    }
}
