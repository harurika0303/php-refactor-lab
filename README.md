# PHP Refactoring Lab

PHPのリファクタリング練習専用環境です。Docker上で動作し、PHPUnitを使用した単体テストが実施できます。

## プロジェクト概要

このプロジェクトは、PHPの実装とリファクタリングを学ぶための実習環境です。

- 意図的に書かれたクソコード（`src/*/bad/`）をリファクタリングして改善版（`src/*/good/`）を実装する
- PHPUnitで両バージョンを同じテストで検証する
- 学習テーマごとに問題が整理されている

## セットアップ

### 必須環境

- Docker
- Docker Compose

### インストール

```bash
# リポジトリをクローン
git clone <repository-url>
cd php-refactor-lab

# Docker イメージをビルド・起動
docker-compose up -d

# PHPコンテナ内でComposerの依存を解決
docker-compose exec php composer install
```

## プロジェクト構成

```
php-refactor-lab/
├── .github/
│   └── instructions/           # Copilot用指示書
│       ├── general.instructions.md
│       ├── php.instructions.md
│       ├── phpUnit.instructions.md
│       └── db.instructions.md
├── src/
│   └── problem{N}/
│       ├── bad/               # リファクタリング前のクソコード
│       └── good/              # リファクタリング後の改善版コード
├── tests/                      # PHPUnitテストコード
├── docker/
│   ├── Dockerfile             # PHP環境定義
│   └── init-db/               # DB初期化スクリプト
├── db/                         # データベース関連ファイル
├── phpunit.xml                 # PHPUnit設定
├── composer.json               # PHP依存管理
├── docker-compose.yml          # Docker Compose設定
└── README.md                   # このファイル
```

## 使用方法

### テストの実行

#### 全テストを実行

```bash
docker-compose exec php vendor/bin/phpunit
```

#### 特定の問題のテストのみ実行

```bash
docker-compose exec php vendor/bin/phpunit tests/Problem1CalculatorTest.php
```

#### カバレッジレポート付きで実行

```bash
docker-compose exec php vendor/bin/phpunit --coverage-html=coverage
```

カバレッジレポートは `coverage/index.html` で確認できます。

#### 特定のテストメソッドだけを実行

```bash
docker-compose exec php vendor/bin/phpunit tests/Problem1CalculatorTest.php --filter test_bad_version
```

### bad/ バージョンと good/ バージョンの切り替え

テストコード内で実装を切り替え可能になっています：

```php
// bad/ 版をテストする場合
$calculator = new \App\Bad\Problem1\Calculator();

// good/ 版をテストする場合
$calculator = new \App\Good\Problem1\Calculator();
```

### PHPコンテナでのクイック実行

```bash
# PHP デバッグシェル
docker-compose exec php php -a

# PHP ファイル実行
docker-compose exec php php src/problem1/bad/Calculator.php

# Composerコマンド実行
docker-compose exec php composer update
```

### データベース操作

```bash
# MySQL にアクセス
docker-compose exec mysql mysql -h localhost -u root -p<password> refactor_lab

# SQLデバッグ実行
docker-compose exec mysql mysql -h localhost -u root -p<password> refactor_lab < db/queries.sql
```

## テスト可能性の確保

### テスト前後のデータベース状態管理

`.github/instructions/phpUnit.instructions.md` の「データベーステストの具体例」を参照してください。

各テストは以下の流れで実行されます：

1. **setUp()** - トランザクション開始、テストデータセットアップ
2. **テスト実行** - 対象メソッド実行、結果検証
3. **tearDown()** - トランザクションロールバック、データベースリセット

これにより、テスト間の干渉を防ぎます。

## 問題追加時の手順

新しいリファクタリング問題を作成する場合は、以下の流れに従います：

1. **ソースコード実装フェーズ**
   - [ ] `src/problem{N}/bad/` にクソコードを実装
   - [ ] コードの動作を手動確認
   - [ ] ユーザーの了承を得る

2. **テスト実装フェーズ**
   - [ ] `tests/` にテストコードを実装
   - [ ] bad/ 版でテストが成功することを確認
   - [ ] コードカバレッジが十分であることを確認

3. **ドキュメント整備**
   - [ ] bad/ にアンチパターン説明をコメントで記載
   - [ ] good/ に改善ポイント例をコメントで記載（解答ではなく指針）
   - [ ] 必要に応じて本 README に問題説明を追加

## リファクタリング版実装の学習

上記を完了した後、`src/problem{N}/good/` に自分で改善版を実装して学習を進めてください：

- [ ] `src/problem{N}/good/` に自分で改善版を実装
- [ ] good/ 版でテストが成功することを確認
- [ ] bad/ 版と比較して改善箇所を理解

## ファイル構成の例

問題を追加した場合の構成例：

```
src/
└── problem1/
    ├── bad/
    │   └── Calculator.php      # 長いメソッドのアンチパターン
    └── good/
        └── Calculator.php      # 責任を分離したバージョン
tests/
└── Problem1CalculatorTest.php
```

## 指示書

プロジェクト参加者向けの詳細な指示書は `.github/instructions/` に配置されています。

- **general.instructions.md** - プロジェクト全体の指針
- **php.instructions.md** - PHPコード実装ガイド（PER Coding Style、コメント方針）
- **phpUnit.instructions.md** - テスト実装ガイド（エラーハンドリング、DB操作例）
- **db.instructions.md** - データベース設計ガイド

## トラブルシューティング

### テストが失敗する場合

```bash
# 詳細なエラー出力を確認
docker-compose exec php vendor/bin/phpunit -v

# キャッシュをクリア
docker-compose exec php rm -rf var/
docker-compose exec php composer dump-autoload
```

### Dockerが起動しない場合

```bash
# ログを確認
docker-compose logs -f

# イメージを再ビルド
docker-compose down
docker-compose build --no-cache
docker-compose up -d
```

### データベース初期化の確認

```bash
# テーブル一覧確認
docker-compose exec mysql mysql -h localhost -u root -p<password> refactor_lab -e "SHOW TABLES;"
```
