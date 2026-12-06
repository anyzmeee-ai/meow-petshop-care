<?php

namespace Tests\Feature;

use Tests\TestCase;

class RegisterTest extends TestCase
{
    public function test_register_page_can_be_rendered(): void
    {
        $response = $this->get(route('register'));

        $response->assertStatus(200);
        $response->assertSee('Daftar Akun Baru', false);
        $response->assertSee('mascot-wrapper', false);
        $response->assertSee('toggle-password-btn', false);
        $response->assertSee('toggle-password-confirm-btn', false);
    }
}
