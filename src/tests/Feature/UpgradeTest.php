<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UpgradeTest extends TestCase
{
    public function test_existing_rows_survive_upgrade_without_gaining_access_and_seed_is_repeatable(): void
    {
        $migration = require database_path('migrations/2026_12_15_000001_add_staff_access_and_submission_keys.php');
        $migration->down();
        $user = User::factory()->create();
        $contact = Contact::create($this->entry());
        $migration->up();
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertFalse($user->refresh()->is_admin);
        $this->assertNull($contact->refresh()->submission_key);
        $this->assertDatabaseHas('contacts', $this->entry());
        $this->assertDatabaseCount('contacts', 1);
        $this->assertDatabaseCount('categories', 5);
    }

    public function test_cli_creates_only_the_first_admin_and_never_promotes_an_existing_user(): void
    {
        $existing = User::factory()->create();
        $this->artisan('staff:create', ['email' => $existing->email])->assertFailed();
        $this->assertFalse($existing->refresh()->is_admin);

        $password = bin2hex(random_bytes(10));
        $this->artisan('staff:create', ['email' => 'first@example.test'])
            ->expectsQuestion('パスワード（12文字以上・72バイト以内）', $password)
            ->expectsQuestion('パスワード（確認）', $password)
            ->assertSuccessful();
        $staff = User::where('is_admin', true)->sole();
        $this->assertTrue(Hash::check($password, $staff->password));
        $this->artisan('staff:create', ['email' => 'another@example.test'])
            ->expectsOutput('管理者は登録済みです。追加は管理画面のスタッフ登録から行ってください。')
            ->assertFailed();
        $this->assertDatabaseCount('users', 2);
    }
}
