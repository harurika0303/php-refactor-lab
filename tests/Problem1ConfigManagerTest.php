<?php

declare(strict_types=1);

namespace Tests;

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;

class Problem1ConfigManagerTest extends TestCase
{
    #[DataProvider('versionProvider')]
    public function test_set_and_get(string $namespace): void
    {
        $class = $namespace . 'Problem1\\ConfigManager';
        $manager = new $class();

        $manager->set('app_name', 'TestApp');

        $this->assertEquals('TestApp', $manager->get('app_name'));
    }

    #[DataProvider('versionProvider')]
    public function test_get_with_default_value(string $namespace): void
    {
        $class = $namespace . 'Problem1\\ConfigManager';
        $manager = new $class();

        $this->assertEquals('default_value', $manager->get('nonexistent', 'default_value'));
    }

    #[DataProvider('versionProvider')]
    public function test_load_defaults(string $namespace): void
    {
        $class = $namespace . 'Problem1\\ConfigManager';
        $manager = new $class();

        $manager->loadDefaults();

        $this->assertEquals('MyApp', $manager->get('app_name'));
        $this->assertEquals('1.0.0', $manager->get('app_version'));
        $this->assertFalse($manager->get('debug_mode'));
    }

    #[DataProvider('versionProvider')]
    public function test_get_database_with_defaults(string $namespace): void
    {
        $class = $namespace . 'Problem1\\ConfigManager';
        $manager = new $class();

        $db = $manager->getDatabase();

        $this->assertEquals('localhost', $db['host']);
        $this->assertEquals(5432, $db['port']);
        $this->assertEquals('root', $db['user']);
        $this->assertEquals('', $db['password']);
    }

    #[DataProvider('versionProvider')]
    public function test_set_database(string $namespace): void
    {
        $class = $namespace . 'Problem1\\ConfigManager';
        $manager = new $class();

        $manager->setDatabase('postgres.example.com', 5432, 'refactor_user', 'password123');

        $db = $manager->getDatabase();

        $this->assertEquals('postgres.example.com', $db['host']);
        $this->assertEquals('refactor_user', $db['user']);
        $this->assertEquals('password123', $db['password']);
    }

    #[DataProvider('versionProvider')]
    public function test_reset(string $namespace): void
    {
        $class = $namespace . 'Problem1\\ConfigManager';
        $manager = new $class();

        $manager->set('key1', 'value1');
        $manager->set('key2', 'value2');

        $manager->reset();

        $this->assertNull($manager->get('key1'));
        $this->assertNull($manager->get('key2'));
    }

    public static function versionProvider(): array
    {
        return [
            'bad version' => ['App\\Bad\\'],
            // 'good version' => ['App\\Good\\'], // TODO: good/ を実装したら有効化
        ];
    }
}
