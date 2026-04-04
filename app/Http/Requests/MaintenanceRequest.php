<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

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
            'maintenance_date' => ['required', 'date'],
            'maintenance_category_id' => ['required', 'integer'],
            'comment' => ['max:250'],
        ];

        return $rules;
    }

    public function messages()
    {
        return [
            'maintenance_date.required' => '実施日時は必須です',
            'maintenance_date.date' => '不正な入力です',
            'title.required' => 'タイトルは必須です',
            'title.max' => '30文字以内で入力してください',
            'maintenance_category_id.required' => 'カテゴリーは必須です',
            'maintenance_category_id.integer' => '入力を確認してください',
            'comment.max' => 'コメントは250文字以内で入力してください',
        ];
    }
}
