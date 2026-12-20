<?php

namespace App\Http\Requests\Admin;

use App\Models\Publication;
use App\Rules\MediaUrl;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Shared by create and update: a publication has no unique fields.
 */
class PublicationRequest extends FormRequest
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
            'type' => ['required', Rule::in(Publication::TYPES)],
            'title_ar' => ['required', 'string', 'max:250'],
            'title_en' => ['nullable', 'string', 'max:250'],
            'cover_url' => ['nullable', 'string', 'max:1000', new MediaUrl],
            'url' => ['required', 'string', 'max:1000', new MediaUrl],
            'published_on' => ['required', 'date'],
            'is_published' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'type' => 'نوع الإصدار',
            'title_ar' => 'العنوان (عربي)',
            'title_en' => 'العنوان (إنجليزي)',
            'cover_url' => 'صورة الغلاف',
            'url' => 'رابط الإصدار',
            'published_on' => 'تاريخ النشر',
        ];
    }
}
