<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\Booking;
use App\Models\ContactMessage;
use App\Models\Review;
use App\Models\TutorDocument;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AdminWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => UserRole::Admin, 'status' => 'active']);
    }

    public function test_overview_and_management_pages_render(): void
    {
        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertOk()->assertSee('Project overview')->assertSee('Needs attention');

        foreach (['admin.mentors.index', 'admin.students', 'admin.requests', 'admin.sessions', 'admin.reviews', 'admin.messages'] as $route) {
            $this->get(route($route))->assertOk()->assertSee('No matching records found');
        }
    }

    public function test_mentor_application_can_be_approved_after_document_review(): void
    {
        Notification::fake();
        $mentor = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active', 'email_verified_at' => now()]);
        $profile = TutorProfile::create([
            'user_id' => $mentor->id, 'slug' => 'test-mentor', 'verification_status' => 'pending',
        ]);
        $document = TutorDocument::create([
            'tutor_profile_id' => $profile->id, 'type' => 'qualification_document',
            'file_path' => 'test/document.pdf', 'status' => 'pending',
        ]);
        TutorDocument::create([
            'tutor_profile_id' => $profile->id, 'type' => 'identity_document',
            'file_path' => 'test/identity.pdf', 'status' => 'approved',
        ]);

        $this->actingAs($this->admin())->get(route('admin.mentors.show', $profile))->assertOk();
        $this->post(route('admin.documents.review', $document), ['status' => 'approved'])->assertSessionHasNoErrors();
        $this->post(route('admin.mentors.decide', $profile), ['decision' => 'approved'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tutor_profiles', ['id' => $profile->id, 'verification_status' => 'approved']);
        $this->assertDatabaseHas('audit_logs', ['action' => 'mentor.application_reviewed']);
    }

    public function test_review_approval_updates_mentor_rating(): void
    {
        $mentor = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active']);
        $profile = TutorProfile::create(['user_id' => $mentor->id, 'slug' => 'review-mentor', 'verification_status' => 'approved']);
        $student = User::factory()->create(['role' => UserRole::Student, 'status' => 'active']);
        $booking = Booking::create([
            'tutor_profile_id' => $profile->id, 'student_id' => $student->id,
            'mode' => 'online', 'status' => 'completed',
        ]);
        $review = Review::create([
            'booking_id' => $booking->id, 'student_id' => $student->id, 'tutor_profile_id' => $profile->id,
            'rating_overall' => 4, 'rating_qualification' => 4, 'rating_expertise' => 4,
            'rating_communication' => 4, 'rating_value' => 4, 'status' => 'pending',
        ]);

        $this->actingAs($this->admin())->post(route('admin.reviews.update', $review), ['status' => 'approved'])
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tutor_profiles', ['id' => $profile->id, 'rating_count' => 1, 'rating_avg' => 4]);
    }

    public function test_contact_submission_and_resolution(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Test Visitor', 'email' => 'visitor@example.test',
            'user_type' => 'Parent', 'topic' => 'Home Tuition Enquiry', 'message' => 'Please share details.',
        ])->assertRedirect(route('contact'))->assertSessionHasNoErrors();

        $message = ContactMessage::firstOrFail();
        $this->actingAs($this->admin())->get(route('admin.messages.show', $message))->assertOk();
        $this->post(route('admin.messages.resolve', $message))->assertSessionHasNoErrors();
        $this->assertDatabaseHas('contact_messages', ['id' => $message->id, 'status' => 'resolved']);
    }

    public function test_new_contact_messages_highlight_admin_pages_until_resolved(): void
    {
        $message = ContactMessage::create([
            'name' => 'Test Visitor', 'phone' => '+919876543210',
            'email' => null, 'message' => 'Callback requested.', 'status' => 'new',
        ]);

        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertOk()->assertSee('You have items to review')->assertSee('New contact messages');
        $this->get(route('admin.students'))->assertOk()->assertSee('You have items to review');
        $this->post(route('admin.messages.resolve', $message))->assertSessionHasNoErrors();
        $this->get(route('admin.dashboard'))->assertOk()->assertDontSee('You have items to review');
    }

    public function test_request_expiry_setting_can_be_updated(): void
    {
        $this->actingAs($this->admin())->get(route('admin.settings'))->assertOk();
        $this->post(route('admin.settings.update'), ['expiry_hours' => 48])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('settings', ['key' => 'request_expiry_hours', 'value' => '48']);
        $this->assertSame(48, \App\Support\RequestExpiry::hours());
    }
}
