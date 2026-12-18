<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PanelAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
    }

    public function test_student_can_register_and_is_sent_to_student_dashboard_after_login(): void
    {
        $this->post(route('register.student.store'), [
            'name' => 'Test Student', 'email' => 'student@example.test', 'phone' => '9876543210',
            'date_of_birth' => now()->subYears(20)->toDateString(),
            'password' => 'secure-password-123', 'password_confirmation' => 'secure-password-123',
        ])->assertRedirect(route('verification.notice'));

        $student = User::where('email', 'student@example.test')->firstOrFail();
        $this->assertSame(UserRole::Student, $student->role);
        $this->assertDatabaseHas('student_profiles', ['user_id' => $student->id, 'consent_at' => null]);

        $this->post(route('logout'));
        $this->post(route('login'), ['email' => $student->email, 'password' => 'secure-password-123'])
            ->assertRedirect(route('student.dashboard'));
    }

    public function test_mentor_can_register_and_is_sent_to_tutor_dashboard_after_login(): void
    {
        $this->post(route('register.mentor.store'), [
            'name' => 'Test Mentor', 'email' => 'mentor@example.test', 'phone' => '9876543211',
            'password' => 'secure-password-123', 'password_confirmation' => 'secure-password-123',
        ])->assertRedirect(route('verification.notice'));

        $mentor = User::where('email', 'mentor@example.test')->firstOrFail();
        $this->assertSame(UserRole::Tutor, $mentor->role);
        $this->assertDatabaseHas('tutor_profiles', ['user_id' => $mentor->id]);

        $this->post(route('logout'));
        $this->post(route('login'), ['email' => $mentor->email, 'password' => 'secure-password-123'])
            ->assertRedirect(route('tutor.dashboard'));
    }

    public function test_admin_and_staff_login_to_admin_panel(): void
    {
        foreach ([UserRole::Admin, UserRole::Staff] as $role) {
            $user = User::factory()->create(['role' => $role, 'status' => 'active', 'email' => $role->value.'@example.test']);
            $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
                ->assertRedirect(route('admin.dashboard'));
            $this->post(route('logout'));
        }
    }

    public function test_wrong_role_cannot_open_another_panel(): void
    {
        $student = User::factory()->create(['role' => UserRole::Student, 'status' => 'active']);
        $this->actingAs($student)->get(route('tutor.dashboard'))->assertForbidden();
        $this->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_each_panel_dashboard_and_notifications_page_render(): void
    {
        foreach ([
            [UserRole::Student, 'student.dashboard', 'Student dashboard'],
            [UserRole::Tutor, 'tutor.dashboard', 'Mentor dashboard'],
            [UserRole::Admin, 'admin.dashboard', 'Admin dashboard'],
        ] as [$role, $route, $title]) {
            $user = User::factory()->create(['role' => $role, 'status' => 'active']);
            $this->actingAs($user)->get(route($route))->assertOk()->assertSee($title);
            $this->get(route('notifications.index'))->assertOk()->assertSee('No notifications yet');
        }
    }

    public function test_public_views_render_without_unapproved_profiles_or_empty_count_strip(): void
    {
        $this->get(route('home'))->assertOk()->assertDontSee('Sessions Completed');
        $this->get(route('tutors'))->assertOk()->assertSee('Tutor Profiles Are Being Verified');
        $this->get(route('home-tuition'))->assertOk()->assertSee('Home Tutors Onboarding Soon');
        $this->get(route('live-doubts'))->assertOk()->assertSee('Doubt-Help Tutors Are Onboarding');
    }

    public function test_suspended_user_cannot_log_in(): void
    {
        $user = User::factory()->create(['role' => UserRole::Student, 'status' => 'suspended']);

        $this->post(route('login'), ['email' => $user->email, 'password' => 'password'])
            ->assertSessionHasErrors(['email' => 'This account is currently unavailable. Please contact support for help.']);

        $this->assertGuest();
    }

    public function test_student_under_18_must_provide_parent_consent_and_consent_is_recorded(): void
    {
        $payload = [
            'name' => 'Young Student', 'email' => 'young@example.test', 'phone' => '9876543212',
            'date_of_birth' => now()->subYears(16)->toDateString(),
            'password' => 'secure-password-123', 'password_confirmation' => 'secure-password-123',
        ];

        $this->from(route('register.student'))->post(route('register.student.store'), $payload)
            ->assertSessionHasErrors(['parent_name', 'parent_phone', 'parent_consent']);
        $this->assertDatabaseMissing('users', ['email' => 'young@example.test']);

        $this->post(route('register.student.store'), $payload + [
            'parent_name' => 'Parent Name', 'parent_phone' => '9876543213', 'parent_consent' => 'yes',
        ])->assertRedirect(route('verification.notice'));

        $student = User::where('email', 'young@example.test')->firstOrFail();
        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $student->id,
            'parent_name' => 'Parent Name',
            'parent_phone' => '9876543213',
        ]);
        $this->assertNotNull($student->studentProfile->consent_at);
    }

    public function test_registration_does_not_allow_a_user_to_choose_role_or_status(): void
    {
        $this->post(route('register.mentor.store'), [
            'name' => 'Test Mentor', 'email' => 'tamper@example.test', 'phone' => '9876543214',
            'password' => 'secure-password-123', 'password_confirmation' => 'secure-password-123',
            'role' => 'admin', 'status' => 'active',
        ])->assertSessionHasErrors(['role', 'status']);

        $this->assertDatabaseMissing('users', ['email' => 'tamper@example.test']);
    }
}
