---
applyTo: "db/**/*"
---

# Database Instructions - データベース設計ガイド

## データベース実装の基本方針

このプロジェクトで使用するデータベースは、**正確で正規化された正しい構造**を持つ必要があります。

テストコードと同じレベルの品質を要求されます。

## 設計原則

### 正規化と品質
- すべてのテーブルが適切に正規化されていること（第3正規形以上）
- データの整合性が保証されていること
- 外部キー制約が設定されていること
- 主キーが明確に定義されていること

### テスト可能性
- データべースはテストコードから参照可能な状態であること
- テストデータがセットアップ可能であること
- テスト実行後のデータベース状態のリセットが容易であること

## Docker との連携

### 初期化スクリプト
Dockerコンテナが起動するたびに、すべてのテーブルが初期化されます。

```
docker/init-db/
├── init.sql              # テーブル定義と初期データ
└── (問題ごとのセットアップ)
```

### 新規追加時の手順
新しい問題やテーブルを追加する際は：
1. `docker/init-db/init.sql` を更新
2. 新しいテーブル定義を追加
3. 必要に応じて初期データをセット
4. Docker イメージを再ビルド・起動して初期化を確認

## テーブル設計の例

```sql
-- テーブル定義（正規化された構造）
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

## データベース構造の管理

### バージョン管理
- `init.sql` でテーブル定義全体を管理
- 変更履歴はコミットメッセージで記録
- Dockerで常に最新の定義から初期化される

### テストデータ方針
- テストに必要な最小限のデータのみを初期化
- 問題ごとに異なるデータセットが必要な場合は、テストコード内でセットアップ
- 初期データは一貫性を保つ

## PHPコードとの連携

### 接続設定
- PHP 環境から接続可能な設定をする
- 接続文字列・認証情報は環境変数で管理
- テストコードから直接データベースへのアクセスが可能なこと（テストデータセットアップ用）

### テストの流れ
1. テスト前に必要なデータをセットアップ
2. PHPコード（bad/good）を実行
3. データベースの状態を検証
4. テスト後、データベースをリセット

## トランザクション管理

- テストの分離: 各テストの前後で必ずロールバック処理を行う
- データの一貫性: 複雑な操作もトランザクション内で実行可能にする

## ドキュメント

テーブル定義の変更時は、以下の情報を更新すること：
- `init.sql` - SQL定義
- README.md - データベース設計概要
