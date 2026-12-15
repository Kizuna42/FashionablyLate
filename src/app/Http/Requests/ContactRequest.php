<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    protected function prepareForValidation(): void
    {
        if (is_string($this->input('tel'))) {
            $number = mb_convert_kana($this->input('tel'), 'n');
            $this->merge(['tel' => preg_replace('/[\s　－ー‐―−-]/u', '', $number)]);
        }
    }

    public function rules(): array
    {
        return [
            'last_name' => ['required', 'string', 'max:80'],
            'first_name' => ['required', 'string', 'max:80'],
            'gender' => ['required', 'integer', 'in:1,2,3'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'tel' => ['required', 'string', 'regex:/\A0[0-9]{9,10}\z/'],
            'address' => ['required', 'string', 'max:255'],
            'building' => ['nullable', 'string', 'max:255'],
            'category_id' => ['bail', 'required', 'integer', 'exists:categories,id'],
            'detail' => ['required', 'string', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'gender.*' => '性別を選択してください。',
            'tel.regex' => '電話番号は0から始まる10桁か11桁の数字で入力してください。',
            'category_id.*' => 'お問い合わせの種類を選択してください。',
        ];
    }
}
