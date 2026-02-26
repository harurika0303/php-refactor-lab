---
applyTo: "tests/**/*.php"
---

# PHPUnit Test Instructions - テスト実装ガイド

## テストコード実装の基本方針

PHPUnitのテストコードは、**正確性と厳密性を最優先**に実装されます。

PHPのソースコードがクソコードであっても、テストコードは完璧でなければなりません。

## テストコード実装の原則

### 正確性の重視

- すべてのテストケースが明確で、検証対象が一目瞭然である
- エッジケースやエラーケースを網羅的にカバーする
- 予期しない動作を防ぐための厳密なアサーションを使用する
- テストコード自体にバグやアンチパターンが含まれないようにする

### PHPコード都合による設計変更

- テストの正確性が確保できない場合は、PHPコードの規模を縮小することを許容する
- テストが複雑になりすぎる場合は、PHPコードを分割・簡略化する
- テストの品質 > PHPコードの複雑さ

## テスト対象の設計

### リファクタ前後の両方をテストする

各テストセットは、以下の両方で実行可能である必要があります：

- `bad/` 内のクソコード
- `good/` 内のリファクタリング後のコード

### テスト構成例

PHPUnit の **DataProvider** パターンを使用して、一つのテストメソッドで両バージョンをテストします：

```php
namespace Tests\Problem1;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class CalculatorTest extends TestCase
{
    #[DataProvider('versionProvider')]
    public function test_calculation(string $namespace)
    {
        $class = $namespace . 'Calculator';
        $calculator = new $class();

        // 期待される動作をテスト（両バージョンで実行）
        $this->assertEquals(5, $calculator->add(2, 3));
        $this->assertEquals(-1, $calculator->subtract(2, 3));
    }

    public static function versionProvider(): array
    {
        return [
            'bad version' => ['App\\Problem1\\Bad\\'],
            'good version' => ['App\\Problem1\\Good\\'],
        ];
    }
}
```

### 利点

- テストロジックを **１度だけ記述**
- bad/ と good/ が **自動的に両方テストされる**
- テスト結果に `bad version` `good version` と **明確に表示**
- DRY 原則に従い、保守性が高い

## ディレクトリ構造

```
tests/
├── Problem1CalculatorTest.php    # problem1 のテスト
├── Problem2UserServiceTest.php   # problem2 のテスト
└── ...
```

## テストケースの設計

### 必須テストケース

1. **正常系テスト** - 期待通りの動作が実行されること
2. **異常系テスト** - エラーハンドリングが正しく機能すること
3. **境界値テスト** - 入力値の境界で正しく動作すること
4. **エッジケーステスト** - 想定外の入力に対する動作を検証

## テスト実装フロー

1. PHPコードが実装され、動作確認を取得
2. テストコードを正確に設計・実装
3. クソコード (`bad/`) でテストが成功することを確認
4. リファクタリング後のコード (`good/`) でもテストが成功することを確認

## PHPUnit設定

- `phpunit.xml` でテストパスと自動ロード設定を指定
- テストコードはクラスベース、名前空間を適切に分離
- アサーション方法は PHPUnit の推奨スタイルに統一

## コード品質メトリクス

テストコードは以下の品質基準を満たすこと：

- コードカバレッジ: 100% を目指す（実装したメソッド・制御フローすべて）
- テスト失敗時のメッセージが明確であること
- テストコードの可読性が高い（自明な機能テストであること）
- テスト実行速度が実用的なレベルであること（通常は秒単位以下）

## エラーハンドリング・例外処理のテスト方法

### 予期された例外のテスト

例外が正しく発生することを検証する：

```php
/**
 * @test
 * @throws InvalidArgumentException
 */
public function それは例外を投げるべき()
{
    $this->expectException(InvalidArgumentException::class);
    $this->expectExceptionMessage('Invalid input');

    $calculator = new Calculator();
    $calculator->divide(10, 0); // 0除算で例外が発生
}
```

### エラーメッセージの検証

```php
public function エラーメッセージが正確であること()
{
    try {
        throw new InvalidArgumentException('Expected error');
    } catch (InvalidArgumentException $e) {
        $this->assertStringContainsString('Error', $e->getMessage());
    }
}
```

### 例外が発生しないケース

classic な assert で例外発生なしを確認：

```php
public function 正常な入力では例外が発生しないこと()
{
    $this->expectNotToPerformAssertions(); // または単に実行に成功することを確認

    try {
        $calculator = new Calculator();
        $result = $calculator->divide(10, 2);
        $this->assertEquals(5, $result);
    } catch (Exception $e) {
        $this->fail('Unexpected exception: ' . $e->getMessage());
    }
}
```

## データベーステストの具体例

### テスト用トランザクション管理

```php
use Illuminate\Foundation\Testing\DatabaseTransactions;
// または PHPUnit 標準でトランザクションを使用

class UserRepositoryTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        // テスト前にロールバック可能なトランザクションを開始
        DB::beginTransaction();
    }

    protected function tearDown(): void
    {
        // テスト後にロールバックして状態をリセット
        DB::rollBack();
        parent::tearDown();
    }
}
```

### データセットアップと検証の例

```php
public function ユーザーが正しく保存されること()
{
    // Arrange: テストデータをセットアップ
    $userData = [
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ];

    // Act: 対象メソッドを実行
    $repository = new UserRepository();
    $user = $repository->create($userData);

    // Assert: データベースに正しく保存されたことを検証
    $this->assertDatabaseHas('users', [
        'name' => 'John Doe',
        'email' => 'john@example.com',
    ]);

    // 返却されたオブジェクトも検証
    $this->assertEquals('John Doe', $user->name);
}
```

### 外部キー制約のテスト

```php
public function 外部キー制約違反が検出されること()
{
    $this->expectException(QueryException::class);

    // 存在しない user_id で order を作成しようとする
    DB::table('orders')->insert([
        'user_id' => 9999, // 存在しないユーザーID
        'total_amount' => 100.00,
    ]);
}
```
