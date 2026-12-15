@extends('layouts.app')
@section('width', 'narrow')
@section('title', 'スタッフ登録')
@section('content')
    <p class="kicker" lang="en">Staff</p>
    <h1>スタッフ登録</h1>
    <p class="intro">登録したスタッフはすべてのお問い合わせの閲覧・CSV出力・スタッフ登録ができます。</p>
    <x-errors />
    <form method="post" action="{{ route('register') }}" novalidate>
        @csrf
        <x-input name="name" label="スタッフ名" maxlength="80" autocomplete="off" />
        <x-input name="email" label="メールアドレス" type="email" autocomplete="off" />
        <x-input name="password" label="新しいパスワード（12文字以上）" type="password" autocomplete="new-password" />
        <x-input name="password_confirmation" label="新しいパスワード（確認）" type="password" autocomplete="new-password" />
        <x-input name="current_password" label="登録を行うあなたのパスワード" type="password" autocomplete="current-password" />
        <div class="actions"><button class="primary">スタッフを登録する</button></div>
    </form>
    <a href="{{ route('admin.index') }}">管理画面に戻る</a>
@endsection
