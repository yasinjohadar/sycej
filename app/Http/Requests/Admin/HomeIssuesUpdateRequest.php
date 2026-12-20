<?php

namespace App\Http\Requests\Admin;

use App\Rules\MediaUrl;
use Illuminate\Foundation\Http\FormRequest;

class HomeIssuesUpdateRequest extends FormRequest
{
    /**
     * Route middleware already checks the site-settings edit permission.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $rules = ['issues' => ['required', 'array']];

        foreach (config('frontend.home_issues') as $key) {
            $rules["issues.{$key}"] = ['nullable', 'array'];
            $rules["issues.{$key}.image_url"] = ['nullable', 'string', 'max:1000', new MediaUrl];
            $rules["issues.{$key}.blog_category_id"] = ['nullable', 'integer', 'exists:blog_categories,id'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'issues.*.image_url' => 'صورة البطاقة',
            'issues.*.blog_category_id' => 'تصنيف المقالات المرتبط',
        ];
    }
}
