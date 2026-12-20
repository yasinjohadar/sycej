<?php

namespace App\Http\Requests\Frontend;

use App\Models\MembershipApplication;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MembershipApplicationRequest extends FormRequest
{
    /**
     * Name of the hidden field real visitors never fill in.
     */
    public const HONEYPOT = 'website';

    /** Largest CV accepted, in kilobytes. */
    public const CV_MAX_KB = 5120;

    /** @var array<int, string> */
    public const CV_MIMES = ['pdf', 'doc', 'docx'];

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
            'full_name' => ['required', 'string', 'min:3', 'max:150'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['required', 'string', 'max:40', 'regex:/^[+0-9\s\-()]{6,40}$/'],
            'country' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'category' => ['required', 'string', Rule::in(MembershipApplication::APPLICABLE_CATEGORIES)],
            'qualification' => ['required', 'string', 'max:150'],
            'specialization' => ['required', 'string', 'max:150'],
            'years_of_experience' => ['required', 'integer', 'min:0', 'max:60'],
            'employer' => ['nullable', 'string', 'max:190'],
            'motivation' => ['required', 'string', 'min:20', 'max:3000'],
            'cv' => ['nullable', 'file', 'mimes:'.implode(',', self::CV_MIMES), 'max:'.self::CV_MAX_KB],
            'terms' => ['accepted'],
            self::HONEYPOT => ['nullable', 'string', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return collect(array_keys(trans('frontend.membership_apply.fields')))
            ->mapWithKeys(fn (string $field) => [$field => __('frontend.membership_apply.fields.'.$field.'.label')])
            ->all();
    }

    public function isFromBot(): bool
    {
        return filled($this->input(self::HONEYPOT));
    }
}
