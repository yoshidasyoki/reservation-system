<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'is_auto_approval' => 'required',
        ];

        if ($this->isAutoApproval()) {
            $rules['is_input_threshold'] = 'required';
        }

        if ($this->isAutoApproval() && $this->isInputThreshold()) {
            $rules['approval_threshold_days'] = ['required', 'integer', 'gte:1'];
        }

        return $rules;
    }

    public function messages()
    {
        return [
            'is_auto_approval.required' => '承認設定は必須です',
            'is_input_threshold.required' => '承認条件は必須です',
            'approval_threshold_days.required' => '日数を指定してください',
            'approval_threshold_days.integer' => '整数値を入力してください',
            'approval_threshold_days.gte' => '1日以上で設定してください',
        ];
    }

    // 承認設定欄の選択が「自動承認」であればtureを、「承認制」であればfalseを返す
    private function isAutoApproval(): bool
    {
        return ($this->input('is_auto_approval') === '0');
    }

    // 承認条件欄の選択が「日数指定」であればtureを、「すべて承認制」であればfalseを返す
    private function isInputThreshold(): bool
    {
        return ($this->input('is_input_threshold') === '1');
    }
}
