<?php

namespace App\Http\Requests\UserRequests;

use Illuminate\Foundation\Http\FormRequest;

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
    public function rules()
    {
        $resource = $this->query('resource');

        switch ($resource) {
            case 'personal-info':
                return [
                    'name' => ['required', 'string', 'max:50'],
                    'group' => ['required', 'string', 'max:100'],
                ];

            case 'email':
                return [
                    'email' => ['required', 'email', 'unique:users,email'],
                    'password' => ['required'],
                ];

            case 'password':
                return [
                    'pres_pass' => ['required'],
                    'password' => ['required', 'min:8', 'confirmed'],
                ];
        }

        return [];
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
            'pres_pass.required' => 'パスワードは必須です。',
            'password.min' => '8文字以上で入力してください。',
            'password.confirmed' => 'パスワードが一致しません。',
        ];
    }
}
