---
applyTo: "src/**/*.php"
---

# PHP Code Instructions - クソコード実装ガイド

## PHPコード実装の基本方針

このプロジェクトのPHPコードは、リファクタリングの学習素材として、**意図的にクソコード**として実装されます。

テストの正確性を欠かさず、学習効果の高いアンチパターンを含む実装を目指します。

## コード規模の目安

- **実装時間**: 1時間程度でリファクタリングが完了できるサイズを目指す
- **複雑さ**: 単一の主要なアンチパターンを含むシンプルな機能
- **スコープ**: 小さく、理解しやすい規模に保つ

## アンチパターンの選定

各PHPコードは、リファクタリング練習すべき**明確なアンチパターンをテーマ**として設計します。

### テーマ例

- グローバル変数の濫用
- 長いメソッド（God Method）
- 重複したコード
- 責任が不明確なクラス
- ハードコードされた値
- 適切でない制御フロー
- 不適切なエラーハンドリング
- テスト不可能な設計

## ディレクトリ構造

```
src/
├── problem1/
│   ├── bad/
│   │   ├── Calculator.php      # クソコード
│   │   └── ...
│   └── good/
│       ├── Calculator.php      # リファクタリング後
│       └── ...
├── problem2/
│   ├── bad/
│   └── good/
└── ...
```

## 実装上の注意点

### クソコードの特徴

- アンチパターンが明確に示されている
- リファクタリングの対象が一目瞭然である
- テストコードで検証可能な動作を持つ

### リファクタリングしやすい設計

- 複雑すぎず、シンプルな問題として成立している
- テストコードで両方のコードを検証できる
- 同じプロジェクト内に複数の問題を実装できる構成

## ファイル命名規則

- PHPファイルは問題ごとにディレクトリを作成
- クラス名は明確で、テストコードから参照しやすい名前にする
- `bad/` と `good/` 内でファイル名は統一する

## テストとの連携

- ソースコード実装時点で、テストコードの実装計画を立案する
- テストコードで両方（bad と good）を切り替えてテスト可能にする
- テストコードが正確に動作することを最優先とする

## コード規約

### 適用規約

- **PER Coding Style** に準拠する
  - https://www.php-fig.org/per/coding-style/

### 名前空間とクラス設計

```php
// bad/ 側の例
namespace App\Bad\Problem1;

class Calculator { ... }

// good/ 側の例
namespace App\Good\Problem1;

class Calculator { ... }
```

### コメント方針（クソコード側）

クソコード（bad/）には、**ファイルの最初にコメントブロックを作成**し、アンチパターンと実装内容を明記する：

```php
<?php

declare(strict_types=1);

namespace App\Problem1\Bad;

/**
 * Problem1: グローバル変数の濫用
 *
 * ## 問題点（アンチパターン）
 * 
 * ❌ グローバル変数で設定を管理している
 *    - $APP_CONFIG, $CACHE_DATA をグローバル変数として使用
 *    - 複数のインスタンス間で状態が共有される
 *    - テストの分離が困難（グローバル状態の汚染）
 *
 * ❌ 予測不可能な動作
 *    - 異なるインスタンスで set() を呼ぶと、互いに影響し合う
 *    - 複数のグローバル変数を参照しており、動作が追いにくい
 *
 * ## 期待される挙動
 * 
 * - set(key, value): 指定したキーに値を設定する
 * - get(key, default): 指定したキーの値を取得する。存在しない場合はデフォルト値を返す
 * - loadDefaults(): アプリケーションのデフォルト設定を読み込む
 *   - app_name: 'MyApp'
 *   - app_version: '1.0.0'
 *   - debug_mode: false
 * - reset(): 全ての設定をクリアする
 *
 * ## 実装内容
 * 
 * - グローバル変数で設定値、キャッシュを管理
 * - 各メソッドで global キーワードを使用してアクセス
 * - 設定の取得・設定、デフォルト値のロード機能
 */

class ConfigManager
{
    // コード内には詳細なコメントを付けず、シンプルに実装する
    public function set(string $key, mixed $value): void
    {
        global $APP_CONFIG;
        $APP_CONFIG[$key] = $value;
    }
}
```

### コメント方針（改善版）

改善版（good/）には、**ファイルの最初にリファクタリングのヒントをコメントブロックで記載**する：

```php
<?php

declare(strict_types=1);

namespace App\Problem1\Good;

/**
 * リファクタリング練習用の改善版ConfigManager
 *
 * ## リファクタリングのヒント
 *
 * ✅ グローバル変数を廃止する
 *    - global キーワードを使わない
 *    - インスタンス変数（プロパティ）で状態を管理する
 *    - 各インスタンスが独立した状態を持つようにする
 *
 * ✅ テスト可能性を向上させる
 *    - 新しいインスタンスを作成するたびに独立した状態が得られる
 *    - テスト間での状態の干渉を防ぐ
 *
 * ✅ 依存性を明示的にする
 *    - コンストラクタで初期設定を受け取れるようにする
 *    - 設定の注入ポイントを明確にする
 *
 * ## 実装のステップ
 * 1. グローバル変数をクラスのプロパティに置き換える
 * 2. 各メソッドで $this-> を使ってプロパティにアクセスする
 * 3. コンストラクタで初期値を受け取れるようにする（オプション）
 *
 * このファイルに実装してください。
 */

class ConfigManager
{
    // TODO: ここにプロパティを定義してください
    // TODO: メソッドを実装してください
}
```

## オートロード設定（Composer）

本プロジェクトでは PSR-4 オートロードを使用しています。`composer.json` の例：

```json
{
  "autoload": {
    "psr-4": {
      "App\\": "src/",
      "Tests\\": "tests/"
    }
  }
}
```

このマッピングにより、**問題を追加するたびに composer.json を変更する必要がありません**：

- `App\Problem1\Bad\ConfigManager` → `src/Problem1/Bad/ConfigManager.php`
- `App\Problem1\Good\ConfigManager` → `src/Problem1/Good/ConfigManager.php`
- `App\Problem2\Bad\Calculator` → `src/Problem2/Bad/Calculator.php`
- `Tests\Problem1ConfigManagerTest` → `tests/Problem1ConfigManagerTest.php`

オートロードの更新が必要な場合：

```bash
docker compose exec php composer dump-autoload
```
