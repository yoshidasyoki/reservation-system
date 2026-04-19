<?php

namespace App\Http\Requests\UserRequests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateRequest extends FormRequest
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
        $resource = $this->query('resource');

        $rules = match ($resource) {
            'personal-info' => [
                'name' => ['required', 'string', 'max:50'],
                'group' => ['required', 'string', 'max:100'],
            ],
            'email' => [
                'email' => ['required', 'email', 'unique:users,email'],
                'password' => ['required'],
            ],
            'password' => [
                'current_password' => ['required'],
                'password' => ['required', 'min:8', 'confirmed'],
            ],
            'password-reset' => [
                'email' => ['required', 'email'],
                'temp_pass' => ['required'],
                'password' => ['required', 'min:8', 'confirmed'],
            ],
            // 'admin-role' => [
            //     'role' => ['required', Rule::in(['user', 'master'])]
            // ],
            default => [],
        };

        return $rules;
    }

    public function messages()
    {
        return [
            'name.required' => 'ユーザ名は必須です。',
            'name.max' => 'ユーザ名は50文字以内入力してください。',
            'group.required' => '所属部署は必須です。',
            'group.max' => '部署名は100文字以内で入力してください',

            'email.required' => 'メールアドレスは必須です。',
            'email.email' => '入力形式に誤りがあります。',
            'email.unique' => 'このメールアドレスは既に使用されています。',

            'password.required' => 'パスワードを設定してください。',
            'current_password.required' => 'パスワードは必須です。',
            'password.min' => '8文字以上で入力してください。',
            'password.confirmed' => 'パスワードが一致しません。',

            'temp_pass.required' => '仮パスワードは必須です',

            // 'role.required' => '権限選択は必須です',
            // 'role.in' => '不正な値です',
        ];
    }
}
