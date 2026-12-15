# FashionablyLate

日本語の問い合わせフォームとスタッフ用の管理画面です。PHP 8.4、Laravel 13、Blade で実装しています。SQLite を使い、入力・確認・修正・送信から管理側の検索・詳細表示・CSV 出力までローカルで試せます。メールは送信しません。

<p>
  <img src="docs/contact.jpg" width="310" alt="入力欄を縦に配置したお問い合わせフォーム">
  <img src="docs/inbox.jpg" width="310" alt="検索条件を開閉できるスタッフの問い合わせ一覧">
</p>

スマートフォン幅での表示例です。管理画面には動作確認用の架空の問い合わせを表示しています。

## 初めて起動する

Docker と Docker Compose v2 以降を使います。新しく取得したリポジトリのルートで作業してください。既存の環境設定やデータベースがある場合は「旧版から移行する」を先に確認してください。

まず [環境設定の見本](src/.env.example) を同じフォルダ内に複製し、複製したファイルの末尾から `.example` を取り除きます。既存ファイルは上書きしないでください。

```sh
docker compose build php
docker compose run --rm php composer install
docker compose run --rm php touch database/database.sqlite
docker compose run --rm php php artisan key:generate
docker compose run --rm php php artisan migrate --seed
docker compose up -d php
```

[お問い合わせフォーム](http://127.0.0.1:8080/) を開きます。初期データは問い合わせの種類 5 件です。アカウントやサンプルの問い合わせは作りません。CSS と JavaScript は `src/public` にあり、Node.js やフロントエンドのビルドは不要です。

初回のみ、ターミナルで管理者を作成します。例のメールアドレスは任意の未登録アドレスに置き換えられます。

```sh
docker compose exec php php artisan staff:create staff@example.test
```

パスワードを 2 回入力し、[スタッフログイン](http://127.0.0.1:8080/login) から管理画面へ進みます。管理者がすでにいるとき、このコマンドは新規作成を拒否します。以降は管理画面の「スタッフ登録」で、現在のパスワードを再入力して追加します。登録したスタッフ全員が問い合わせの閲覧、CSV 出力、スタッフ登録を行えます。

停止には `docker compose down` を使います。SQLite ファイルは `src/database/database.sqlite` に残ります。ローカル専用の構成で、公開環境向けの配備設定は含みません。

## 画面で試す

1. 問い合わせフォームに架空の連絡先を入力します。電話番号は 0 から始まる 10 桁または 11 桁、本文は 120 文字までです。建物名は任意です。
2. 「入力内容を確認する」を押します。確認画面の各「修正」から元の項目へ移動できます。本文を変更してもう一度確認します。
3. 「この内容で送信する」を押すと問い合わせが 1 件保存されます。完了画面を再読み込みしても追加されません。
4. スタッフとしてログインします。名前・メールアドレス、性別、種類、受付日を組み合わせて絞り込み、詳細を開きます。姓と名の間には空白を入れて検索できます。
5. 「検索結果をCSV出力」で、同じ条件に一致する全ページのデータを取得します。見出しを含む UTF-8 BOM 付き CSV です。表計算ソフトが数式として扱い得る値の先頭には引用符を付けます。電話番号の先頭の 0 を残すには、読み込み時に文字列の列として指定してください。

管理画面の検索フォームは POST で送信し、検索語を URL に載せません。同じログイン中の直近10件の検索条件をセッションに保管し、一覧・詳細・CSV ではランダムな参照番号を使います。期限切れの参照では CSV の出力を中止します。旧形式の検索 URL は引き続き読めるため、検索語を含んだ過去の URL やアクセスログ、スタッフ画面と CSV は共有しないでください。

## 仕組み

- [入力検証](src/app/Http/Requests/ContactRequest.php) で電話番号の全角数字やハイフンを正規化します。エラー一覧から該当欄へ移動できます。
- [確認と保存](src/app/Http/Controllers/ContactController.php) では、検証した値を暗号化したセッションに保持します。確認後の POST で送るのは CSRF トークンと確認用トークンだけです。別のタブで再確認すると、古い確認画面は無効になります。
- [データベース](src/database/migrations/2026_12_15_000001_add_staff_access_and_submission_keys.php) の一意制約とセッションのロックで同じ確認からの重複登録を防ぎます。
- [管理者の認可](src/routes/web.php) は一覧・検索・詳細・CSV・スタッフ登録で共通です。[検索条件](src/app/Http/Requests/InboxRequest.php) を一覧と CSV で共有し、一覧は受付日時の新しい順に7件ずつ表示します。CSV は ID の大きい順に250件ずつ読み、出力中に新着が入ってもページ境界の行を重複させません。

## 旧版から移行する

Laravel 8 時代の PHP 7.4、Laravel Mix、Fortify、Sanctum、翻訳パッケージへの依存を外しました。日本語の入力メッセージは [アプリ内](src/resources/lang/ja/validation.php) にあります。旧版の MySQL と phpMyAdmin はこの Compose 構成では起動しません。既存の MySQL データディレクトリの移動や自動変換も行いません。

既存の環境では鍵を再生成せず、データベースと環境設定のバックアップを確保してください。移行はまず複製したデータベースで試し、接続先を確認したうえで `php artisan migrate` を実行します。既存の問い合わせはそのまま残り、追加列 `submission_key` は既存行で NULL になります。既存ユーザーは全員 `is_admin=false` です。最初の管理者には未登録のアドレスを使ってください。

SQLite 上で既存行を保持する回帰テストがあります。旧版の MySQL を使った実データ移行は未検証です。[旧 ER 図](index.drawio.png) は当初の設計資料で、追加した 2 列は含みません。

## 検証

```sh
docker compose run --rm php vendor/bin/phpunit
docker compose run --rm php composer validate --strict
docker compose run --rm php composer audit --locked
```

テストはメモリ上の SQLite のみで実行します。入力エラー、修正、二重送信、アクセス制御、スタッフ登録、検索、ページ送り、CSV、既存行の維持を [機能テスト](src/tests/Feature) で確認できます。
