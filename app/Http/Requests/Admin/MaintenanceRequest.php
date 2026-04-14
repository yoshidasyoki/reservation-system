<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MaintenanceRequest extends FormRequest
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
            'title' => ['required', 'string', 'max:30'],
            'maintenance_date' => [
                'required',
                'date',
                Rule::date()->beforeOrEqual(now()->format('Y-m-d H:i'))
            ],
            'maintenance_category_id' => ['required', 'integer'],
            'comment' => ['max:250'],
        ];

        // // 管理者ユーザが自ら設定したカテゴリに関しては追加でバリデーションをチェック
        // // (is_auto_check=trueの項目をユーザが手動で選択すると交換期間のお知らせが正常に動作しなくなる恐れがある)
        // if (!in_array($this->query('resource'), ['nozzle-change', 'month-maintenance'])) {
        //     array_push(
        //         $rules['maintenance_category_id'],
        //         Rule::exists('maintenance_categories', 'id')->where('is_auto_check', false)
        //     );
        // }

        return $rules;
    }

    public function messages()
    {
        return [
            'maintenance_date.required' => '実施日時は必須です',
            'maintenance_date.date' => '不正な入力です',
            'maintenance_date.before_or_equal' => '未来の日付は設定できません',
            'title.required' => 'タイトルは必須です',
            'title.max' => '30文字以内で入力してください',
            'maintenance_category_id.required' => 'カテゴリーは必須です',
            'maintenance_category_id.integer' => '入力を確認してください',
            'maintenance_category_id.exists' => 'このカテゴリは受け付けられません',
            'comment.max' => 'コメントは250文字以内で入力してください',
        ];
    }
}
