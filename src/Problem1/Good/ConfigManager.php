<?php

declare(strict_types=1);

namespace App\Problem1\Good;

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
