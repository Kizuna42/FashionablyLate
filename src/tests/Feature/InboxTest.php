<?php

namespace Tests\Feature;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InboxTest extends TestCase
{
    public function test_guest_and_normal_user_cannot_access_any_staff_endpoint(): void
    {
        $contact = Contact::create($this->entry());
        $paths = ['/admin', '/admin/search', '/admin/export', '/admin/contacts/'.$contact->id, '/register'];
        foreach ($paths as $path) {
            $this->get($path)->assertRedirect('/login');
        }
        $user = User::factory()->create();
        $this->actingAs($user);
        foreach ($paths as $path) {
            $this->get($path)->assertForbidden();
        }
    }

    public function test_no_public_registration_or_default_admin(): void
    {
        $this->post('/register', ['is_admin' => true])->assertRedirect('/login');
        $this->get('/register')->assertRedirect('/login');
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_requires_staff_reauthentication_and_does_not_upgrade_existing_users(): void
    {
        $current = bin2hex(random_bytes(10));
        $this->actingAs(User::factory()->create(['is_admin' => true, 'password' => Hash::make($current)]));
        $password = bin2hex(random_bytes(12));
        $data = ['name' => '受付', 'email' => 'staff@example.test', 'password' => $password, 'password_confirmation' => $password];
        $this->get('/register')->assertOk();
        $this->post('/register', $data)->assertSessionHasErrors('current_password');
        $this->assertDatabaseCount('users', 1);
        $this->post('/register', $data + ['current_password' => $current])->assertRedirect('/admin');
        $this->assertDatabaseHas('users', ['email' => $data['email'], 'is_admin' => true]);

        $existing = User::factory()->create();
        $data['email'] = $existing->email;
        $this->post('/register', $data + ['current_password' => $current])->assertSessionHasErrors('email');
        $this->assertFalse($existing->refresh()->is_admin);
    }

    public function test_login_requires_admin_and_logout_invalidates_session(): void
    {
        $password = bin2hex(random_bytes(12));
        $user = User::factory()->create(['password' => Hash::make($password)]);
        $credentials = ['email' => $user->email, 'password' => $password];
        $this->post('/login', $credentials)->assertSessionHasErrors('email');
        $this->assertGuest();
        $user->is_admin = true;
        $user->save();
        $this->post('/login', $credentials)->assertRedirect('/admin');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_search_pagination_and_export_keep_the_same_filters(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        for ($i = 1; $i <= 8; $i++) {
            Contact::create(array_replace($this->entry(), ['email' => "item$i@example.test"]));
        }
        Contact::create(array_replace($this->entry(), ['gender' => 1, 'email' => 'other@example.test']));
        $filters = ['search' => '試験 一号', 'category' => 1, 'gender' => 3, 'date' => now()->toDateString()];
        $this->get(route('admin.search', $filters))->assertOk()->assertSee('item8@')->assertDontSee('item1@');
        $this->get(route('admin.search', $filters + ['page' => 2]))->assertOk()->assertSee('item1@')->assertDontSee('item8@');
        $csv = $this->get(route('admin.export', $filters))->assertOk()->streamedContent();
        $this->assertSame(8, substr_count($csv, '@example.test'));
        $this->assertStringNotContainsString('other@', $csv);
    }

    public function test_search_terms_stay_out_of_urls_and_expired_searches_never_export_everything(): void
    {
        $this->post('/admin/search', ['search' => 'demo@'])->assertRedirect('/login');
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $entry = Contact::create($this->entry());
        Contact::create(array_replace($this->entry(), ['email' => 'other@example.test']));
        $result = $this->post('/admin/search', ['search' => 'demo@'])->assertRedirect();
        $url = $result->headers->get('Location');
        $this->assertStringNotContainsString('demo', $url);
        parse_str(parse_url($url, PHP_URL_QUERY), $params);
        $this->assertSame(['ref'], array_keys($params));
        $this->post('/admin/search', ['search' => 'other'])->assertRedirect();
        for ($i = 0; $i < 10; ++$i) {
            $this->get('/admin/search?search=other')->assertOk();
        }
        $this->post('/admin/search', ['search' => 'demo@'])->assertRedirect($url);
        $page = $this->get($url)->assertOk()->assertSee('試験 一号')->assertDontSee('other@example.test');
        $page->assertSee(route('admin.export', $params), false);
        $page->assertSee(route('admin.show', ['contact' => $entry, 'page' => 1] + $params));
        $this->assertDoesNotMatchRegularExpression('/href="[^"]*demo/i', $page->getContent());
        $this->get(route('admin.show', ['contact' => $entry] + $params))
            ->assertOk()->assertSee('試験 一号')->assertSee(route('admin.search', $params), false);
        $csv = $this->get(route('admin.export', $params))->assertOk()->streamedContent();
        $this->assertStringContainsString('demo@example.test', $csv);
        $this->assertStringNotContainsString('other@example.test', $csv);
        $this->get('/admin/export?ref=missing')->assertRedirect('/admin')->assertSessionHasErrors('ref');
        for ($i = 0; $i < 10; ++$i) {
            $this->post('/admin/search', ['search' => "next$i"])->assertRedirect();
        }
        $this->get(route('admin.export', $params))->assertRedirect('/admin')->assertSessionHasErrors('ref');
    }

    public function test_export_keeps_each_record_once_if_mail_arrives_between_batches(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $base = $this->entry();
        for ($i = 1; $i <= 251; $i++) {
            Contact::create(array_replace($base, ['email' => "entry$i@example.test"]));
        }
        $inserted = false;
        DB::listen(function ($query) use (&$inserted, $base) {
            if (!$inserted && str_contains($query->sql, 'from "contacts"') &&
                    str_contains($query->sql, 'limit 250')) {
                $inserted = true;
                Contact::create(array_replace($base, ['email' => 'new@example.test']));
            }
        });
        $csv = $this->get('/admin/export')->assertOk()->streamedContent();
        $this->assertTrue($inserted);
        $this->assertStringNotContainsString('new@example.test', $csv);
        preg_match_all('/entry\d+@example.test/', $csv, $emails);
        $this->assertSame(array_map(fn ($n) => "entry$n@example.test", range(251, 1)), $emails[0]);
    }

    public function test_detail_escapes_markup_and_csv_protects_formula_like_cells(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        $contact = Contact::create(array_replace($this->entry(), [
            'building' => '  =1+2', 'detail' => "<b>商品</b>,\n2行目",
        ]));
        $this->get('/admin/contacts/'.$contact->id)->assertOk()->assertSee('<b>商品</b>')->assertDontSee('<b>商品</b>', false);
        $csv = $this->get('/admin/export')->assertOk()->streamedContent();
        $this->assertStringStartsWith("\xEF\xBB\xBF", $csv);
        $this->assertStringContainsString("'  =1+2", $csv);
        $this->assertStringContainsString("\"<b>商品</b>,\n2行目\"", $csv);
    }

    public function test_public_form_attempts_do_not_consume_the_login_limit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->from('/')->post('/confirm', [])->assertRedirect('/');
        }
        $this->from('/login')->post('/login', [])->assertSessionHasErrors('email');
        for ($i = 0; $i < 4; $i++) {
            $this->post('/login', [])->assertSessionHasErrors('email');
        }
        $this->post('/login', [])->assertTooManyRequests();
    }

    public function test_unmatched_search_is_empty_and_invalid_filters_are_rejected(): void
    {
        $this->actingAs(User::factory()->create(['is_admin' => true]));
        Contact::create($this->entry());
        $this->get(route('admin.search', ['search' => '%']))->assertOk()
            ->assertSee('該当するお問い合わせはありません')->assertDontSee('demo@example.test');
        $this->get('/admin/export?gender=999&date=invalid')->assertRedirect('/admin')
            ->assertSessionHasErrors(['date', 'gender']);
    }
}
