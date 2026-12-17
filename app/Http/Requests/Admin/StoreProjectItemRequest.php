<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectItemRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>>
     */
    public function rules(): array
    {
        $type = $this->input('type');
        $type = is_string($type) ? $type : null;
        $mediaRules = match ($type) {
            'audio' => ['required', 'file', 'mimes:mp3,m4a,wav', 'max:20480'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'article' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'document' => ['required', 'file', 'mimes:pdf', 'max:20480'],
            default => ['nullable', 'prohibited'],
        };

        return [
            'type' => ['required', Rule::in(['audio', 'article', 'image', 'document', 'link'])],
            'title_sw' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'description_sw' => ['nullable', 'string', 'max:1000'],
            'description_en' => ['nullable', 'string', 'max:1000'],
            'body_sw' => [Rule::requiredIf($type === 'article'), 'nullable', 'string', 'max:50000'],
            'body_en' => [Rule::requiredIf($type === 'article'), 'nullable', 'string', 'max:50000'],
            'media_file' => $mediaRules,
            'external_url' => [Rule::requiredIf($type === 'link'), 'nullable', 'url:https', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:99999'],
            'is_published' => ['required', 'boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => __('admin.validation_required'),
            'max' => __('admin.validation_max'),
            'in' => __('admin.validation_item_type'),
            'mimes' => __('admin.validation_file_type'),
            'image' => __('admin.validation_image'),
            'file' => __('admin.validation_file'),
            'url' => __('admin.validation_url'),
            'prohibited' => __('admin.validation_item_file_not_allowed'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'type' => __('admin.item_type'),
            'title_sw' => __('admin.item_title_sw'),
            'title_en' => __('admin.item_title_en'),
            'description_sw' => __('admin.item_description_sw'),
            'description_en' => __('admin.item_description_en'),
            'body_sw' => __('admin.item_body_sw'),
            'body_en' => __('admin.item_body_en'),
            'media_file' => __('admin.item_media'),
            'external_url' => __('admin.item_link'),
            'sort_order' => __('admin.item_order'),
            'is_published' => __('admin.published'),
        ];
    }
}
