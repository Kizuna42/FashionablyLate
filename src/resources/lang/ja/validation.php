<?php

return [
    'required' => ':attributeを入力してください。',
    'string' => ':attributeを文字で入力してください。',
    'email' => 'メールアドレスは「名前@example.com」の形式で入力してください。',
    'integer' => ':attributeを選び直してください。',
    'in' => ':attributeを選び直してください。',
    'exists' => ':attributeを選び直してください。',
    'date_format' => ':attributeには正しい日付を入力してください。',
    'current_password' => '現在のパスワードが一致しません。',
    'confirmed' => '確認用パスワードが一致しません。',
    'unique' => ':attributeは登録済みです。',
    'min' => ['string' => ':attributeは:min文字以上で入力してください。', 'numeric' => ':attributeは:min以上で指定してください。'],
    'max' => ['string' => ':attributeは:max文字以内で入力してください。'],
    'attributes' => [
        'last_name' => '姓', 'first_name' => '名', 'gender' => '性別',
        'email' => 'メールアドレス', 'tel' => '電話番号', 'address' => '住所',
        'building' => '建物名', 'category_id' => 'お問い合わせの種類', 'detail' => 'お問い合わせ内容',
        'name' => '名前', 'current_password' => '現在のパスワード', 'password' => 'パスワード', 'search' => '検索語', 'date' => '受付日',
        'category' => '種類', 'page' => 'ページ番号',
    ],
];
