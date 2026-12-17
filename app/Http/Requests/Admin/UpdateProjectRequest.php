<?php

namespace App\Http\Requests\Admin;

use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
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
        return [
            'title_sw' => ['required', 'string', 'max:255'],
            'title_en' => ['required', 'string', 'max:255'],
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('projects', 'slug')->ignore($this->route('project') instanceof Project ? $this->route('project')->getKey() : null)],
            'description_sw' => ['required', 'string', 'max:5000'],
            'description_en' => ['required', 'string', 'max:5000'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'remove_cover_image' => ['nullable', 'boolean'],
            'attachments' => ['nullable', 'array'],
            'attachments.*' => ['file', 'mimes:jpg,jpeg,png,webp,pdf,mp3,m4a,wav,mp4,webm', 'max:20480'],
            'remove_attachments' => ['nullable', 'array'],
            'remove_attachments.*' => ['integer', 'min:0'],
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
            'string' => __('admin.validation_string'),
            'max' => __('admin.validation_max'),
            'alpha_dash' => __('admin.validation_slug_format'),
            'unique' => __('admin.validation_slug_unique'),
            'boolean' => __('admin.validation_boolean'),
            'image' => __('admin.validation_image'),
            'mimes' => __('admin.validation_file_type'),
            'file' => __('admin.validation_file'),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title_sw' => __('admin.project_title_sw'),
            'title_en' => __('admin.project_title_en'),
            'slug' => __('admin.project_slug'),
            'description_sw' => __('admin.project_description_sw'),
            'description_en' => __('admin.project_description_en'),
            'cover_image' => __('admin.project_cover_image'),
            'attachments' => __('admin.project_attachments'),
            'attachments.*' => __('admin.project_attachments'),
            'remove_cover_image' => __('admin.project_cover_image'),
            'remove_attachments.*' => __('admin.project_attachments'),
            'is_published' => __('admin.published'),
        ];
    }
}
