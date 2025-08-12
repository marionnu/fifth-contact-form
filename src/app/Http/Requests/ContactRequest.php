<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
public function authorize()
{
return true;
}

public function rules(): array
{
    return [
        'last_name'   => ['required', 'string', 'max:255'],
        'first_name'  => ['required', 'string', 'max:255'],
        'gender'      => ['required', 'in:1,2,3'],
        'email'       => ['required', 'string', 'email', 'max:255'],
        'tel1' => ['required', 'digits_between:1,5', 'regex:/^[0-9]+$/'],
        'tel2' => ['required', 'digits_between:1,5', 'regex:/^[0-9]+$/'],
        'tel3' => ['required', 'digits_between:1,5', 'regex:/^[0-9]+$/'],
        'address'     => ['required', 'string', 'max:255'],
        'category_id' => ['required', 'integer', 'exists:categories,id'],
        'detail'      => ['required', 'string', 'max:120'],
    ];
}

public function messages()
{
    return [
        'last_name.required'  => '姓を入力してください',
        'first_name.required' => '名を入力してください',
        'gender.required'     => '性別を選択してください',
        'email.required'      => 'メールアドレスを入力してください',
        'email.email'         => 'メールアドレスはメール形式で入力してください',
        'tel.required'        => '電話番号を入力してください。',
        'tel.digits_between'  => '電話番号は5桁までの数字で入力してください。',
        'tel.regex'           => '電話番号は半角数字で入力してください（ハイフンなし）。',
        'address.required'    => '住所を入力してください',
        'category_id.required'=> 'お問い合わせの種類を選択してください',
        'detail.required'     => 'お問い合わせ内容を入力してください',
        'detail.max'          => 'お問合せ内容は120文字以内で入力してください',
    ];
}

protected function prepareForValidation(): void
{
    $toHalf = fn($v) => preg_replace('/\s+/u', '', mb_convert_kana((string)$v, 'n'));
    $this->merge([
        'tel1' => $toHalf($this->input('tel1')),
        'tel2' => $toHalf($this->input('tel2')),
        'tel3' => $toHalf($this->input('tel3')),
    ]);
}

public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $tel1 = $this->input('tel1');
        $tel2 = $this->input('tel2');
        $tel3 = $this->input('tel3');

        // 必須チェック
        if (empty($tel1) || empty($tel2) || empty($tel3)) {
            $validator->errors()->add('tel', '電話番号を入力してください。');
            return;
        }

        // 半角数字のみ
        if (!preg_match('/^[0-9]+$/', $tel1) || !preg_match('/^[0-9]+$/', $tel2) || !preg_match('/^[0-9]+$/', $tel3)) {
            $validator->errors()->add('tel', '電話番号は半角数字で入力してください（ハイフンなし）。');
            return;
        }

        // 桁数制限
        if (strlen($tel1) > 5 || strlen($tel2) > 5 || strlen($tel3) > 5) {
            $validator->errors()->add('tel', '電話番号は5桁までの数字で入力してください。');
        }
    });
}
}
