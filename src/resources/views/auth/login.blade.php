@extends('layouts.app')
@section('width', 'narrow')
@section('title', 'スタッフログイン')
@section('content')
    <p class="kicker" lang="en">Staff</p>
    <h1>スタッフログイン</h1>
    <x-errors />
    <form method="post" action="{{ route('login') }}" novalidate>
        @csrf
        <x-input name="email" label="メールアドレス" type="email" autocomplete="username" />
        <x-input name="password" label="パスワード" type="password" autocomplete="current-password" />
        <div class="actions"><button class="primary">ログイン <span aria-hidden="true">→</span></button></div>
    </form>
    <a href="{{ route('contact.index') }}">お問い合わせに戻る</a>
@endsection
