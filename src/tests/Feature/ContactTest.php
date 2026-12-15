<?php

namespace Tests\Feature;

use App\Models\Category;
use Tests\TestCase;

class ContactTest extends TestCase
{
    public function test_contact_page_shows_seeded_categories_without_asset_build(): void
    {
        $this->get('/')->assertOk()->assertSee('商品のお届けについて');
    }

    public function test_invalid_input_rejects_the_entire_submission_in_japanese(): void
    {
        $input = array_replace($this->entry(), [
            'email' => 'invalid', 'gender' => '4', 'tel' => '09X-111-1111',
            'category_id' => 9999, 'detail' => str_repeat('あ', 121),
        ]);
        $this->from('/')->post('/confirm', $input)->assertRedirect('/')
            ->assertSessionHasErrors(['email', 'gender', 'tel', 'category_id', 'detail']);
        $this->get('/')->assertSee('120文字以内')->assertSee('試験');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_common_phone_separators_are_accepted_without_changing_the_number(): void
    {
        foreach (['０９０ー１２３４―５６７８', '090‐1234−5678', '090　1234-5678'] as $tel) {
            $this->post('/confirm', array_replace($this->entry(), ['tel' => $tel]))
                ->assertOk()->assertSessionHas('draft.data.tel', '09012345678');
        }
    }

    public function test_store_requires_a_valid_draft(): void
    {
        $this->post('/store', $this->entry())->assertRedirect('/');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_edit_replaces_the_draft_and_rejects_stale_confirmation(): void
    {
        $this->post('/confirm', $this->entry())->assertOk()
            ->assertSee('商品のお届けについて')->assertDontSee('email=');
        $old = session('draft.token');
        $this->get('/fix')->assertOk()->assertSee('demo@example.test');
        $this->post('/confirm', array_replace($this->entry(), ['detail' => '変更後']))->assertSee('変更後');
        $this->post('/store', ['confirmation' => $old])->assertRedirect('/');
        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_only_confirmed_data_is_saved_once_even_with_repeated_requests(): void
    {
        $entry = array_replace($this->entry(), ['tel' => '０９０-１２３４-５６７８']);
        $this->post('/confirm', $entry)->assertOk();
        $draft = session('draft');
        $payload = ['confirmation' => $draft['token'], 'detail' => '未確認の変更'];
        $this->post('/store', $payload)->assertRedirect('/thanks')->assertSessionMissing('draft');
        $this->get('/thanks')->assertOk()->assertSee('ありがとうございます');
        $this->post('/store', $payload)->assertRedirect('/');
        $this->withSession(['draft' => $draft])->post('/store', $payload);
        $this->assertDatabaseCount('contacts', 1);
        $this->assertDatabaseHas('contacts', $this->entry());
    }

    public function test_category_removed_after_confirmation_cannot_be_saved(): void
    {
        $this->post('/confirm', $this->entry())->assertOk();
        Category::query()->firstOrFail()->delete();
        $this->post('/store', ['confirmation' => session('draft.token')])->assertRedirect('/');
        $this->assertDatabaseCount('contacts', 0);
    }
}
