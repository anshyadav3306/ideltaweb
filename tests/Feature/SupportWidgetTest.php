<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupportWidgetTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_support_and_guide(): void
    {
        $this->get(route('home'))->assertOk()
            ->assertSee('Having trouble?')
            ->assertSee('iDelta Guide')
            ->assertSee(route('support.callback'));
    }

    public function test_callback_is_saved_for_admins(): void
    {
        $this->from(route('home'))->post(route('support.callback'), [
            'callback_name' => 'Test Visitor',
            'callback_phone' => '+919876543210',
        ])->assertRedirect(route('home'))->assertSessionHas('callback_status');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Test Visitor', 'phone' => '+919876543210', 'email' => null, 'status' => 'new',
        ]);
    }

    public function test_invalid_callback_returns_to_widget(): void
    {
        $this->from(route('home'))->post(route('support.callback'), [
            'callback_name' => '', 'callback_phone' => 'invalid',
        ])->assertRedirect(route('home'))->assertSessionHasErrors(['callback_name', 'callback_phone'], null, 'callback');

        $this->assertDatabaseCount('contact_messages', 0);
    }
}
