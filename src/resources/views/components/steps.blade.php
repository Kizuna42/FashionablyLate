@props(['current', 'title'])
<div class="page-heading">
    <div><p class="kicker" lang="en">Contact</p><h1>{{ $title }}</h1></div>
    <ol class="steps" aria-label="お問い合わせの手順">
        @foreach([1 => '入力', 2 => '確認', 3 => '完了'] as $number => $label)
            <li @if($number === $current) aria-current="step" @endif>
                <span>0{{ $number }}</span>{{ $label }}
            </li>
        @endforeach
    </ol>
</div>
