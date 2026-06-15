<?php

namespace App\Http\Requests\UserRequests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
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
        return [
            'name' => ['required', 'string', 'max:50'],
            'group' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'regex:/^.+-3Dprinter@mail$/', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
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
            'email.regex' => '指定された形式で入力してください',
            'password.required' => 'パスワードは必須です。',
            'password.min' => '8文字以上で入力してください。',
            'password.confirmed' => 'パスワードが一致しません。',
        ];
    }
}
