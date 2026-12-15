@extends('layouts.app')
@section('width', 'wide')
@section('title', 'お問い合わせ管理')
@section('content')
    <div class="page-heading">
        <div><p class="kicker" lang="en">Inbox</p><h1>お問い合わせ管理</h1></div>
        <a href="{{ route('register') }}">スタッフ登録</a>
    </div>
    <x-errors />
    <button class="filter-toggle" type="button" hidden aria-controls="filters" aria-expanded="true">
        <span>検索条件@if($filters)（{{ count($filters) }}件指定中）@endif</span>
        <span aria-hidden="true"></span>
    </button>
    <form id="filters" class="filters" method="post" action="{{ route('admin.filter') }}" role="search">
        @csrf
        <label>名前・メールアドレス
            <input type="search" name="search" id="search" value="{{ $filters['search'] ?? '' }}" maxlength="120" placeholder="キーワードを入力">
        </label>
        <label>性別
            <select name="gender" id="gender">
                <option value="">すべて</option>
                @foreach(\App\Models\Contact::GENDERS as $id => $gender)
                    <option value="{{ $id }}" @selected(($filters['gender'] ?? '') == $id)>{{ $gender }}</option>
                @endforeach
            </select>
        </label>
        <label>お問い合わせの種類
            <select name="category" id="category">
                <option value="">すべて</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category'] ?? '') == $category->id)>{{ $category->content }}</option>
                @endforeach
            </select>
        </label>
        <label>受付日<input type="date" name="date" id="date" value="{{ $filters['date'] ?? '' }}"></label>
        <div><button class="primary">検索</button><a href="{{ route('admin.index') }}">リセット</a></div>
    </form>
    <div class="toolbar">
        <p role="status">全 <strong>{{ number_format($contacts->total()) }}</strong> 件
            @if($contacts->count())<span>（{{ $contacts->firstItem() }}〜{{ $contacts->lastItem() }} 件）</span>@endif
        </p>
        @if($contacts->total())
            <a class="outline" href="{{ route('admin.export', $links) }}">検索結果をCSV出力 <span aria-hidden="true">↓</span></a>
        @endif
    </div>
    @if($contacts->isEmpty())
        <div class="empty">
            <h2>該当するお問い合わせはありません</h2>
            @if($filters || $contacts->currentPage() > 1)<a href="{{ route('admin.index') }}">すべて表示する</a>@endif
        </div>
    @else
        <table role="table">
            <caption class="sr">受付日時の新しい順</caption>
            <thead><tr><th>受付日時</th><th>お名前</th><th>性別</th><th>メールアドレス</th><th>種類</th><th><span class="sr">詳細</span></th></tr></thead>
            <tbody>
                @foreach($contacts as $contact)
                    <tr>
                        <td>{{ $contact->created_at?->format('Y/m/d H:i') }}</td>
                        <td>{{ $contact->full_name }}</td>
                        <td>{{ \App\Models\Contact::GENDERS[$contact->gender] ?? '未設定' }}</td>
                        <td>{{ $contact->email }}</td>
                        <td>{{ $contact->category?->content }}</td>
                        <td><a href="{{ route('admin.show', ['contact' => $contact, 'page' => $contacts->currentPage()] + $links) }}"
                            aria-label="{{ $contact->full_name }}の詳細">詳細 <span aria-hidden="true">→</span></a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        @if($contacts->hasPages())
            <nav class="pagination" aria-label="ページ移動">
                @if($contacts->previousPageUrl())<a href="{{ $contacts->previousPageUrl() }}">← 前へ</a>@endif
                <span>{{ $contacts->currentPage() }} / {{ $contacts->lastPage() }}</span>
                @if($contacts->nextPageUrl())<a href="{{ $contacts->nextPageUrl() }}">次へ →</a>@endif
            </nav>
        @endif
    @endif
@endsection
