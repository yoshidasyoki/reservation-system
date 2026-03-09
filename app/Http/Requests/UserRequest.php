<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:50'],
            'group' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'pres_pass' => ['required'],
        ];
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
            'password.required' => 'パスワードは必須です。',
            'password.min' => '8文字以上で入力してください。',
            'password.confirmed' => '確認パスワードと一致しません。',
        ];
    }
}
