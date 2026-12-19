# restaurant-chain-mockup

PHPとFakerを使用したレストランチェーン管理システムのモックアップです。

会社・店舗・従業員の情報をランダムに生成し、Webページに表示するほか、指定したファイル形式でダウンロードできます。

PHPによるオブジェクト指向プログラミング、サーバーサイドレンダリング、HTTPリクエストの処理および入力値の検証を実践する目的で取り組みました。

## 実行方法

### 実行環境

- PHP 8.3以上
- Composer
- Git

### 1. リポジトリをクローン

```bash
git clone https://github.com/tsuyoshikojima/restaurant-chain-mockup.git
```

### 2. プロジェクトディレクトリに移動

```bash
cd restaurant-chain-mockup
```

### 3. 依存ライブラリのインストール

```bash
composer install
```

### 4. PHPの組み込みWebサーバーを起動

```bash
php -S localhost:8000 -t public
```

### 5. ブラウザでアクセス

#### レストランチェーンの生成・表示

http://localhost:8000

画面上の入力フォームから、生成するレストランチェーンの数（1〜3）を指定できます。

店舗名をクリックすることで、店舗の詳細情報や従業員情報を確認できます。

#### レストランチェーンの生成・ダウンロード

http://localhost:8000/generate.php

以下の条件を指定して、レストランチェーンのデータを生成・ダウンロードできます。

- チェーン全体の従業員数
- 従業員の給与範囲
- 店舗数
- 店舗の郵便番号の範囲
- 出力ファイル形式（HTML、JSON、TXT、Markdown）
