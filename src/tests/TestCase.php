<?php

namespace Tests;

use App\Models\Category;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        if (config('database.default') !== 'sqlite' ||
            config('database.connections.sqlite.database') !== ':memory:' ||
            config('database.connections.sqlite.url')) {
            throw new \RuntimeException('Tests require isolated in-memory SQLite.');
        }
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);
    }

    protected function entry(): array
    {
        return [
            'last_name' => '試験', 'first_name' => '一号', 'gender' => '3',
            'email' => 'demo@example.test', 'tel' => '09012345678',
            'address' => 'サンプル区 1-2', 'building' => null,
            'category_id' => Category::firstOrFail()->id, 'detail' => '在庫について',
        ];
    }
}
