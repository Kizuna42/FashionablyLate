@extends('layouts.app')
@section('title', '送信完了')
@section('content')
    <x-steps :current="3" title="送信完了" />
    <section class="thanks">
        <svg width="54" height="54" viewBox="0 0 54 54" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5">
            <circle cx="27" cy="27" r="25"/><path d="m15 27 8 8 16-17"/>
        </svg>
        <h2>お問い合わせありがとうございます。</h2>
        <p>お問い合わせを受け付けました。</p>
        <a href="{{ route('contact.index') }}">お問い合わせフォームに戻る</a>
    </section>
@endsection
