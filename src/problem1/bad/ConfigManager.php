<?php

declare(strict_types=1);

namespace App\Bad\Problem1;

// ❌ グローバル変数の濫用：設定をグローバル変数で管理
global $APP_CONFIG;
global $CACHE_DATA;
global $USER_SETTINGS;

$APP_CONFIG = [];
$CACHE_DATA = [];
$USER_SETTINGS = [];

class ConfigManager
{
    // ❌ グローバル変数に直接依存
    // ❌ テストの分離が困難（グローバル状態の汚染）
    public function set(string $key, mixed $value): void
    {
        global $APP_CONFIG, $CACHE_DATA;

        $APP_CONFIG[$key] = $value;
        $CACHE_DATA = []; // キャッシュも暗黙的にクリアする
    }

    public function get(string $key, mixed $default = null): mixed
    {
        global $APP_CONFIG;

        return $APP_CONFIG[$key] ?? $default;
    }

    // ❌ グローバル変数を複数参照しており、関数の動作が予測困難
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

        // ❌ 他の部分への副作用（サイドエフェクト）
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
