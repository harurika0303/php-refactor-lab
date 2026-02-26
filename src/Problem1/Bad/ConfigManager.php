<?php

declare(strict_types=1);

namespace App\Problem1\Bad;

/**
 * Problem1: グローバル変数の濫用
 *
 * ## 問題点（アンチパターン）
 * 
 * ❌ グローバル変数で設定を管理している
 *    - $APP_CONFIG, $CACHE_DATA, $USER_SETTINGS をグローバル変数として使用
 *    - 複数のインスタンス間で状態が共有される
 *    - テストの分離が困難（グローバル状態の汚染）
 *
 * ❌ 予測不可能な動作
 *    - 異なるインスタンスで set() を呼ぶと、互いに影響し合う
 *    - 複数のグローバル変数を参照しており、動作が追いにくい
 *
 * ❌ 副作用（サイドエフェクト）が暗黙的
 *    - setDatabase() が CACHE_DATA をクリアしているが、外から見えない
 *    - set() も CACHE_DATA を操作しており、責任が不明確
 *
 * ## 期待される挙動
 * 
 * - set(key, value): 指定したキーに値を設定する
 * - get(key, default): 指定したキーの値を取得する。存在しない場合はデフォルト値を返す
 * - loadDefaults(): アプリケーションのデフォルト設定を読み込む
 *   - app_name: 'MyApp'
 *   - app_version: '1.0.0'
 *   - debug_mode: false
 *   - ユーザー設定（theme: 'light', language: 'ja'）も設定される
 * - getDatabase(): データベース設定を配列で返す（host, port, user, password）
 *   - 未設定の場合はデフォルト値（localhost, 5432, root, ''）を返す
 * - setDatabase(host, port, user, password): データベース設定を一括で設定する
 * - reset(): 全ての設定をクリアする
 *
 * ## 実装内容
 * 
 * - グローバル変数で設定値、キャッシュ、ユーザー設定を管理
 * - 各メソッドで global キーワードを使用してグローバル変数にアクセス
 * - 設定の取得・設定、デフォルト値のロード、データベース設定の管理機能
 */

global $APP_CONFIG;
global $CACHE_DATA;
global $USER_SETTINGS;

$APP_CONFIG = [];
$CACHE_DATA = [];
$USER_SETTINGS = [];

class ConfigManager
{
    public function set(string $key, mixed $value): void
    {
        global $APP_CONFIG, $CACHE_DATA;

        $APP_CONFIG[$key] = $value;
        $CACHE_DATA = [];
    }

    public function get(string $key, mixed $default = null): mixed
    {
        global $APP_CONFIG;

        return $APP_CONFIG[$key] ?? $default;
    }

    public function loadDefaults(): void
    {
        global $APP_CONFIG, $USER_SETTINGS;

        $APP_CONFIG['app_name'] = 'MyApp';
        $APP_CONFIG['app_version'] = '1.0.0';
        $APP_CONFIG['debug_mode'] = false;

        $USER_SETTINGS['theme'] = 'light';
        $USER_SETTINGS['language'] = 'ja';
    }

    public function getDatabase(): array
    {
        global $APP_CONFIG;

        return [
            'host' => $APP_CONFIG['db_host'] ?? 'localhost',
            'port' => $APP_CONFIG['db_port'] ?? 5432,
            'user' => $APP_CONFIG['db_user'] ?? 'root',
            'password' => $APP_CONFIG['db_password'] ?? '',
        ];
    }

    public function setDatabase(string $host, int $port, string $user, string $password): void
    {
        global $APP_CONFIG, $CACHE_DATA;

        $APP_CONFIG['db_host'] = $host;
        $APP_CONFIG['db_port'] = $port;
        $APP_CONFIG['db_user'] = $user;
        $APP_CONFIG['db_password'] = $password;

        $CACHE_DATA = [];
    }

    public function reset(): void
    {
        global $APP_CONFIG, $CACHE_DATA, $USER_SETTINGS;

        $APP_CONFIG = [];
        $CACHE_DATA = [];
        $USER_SETTINGS = [];
    }
}
