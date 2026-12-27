<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebEntryTest extends TestCase
{
    public function test_root_displays_the_public_home_page(): void
    {
        $this->withoutVite()->get('/')
            ->assertOk()
            ->assertViewHas('page', fn ($page) => $page['component'] === 'Web/home');
    }

    public function test_guest_can_follow_the_app_redirect_to_login(): void
    {
        $this->withoutVite()->get('/app')->assertRedirect('/auth/entrar');
        $this->get('/auth/entrar')
            ->assertOk()
            ->assertViewHas('page', fn ($page) => $page['component'] === 'Auth/entrar');
    }
}
