<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->is_admin;
    }

    public function rules()
    {
        $project = $this->route('project');

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', Rule::unique('projects', 'slug')->ignore($project)],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=200,min_height=150'],
            'category' => ['nullable', 'string', 'max:120'],
            'technologies' => ['nullable', 'string', 'max:500'],
            'customer_id' => ['nullable', 'integer', 'exists:customers,id'],
            'project_url' => ['nullable', 'url', 'max:255'],
            'completion_date' => ['nullable', 'date'],
            'status' => ['nullable', 'boolean'],
        ];
    }
}
