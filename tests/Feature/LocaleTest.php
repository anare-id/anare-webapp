<?php

declare(strict_types=1);

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

final class LocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_visitors_start_in_indonesian_even_with_an_english_browser(): void
    {
        $this->withHeader('Accept-Language', 'en-US,en;q=0.9')->get('/')
            ->assertOk()->assertSee('lang="id"', false);
    }

    public function test_switching_to_english_is_remembered_and_can_be_switched_back(): void
    {
        $this->post('/language/en', ['return_to' => '/'])
            ->assertRedirect('/')->assertSessionHas('locale', 'en')->assertCookie('site_locale', 'en');
        $this->get('/')->assertOk()->assertSee('lang="en"', false);

        $this->post('/language/id', ['return_to' => '/'])->assertSessionHas('locale', 'id');
        $this->get('/')->assertOk()->assertSee('lang="id"', false);
    }

    public function test_saved_language_cookie_is_respected(): void
    {
        $this->withCookie('site_locale', 'en')->get('/')
            ->assertOk()->assertSee('lang="en"', false);
    }
}
