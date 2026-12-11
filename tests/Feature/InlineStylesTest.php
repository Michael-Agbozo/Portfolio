<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InlineStylesTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_carry_their_styles_inline(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('<style>@font-face', $html);
        $this->assertDoesNotMatchRegularExpression('#<link[^>]+rel="stylesheet"[^>]+emerald#', $html);
    }

    public function test_login_page_carries_its_styles_inline(): void
    {
        $this->get('/login')->assertOk()->assertSee('<style>@font-face', false);
    }
}
