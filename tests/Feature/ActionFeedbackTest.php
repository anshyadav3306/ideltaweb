<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActionFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_submission_shows_confirmed_feedback_after_redirect(): void
    {
        $this->followingRedirects()->post(route('contact.store'), [
            'name' => 'Test Visitor', 'email' => 'visitor@example.test',
            'user_type' => 'Parent', 'topic' => 'Other', 'message' => 'Please contact me.',
        ])->assertOk()->assertSee('Your message has been sent.');
    }

    public function test_login_shows_confirmed_feedback_on_dashboard(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student, 'status' => 'active']);

        $this->followingRedirects()->post(route('login'), [
            'email' => $student->email, 'password' => 'password',
        ])->assertOk()->assertSee('Signed in successfully.');
    }

    public function test_invalid_submission_shows_validation_feedback(): void
    {
        $this->followingRedirects()->from(route('contact'))->post(route('contact.store'), [])
            ->assertOk()->assertSee('Please check the highlighted fields and try again.');
    }
}
