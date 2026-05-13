<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTranslationRequest extends FormRequest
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
     */
    public function rules(): array
    {
        return [
            'key' => 'required|string|max:255',
            'value' => 'required|string',
            'locale_id' => 'required|exists:locales,id',
            'tag_ids' => 'nullable|array',
            'tag_ids.*' => 'exists:tags,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'key.required' => 'The translation key is required.',
            'value.required' => 'The translation value is required.',
            'locale_id.required' => 'The locale is required.',
            'locale_id.exists' => 'The selected locale does not exist.',
            'tag_ids.array' => 'Tag IDs must be an array.',
            'tag_ids.*.exists' => 'One or more selected tags do not exist.',
        ];
    }
}
