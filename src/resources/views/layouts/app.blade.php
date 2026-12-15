<!doctype html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@if($errors->any())入力エラー | @endif@yield('title') | FashionablyLate</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/form.js') }}" defer></script>
</head>
<body>
    <a class="skip" href="#main">本文に移動</a>
    <header class="masthead">
        <a class="brand" href="{{ route('contact.index') }}" lang="en">Fashionably<span>Late</span></a>
        @auth
            <nav aria-label="スタッフ">
                <a href="{{ route('admin.index') }}">管理画面</a>
                <form action="{{ route('logout') }}" method="post">@csrf<button class="link">ログアウト</button></form>
            </nav>
        @endauth
    </header>
    <main id="main" class="@yield('width')">
        @if(session('notice'))<p class="notice" role="status">{{ session('notice') }}</p>@endif
        @yield('content')
    </main>
    <footer>
        <span lang="en">© FashionablyLate</span>
        @guest
            @unless(request()->routeIs('login'))<a href="{{ route('login') }}">スタッフログイン</a>@endunless
        @endguest
    </footer>
</body>
</html>
