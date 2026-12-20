@extends('layouts.app')
@section('title', 'お問い合わせ詳細')
@section('content')
    <div class="page-heading">
        <div><p class="kicker" lang="en">Inquiry</p><h1>お問い合わせ詳細</h1></div>
        <a href="{{ route('admin.search', $back) }}">← 一覧に戻る</a>
    </div>
    <dl class="summary">
        @foreach([
            '受付日時' => $contact->created_at?->format('Y年m月d日 H:i'),
            'お問い合わせの種類' => $contact->category?->content,
            'お問い合わせ内容' => $contact->detail,
            'お名前' => $contact->full_name,
            '性別' => \App\Models\Contact::GENDERS[$contact->gender] ?? '未設定',
            'メールアドレス' => $contact->email,
            '電話番号' => $contact->tel,
            '住所' => $contact->address,
            '建物名' => $contact->building ?? '未入力',
        ] as $label => $value)
            <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
        @endforeach
    </dl>
@endsection
