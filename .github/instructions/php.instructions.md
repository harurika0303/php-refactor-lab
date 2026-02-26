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

クソコード（bad/）には、リファクタリング対象のアンチパターンを示すコメントを明記する：

```php
// ❌ 【アンチパターン】グローバル変数の使用
// グローバル状態に依存しており、テストが困難で副作用がある
global $config;

// ❌ 【アンチパターン】長いメソッド（God Method）
// 複数の責任を持つメソッドで、保守性が低く変更に脆い
public function processOrder() { ... }
```

### コメント方針（改善版）

改善版（good/）には、改善のポイントをコメントで示す：

```php
// ✅ 【改善】依存性注入でグローバル状態を排除
// テストが容易で、副作用がない依存性注入パターン
public function __construct(ConfigInterface $config) { ... }

// ✅ 【改善】責任を分離したメソッド
// 単一責任の原則に従い、変更に強い設計
public function validateOrder() { ... }
public function calculateTotal() { ... }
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
