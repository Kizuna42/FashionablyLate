@extends('layouts.app')
@section('title', 'お問い合わせ')
@section('content')
    <x-steps :current="1" title="お問い合わせ" />
    <p class="intro">任意の項目を除き、すべてご入力ください。</p>
    <x-errors />
    <form action="{{ route('contact.confirm') }}" method="post" novalidate>
        @csrf
        <div class="field">
            <span id="name-label">お名前</span>
            <div class="pair" role="group" aria-labelledby="name-label">
                <x-input name="last_name" label="姓" autocomplete="family-name" placeholder="例）山田" maxlength="80" :value="$draft['last_name'] ?? ''" />
                <x-input name="first_name" label="名" autocomplete="given-name" placeholder="例）花子" maxlength="80" :value="$draft['first_name'] ?? ''" />
            </div>
        </div>
        <div class="field" role="group" aria-labelledby="gender-label">
            <span id="gender-label">性別</span>
            <div>
                <div class="radios">
                    @foreach(\App\Models\Contact::GENDERS as $value => $label)
                        <label><input type="radio" name="gender" value="{{ $value }}" id="{{ $loop->first ? 'gender' : 'gender-'.$value }}"
                            @checked(old('gender', $draft['gender'] ?? null) == $value)
                            @error('gender') aria-invalid="true" aria-describedby="gender-error" @enderror required>{{ $label }}</label>
                    @endforeach
                </div>
                @error('gender')<p class="error" id="gender-error">{{ $message }}</p>@enderror
            </div>
        </div>
        <x-input name="email" label="メールアドレス" type="email" autocomplete="email" maxlength="255" placeholder="例）name@example.com" :value="$draft['email'] ?? ''" />
        <x-input name="tel" label="電話番号" type="tel" autocomplete="tel" maxlength="20" placeholder="例）090-1234-5678" :value="$draft['tel'] ?? ''" />
        <x-input name="address" label="住所" autocomplete="address-line1" maxlength="255" placeholder="都道府県・市区町村・番地" :value="$draft['address'] ?? ''" />
        <x-input name="building" label="建物名" autocomplete="address-line2" maxlength="255" placeholder="建物名・部屋番号" :value="$draft['building'] ?? ''" :optional="true" />
        <div class="field">
            <label for="category_id">お問い合わせの種類</label>
            <div>
                <select id="category_id" name="category_id" required @error('category_id') aria-invalid="true" aria-describedby="category-error" @enderror>
                    <option value="">選択してください</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $draft['category_id'] ?? null) == $category->id)>{{ $category->content }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="error" id="category-error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="field message">
            <label for="detail">お問い合わせ内容</label>
            <div>
                @php($text = old('detail', $draft['detail'] ?? ''))
                <textarea id="detail" name="detail" rows="4" required aria-describedby="limit @error('detail') detail-error @enderror"
                    @error('detail') aria-invalid="true" @enderror placeholder="お問い合わせ内容をご記入ください。">{{ is_string($text) ? $text : '' }}</textarea>
                <div class="note" id="limit"><span>120文字以内</span><output for="detail"></output></div>
                @error('detail')<p class="error" id="detail-error">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="actions"><button class="primary">入力内容を確認する <span aria-hidden="true">→</span></button></div>
    </form>
@endsection
