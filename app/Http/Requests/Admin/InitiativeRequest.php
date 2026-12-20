<?php

namespace App\Http\Requests\Admin;

use App\Models\Initiative;
use App\Rules\MediaUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Shared by create and update: an initiative has no unique fields.
 */
class InitiativeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'title_ar' => ['required', 'string', 'max:200'],
            'title_en' => ['nullable', 'string', 'max:200'],
            'location_ar' => ['required', 'string', 'max:200'],
            'location_en' => ['nullable', 'string', 'max:200'],
            'status' => ['required', Rule::in(Initiative::STATUSES)],
            'image_url' => ['nullable', 'string', 'max:1000', new MediaUrl],
            'summary_ar' => ['nullable', 'string', 'max:600'],
            'summary_en' => ['nullable', 'string', 'max:600'],
            'description_ar' => ['nullable', 'string', 'max:10000'],
            'description_en' => ['nullable', 'string', 'max:10000'],
            'is_published' => ['boolean'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'title_ar' => 'اسم المبادرة (عربي)',
            'title_en' => 'اسم المبادرة (إنجليزي)',
            'location_ar' => 'موقع التنفيذ (عربي)',
            'location_en' => 'موقع التنفيذ (إنجليزي)',
            'status' => 'حالة المبادرة',
            'image_url' => 'صورة المبادرة',
            'summary_ar' => 'الملخص (عربي)',
            'summary_en' => 'الملخص (إنجليزي)',
            'description_ar' => 'التفاصيل (عربي)',
            'description_en' => 'التفاصيل (إنجليزي)',
            'sort_order' => 'الترتيب',
        ];
    }
}
