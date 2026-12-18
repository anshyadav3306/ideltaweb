<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Enquiry;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class MentorDashboardTest extends TestCase
{
    use RefreshDatabase;

    private function mentor(): User
    {
        $mentor = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active']);
        TutorProfile::create(['user_id' => $mentor->id, 'slug' => 'mentor-'.$mentor->id, 'verification_status' => 'approved']);

        return $mentor;
    }

    public function test_empty_workspace_and_navigation_render(): void
    {
        $mentor = $this->mentor();
        $this->actingAs($mentor)->get(route('tutor.dashboard'))
            ->assertOk()->assertSee('No requests to show yet')->assertSee('No sessions to show yet');
        $this->get(route('tutor.requests.index'))->assertOk();
        $this->get(route('tutor.sessions'))->assertOk();
        $this->get(route('tutor.profile'))->assertOk();
    }

    public function test_accepting_an_online_request_creates_a_session(): void
    {
        Notification::fake();
        $mentor = $this->mentor();
        $student = User::factory()->create(['role' => UserRole::Student, 'status' => 'active']);
        $enquiry = Enquiry::create([
            'type' => 'doubt', 'student_id' => $student->id,
            'tutor_profile_id' => $mentor->tutorProfile->id,
            'preferred_mode' => 'online', 'status' => 'awaiting_tutor',
            'expires_at' => now()->addDay(),
        ]);

        $this->actingAs($mentor)->get(route('tutor.dashboard'))->assertOk()->assertSee($student->name);
        $this->post(route('tutor.requests.accept', $enquiry), [
            'starts_at' => now()->addDay()->format('Y-m-d\TH:i'),
            'meeting_link' => 'https://example.test/session',
        ])->assertRedirect(route('tutor.requests.show', $enquiry))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'accepted']);
        $this->assertDatabaseHas('bookings', ['enquiry_id' => $enquiry->id, 'status' => 'scheduled']);
        $this->get(route('tutor.sessions'))->assertOk()->assertSee($student->name);
    }

    public function test_availability_can_be_toggled(): void
    {
        $mentor = $this->mentor();
        $this->actingAs($mentor)->post(route('tutor.availability'), ['available' => 1])->assertSessionHasNoErrors();
        $this->assertTrue($mentor->tutorProfile->fresh()->available_today);
        $this->post(route('tutor.availability'), ['available' => 0])->assertSessionHasNoErrors();
        $this->assertFalse($mentor->tutorProfile->fresh()->available_today);
    }
}
