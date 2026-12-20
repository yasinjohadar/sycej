<?php

namespace App\Http\Requests\Admin;

use App\Models\MembershipApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MembershipApplicationReviewRequest extends FormRequest
{
    /**
     * Route middleware already checks the edit permission.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => ['required', 'string', Rule::in(MembershipApplication::STATUSES)],
            'category' => ['nullable', 'string', Rule::in(MembershipApplication::CATEGORIES)],
            'review_note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'status' => 'حالة الطلب',
            'category' => 'فئة العضوية',
            'review_note' => 'ملاحظة المراجعة',
        ];
    }
}
