# restaurant-chain-mockup
PHPとFakerを使用したレストランチェーン管理システムのモックアップ。会社・店舗・従業員の情報をランダムに生成し、Webページに表示します。

PHPによるオブジェクト指向プログラミングと、サーバサイドレンダリングの実践を目的として取り組みました。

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

http://localhost:8000

画面上の入力フォームから、生成するレストランチェーンの数（1〜3）を指定できます。

また、店舗名をクリックすることで、店舗の詳細情報や従業員情報を確認できます。
