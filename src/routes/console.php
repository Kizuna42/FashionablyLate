<?php

use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

Artisan::command('staff:create {email}', function () {
    if (User::where('is_admin', true)->exists()) {
        $this->error('管理者は登録済みです。追加は管理画面のスタッフ登録から行ってください。');
        return 1;
    }

    $email = $this->argument('email');
    $validator = Validator::make(compact('email'), ['email' => ['required', 'email', 'max:255', 'unique:users']]);
    if ($validator->fails()) {
        $this->error('未登録のメールアドレスを指定してください。');
        return 1;
    }

    $password = $this->secret('パスワード（12文字以上・72バイト以内）');
    if (!is_string($password) || mb_strlen($password) < 12 || strlen($password) > 72 ||
        $password !== $this->secret('パスワード（確認）')) {
        $this->error('パスワードの長さと確認入力を確認してください。');
        return 1;
    }

    $user = new User(['name' => 'スタッフ', 'email' => $email, 'password' => Hash::make($password)]);
    $user->is_admin = true;
    $user->save();
    $this->info('管理者を作成しました。');
    return 0;
})->purpose('新規メールアドレスで問い合わせ管理者を作成する');
