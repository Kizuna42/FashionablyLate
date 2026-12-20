@extends('layouts.app')
@section('title', '入力内容の確認')
@section('content')
    <x-steps :current="2" title="入力内容の確認" />
    <p class="intro">内容をご確認のうえ、送信してください。</p>
    <dl class="summary">
        @foreach([
            'last_name' => ['お名前', $data['last_name'].' '.$data['first_name']],
            'gender' => ['性別', \App\Models\Contact::GENDERS[$data['gender']]],
            'email' => ['メールアドレス', $data['email']],
            'tel' => ['電話番号', $data['tel']],
            'address' => ['住所', $data['address']],
            'building' => ['建物名', $data['building'] ?? '未入力'],
            'category_id' => ['お問い合わせの種類', $category->content],
            'detail' => ['お問い合わせ内容', $data['detail']],
        ] as $field => [$label, $value])
            <div>
                <dt>{{ $label }}</dt>
                <dd>{{ $value }}</dd>
                <dd><a href="{{ route('contact.fix') }}#{{ $field }}" aria-label="{{ $label }}を修正">修正</a></dd>
            </div>
        @endforeach
    </dl>
    <form class="actions" action="{{ route('contact.store') }}" method="post" data-submit-once>
        @csrf
        <input type="hidden" name="confirmation" value="{{ $token }}">
        <a href="{{ route('contact.fix') }}">入力に戻る</a>
        <button class="primary">この内容で送信する <span aria-hidden="true">→</span></button>
    </form>
@endsection
