<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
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
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'is_auto_approval' => ['required', 'boolean'],
        ];

        if (! $this->input('is_auto_approval')) {
            $rules['approval_condition'] = ['required', Rule::in(['all_approval', 'semi_approval'])];
        }

        if ($this->input('approval_condition') === 'semi_approval') {
            $rules['approval_threshold_days'] = ['required', 'integer', 'gte:1'];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'is_auto_approval.required' => '承認設定は必須です',
            'is_auto_approval.boolean' => '不正なアクセスです',
            'approval_condition.required' => '承認条件は必須です',
            'approval_condition.in' => '不正なリクエストです',
            'approval_threshold_days.required' => '指定日数を入力してください',
            'approval_threshold_days.integer' => '整数値を入力してください',
            'approval_threshold_days.gte' => '1日以上で設定してください',
        ];
    }
}
