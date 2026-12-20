<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\TutorProfile;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\UploadedFile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use App\Enums\UserRole;
use Carbon\Carbon;
use Tests\TestCase;

class StudentPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $student;
    private TutorProfile $mentor;
    private int $subjectId;
    private int $classId;
    private int $boardId;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->student = User::factory()->create([
            'role' => UserRole::Student, 'status' => 'active', 'email_verified_at' => now(),
        ]);
        $this->student->studentProfile()->create(['date_of_birth' => now()->subYears(20)->toDateString()]);

        $this->classId = (int) \DB::table('class_levels')->insertGetId([
            'name' => 'Class Test', 'slug' => 'class-test', 'group' => 'school', 'has_streams' => false, 'sort' => 1,
        ]);
        $this->subjectId = (int) \DB::table('subjects')->insertGetId([
            'name' => 'Subject Test', 'slug' => 'subject-test', 'group' => 'school', 'sort' => 1,
        ]);
        $this->boardId = (int) \DB::table('boards')->where('name', 'CBSE')->value('id');
        \DB::table('subject_class')->insert(['subject_id' => $this->subjectId, 'class_level_id' => $this->classId, 'board_id' => $this->boardId]);
        $mentorUser = User::factory()->create([
            'role' => UserRole::Tutor, 'status' => 'active', 'email_verified_at' => now(), 'email' => 'mentor-panel@example.test',
        ]);
        $this->mentor = TutorProfile::create(['user_id' => $mentorUser->id, 'slug' => 'mentor-panel', 'verification_status' => 'approved']);
        $this->mentor->subjects()->attach($this->subjectId, ['class_level_id' => $this->classId, 'board_id' => $this->boardId]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_student_panel_pages_render_and_foreign_request_is_forbidden(): void
    {
        $this->actingAs($this->student)->get(route('student.dashboard'))->assertOk()->assertSee('Student dashboard');
        $this->get(route('student.sessions.index'))->assertOk()->assertSee('No requests yet');
        $this->get(route('student.mentors.index'))->assertOk()->assertSee('No mentors yet');
        $this->get(route('student.bookmarks.index'))->assertOk()->assertSee('No saved mentors');
        foreach (['personal', 'study', 'parents', 'password', 'notifications', 'delete'] as $tab) {
            $this->get(route('student.profile', ['tab' => $tab]))->assertOk();
        }
        $this->get(route('student.profile', ['tab' => 'personal']))->assertSee('Date of birth');

        $other = User::factory()->create(['role' => UserRole::Student, 'status' => 'active']);
        $enquiry = Enquiry::create(['type' => 'general', 'student_id' => $other->id, 'tutor_profile_id' => $this->mentor->id, 'status' => 'awaiting_tutor']);
        $this->get(route('student.requests.show', $enquiry))->assertForbidden();
    }

    public function test_request_is_created_and_student_cannot_open_more_than_three_with_same_mentor(): void
    {
        $this->actingAs($this->student);
        $payload = $this->requestPayload();
        $this->post(route('request.store'), $payload)->assertRedirect();
        $this->assertDatabaseHas('enquiries', ['student_id' => $this->student->id, 'status' => 'awaiting_tutor']);
        $this->post(route('request.store'), $this->requestPayload())->assertRedirect();
        $this->post(route('request.store'), $this->requestPayload())->assertRedirect();
        $this->from(route('request.create'))->post(route('request.store'), $this->requestPayload())->assertSessionHasErrors('tutor_profile_id');
        $this->assertSame(3, $this->student->enquiries()->count());
    }

    public function test_same_submission_token_is_idempotent_and_records_database_notifications_in_transaction(): void
    {
        $admin = User::factory()->create(['role' => UserRole::Admin, 'status' => 'active', 'email_verified_at' => now()]);
        $payload = $this->requestPayload();
        $this->actingAs($this->student)->post(route('request.store'), $payload)->assertRedirect();
        $this->post(route('request.store'), $payload)->assertRedirect();

        $this->assertSame(1, $this->student->enquiries()->count());
        $this->assertDatabaseCount('status_logs', 1);
        $this->assertDatabaseCount('notifications', 3);
        $this->assertDatabaseHas('enquiries', [
            'student_id' => $this->student->id,
            'preferred_mode' => 'online',
            'expires_at' => now()->addHours(config('idelta.requests.expiry_hours', 24))->toDateTimeString(),
        ]);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $this->student->id, 'data->title' => 'Request sent']);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $admin->id, 'data->title' => 'New student request']);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $this->mentor->user_id, 'data->title' => 'New student request']);
    }

    public function test_request_from_unapproved_mentor_is_rejected(): void
    {
        $this->mentor->update(['verification_status' => 'pending']);
        $this->actingAs($this->student)->post(route('request.store'), $this->requestPayload())
            ->assertSessionHasErrors('tutor_profile_id');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_request_from_unverified_mentor_is_rejected(): void
    {
        $this->mentor->user->forceFill(['email_verified_at' => null])->save();
        $this->actingAs($this->student)->post(route('request.store'), $this->requestPayload())
            ->assertSessionHasErrors('tutor_profile_id');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_under_18_student_must_save_guardian_consent_before_request(): void
    {
        $this->student->studentProfile->update(['date_of_birth' => now()->subYears(16)->toDateString()]);
        $this->actingAs($this->student)->post(route('request.store'), $this->requestPayload())
            ->assertRedirect(route('student.profile', ['tab' => 'parents']));
        $this->assertDatabaseCount('enquiries', 0);

        $this->student->studentProfile->update(['parent_name' => 'Parent Test', 'parent_phone' => '9876543210', 'consent_at' => now()]);
        $this->post(route('request.store'), $this->requestPayload())->assertRedirect();
        $this->assertDatabaseCount('enquiries', 1);
    }

    public function test_mentor_contact_is_hidden_until_request_acceptance(): void
    {
        $enquiry = Enquiry::create([
            'type' => 'general', 'student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id,
            'status' => 'awaiting_tutor',
        ]);
        $this->actingAs($this->student)->get(route('student.requests.show', $enquiry))
            ->assertOk()->assertDontSee('mentor-panel@example.test');

        $enquiry->update(['status' => 'accepted']);
        $this->get(route('student.requests.show', $enquiry))->assertSee('mentor-panel@example.test');
        $this->assertArrayNotHasKey('email', $this->mentor->user->toArray());
        $this->assertArrayNotHasKey('phone', $this->mentor->user->toArray());
    }

    public function test_student_can_cancel_only_an_open_request_and_status_change_is_logged(): void
    {
        $enquiry = Enquiry::create([
            'type' => 'general', 'student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id,
            'status' => 'awaiting_tutor',
        ]);
        $this->actingAs($this->student)->post(route('student.requests.cancel', $enquiry))->assertRedirect();
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'cancelled']);
        $this->assertDatabaseHas('status_logs', ['loggable_id' => $enquiry->id, 'from_status' => 'awaiting_tutor', 'to_status' => 'cancelled']);

        $accepted = Enquiry::create([
            'type' => 'general', 'student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id,
            'status' => 'accepted',
        ]);
        $this->post(route('student.requests.cancel', $accepted))->assertForbidden();
    }

    public function test_guest_request_is_kept_in_session_and_returned_to_the_same_form(): void
    {
        $payload = $this->requestPayload();
        $this->post(route('request.store'), $payload)->assertRedirect(route('register'));
        $this->assertSame($payload['message'], session('student.pending_enquiry.message'));
        $this->get(route('request.create'))->assertOk()->assertSee($payload['message'])->assertSee($payload['submission_token']);
    }

    public function test_only_completed_booking_can_be_reviewed_and_review_starts_pending(): void
    {
        $booking = Booking::create([
            'tutor_profile_id' => $this->mentor->id, 'student_id' => $this->student->id,
            'mode' => 'home', 'status' => 'scheduled',
        ]);
        $this->actingAs($this->student)->get(route('student.reviews.create', $booking))->assertForbidden();
        $booking->update(['status' => 'completed']);
        $this->get(route('student.reviews.create', $booking))->assertOk()->assertSee('Review your session');
        $this->post(route('student.reviews.store', $booking), [
            'rating_overall' => 5, 'rating_qualification' => 5, 'rating_expertise' => 5,
            'rating_communication' => 5, 'rating_value' => 5, 'comment' => 'Helpful session.',
        ])->assertRedirect(route('student.sessions.index', ['tab' => 'past']));
        $this->assertDatabaseHas('reviews', ['booking_id' => $booking->id, 'status' => 'pending']);
        $this->post(route('student.reviews.store', $booking), [
            'rating_overall' => 5, 'rating_qualification' => 5, 'rating_expertise' => 5,
            'rating_communication' => 5, 'rating_value' => 5,
        ])->assertForbidden();
        $this->assertDatabaseCount('reviews', 1);
    }

    public function test_expiry_command_updates_request_logs_and_notifies_student(): void
    {
        $enquiry = Enquiry::create([
            'type' => 'general', 'student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id,
            'status' => 'awaiting_tutor', 'expires_at' => now()->subMinute(),
        ]);
        $this->artisan('idelta:expire-requests')->assertSuccessful();
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'expired']);
        $this->assertDatabaseHas('status_logs', ['loggable_id' => $enquiry->id, 'to_status' => 'expired']);
        $this->assertDatabaseHas('notifications', ['notifiable_id' => $this->student->id, 'data->title' => 'Request expired']);
    }

    public function test_doubt_photo_is_private_randomly_named_and_authorized_for_student_mentor_and_admin(): void
    {
        Storage::fake('local');
        $payload = $this->requestPayload();
        $payload['type'] = 'doubt';
        $payload['tutor_profile_id'] = $this->mentor->id;
        $payload['image'] = UploadedFile::fake()->image('my-question.png');
        $this->actingAs($this->student)->post(route('request.store'), $payload)->assertRedirect();
        $enquiry = $this->student->enquiries()->firstOrFail();

        $this->assertStringStartsWith('doubts/'.$this->student->id.'/', $enquiry->image_path);
        $this->assertNotSame('my-question.png', basename($enquiry->image_path));
        Storage::disk('local')->assertExists($enquiry->image_path);
        $this->get(route('requests.image', $enquiry))->assertOk();

        $this->actingAs($this->mentor->user)->get(route('requests.image', $enquiry))->assertOk();
        $admin = User::factory()->create(['role' => UserRole::Admin, 'status' => 'active', 'email_verified_at' => now()]);
        $this->actingAs($admin)->get(route('requests.image', $enquiry))->assertOk();

        $other = User::factory()->create(['role' => UserRole::Student, 'status' => 'active', 'email_verified_at' => now()]);
        $this->actingAs($other)->get(route('requests.image', $enquiry))->assertForbidden();
    }

    public function test_student_cannot_review_another_students_booking_or_remove_another_students_bookmark(): void
    {
        $other = User::factory()->create(['role' => UserRole::Student, 'status' => 'active', 'email_verified_at' => now()]);
        $booking = Booking::create([
            'tutor_profile_id' => $this->mentor->id, 'student_id' => $other->id, 'mode' => 'online', 'status' => 'completed',
        ]);
        $other->savedTutors()->attach($this->mentor->id);

        $this->actingAs($this->student)->get(route('student.reviews.create', $booking))->assertForbidden();
        $this->delete(route('student.bookmarks.destroy', $this->mentor))->assertForbidden();
        $this->assertDatabaseHas('saved_tutors', ['student_id' => $other->id, 'tutor_profile_id' => $this->mentor->id]);
        $this->assertTrue(Gate::forUser($this->student)->denies('view', $other->studentProfile()->create()));
    }

    public function test_student_can_add_and_remove_their_own_bookmark(): void
    {
        $this->actingAs($this->student)->post(route('student.bookmarks.store', $this->mentor))->assertRedirect();
        $this->assertDatabaseHas('saved_tutors', ['student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id]);
        $this->delete(route('student.bookmarks.destroy', $this->mentor))->assertRedirect();
        $this->assertDatabaseMissing('saved_tutors', ['student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id]);
    }

    public function test_email_preferences_are_respected_and_account_deletion_anonymizes_personal_data(): void
    {
        $this->actingAs($this->student)->patch(route('student.profile.notifications'), [
            'email_preferences' => ['request_updates' => '0', 'booking_updates' => '1', 'account_updates' => '1'],
        ])->assertRedirect();
        $this->student->refresh();
        $this->assertSame(['database'], (new \App\Notifications\PanelNotice('Request', 'Update', null, 'request_updates'))->via($this->student));

        $enquiry = Enquiry::create([
            'type' => 'general', 'student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id,
            'status' => 'awaiting_tutor', 'message' => 'Remove my personal request text.',
        ]);
        $this->delete(route('student.profile.destroy'), ['current_password' => 'password'])->assertRedirect(route('home'));
        $this->assertDatabaseHas('users', ['id' => $this->student->id, 'status' => 'deleted', 'email' => 'deleted+'.$this->student->id.'@deleted.invalid']);
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'message' => 'Request details removed.']);
    }

    public function test_upload_rejects_non_image_and_files_over_four_megabytes(): void
    {
        $this->actingAs($this->student);
        $payload = $this->requestPayload();
        $payload['type'] = 'doubt';
        $payload['image'] = UploadedFile::fake()->create('question.pdf', 50, 'application/pdf');
        $this->post(route('request.store'), $payload)->assertSessionHasErrors('image');

        $payload['submission_token'] = \Illuminate\Support\Str::uuid()->toString();
        $payload['image'] = UploadedFile::fake()->create('question.png', 4097, 'image/png');
        $this->post(route('request.store'), $payload)->assertSessionHasErrors('image');
    }

    public function test_error_pages_and_status_pills_use_the_shared_purple_presentation(): void
    {
        $this->get('/missing-student-page')->assertNotFound()->assertSee('Page not found')->assertSee('bg-[#6425D9]');
        Enquiry::create(['type' => 'general', 'student_id' => $this->student->id, 'tutor_profile_id' => $this->mentor->id, 'status' => 'awaiting_tutor']);
        $this->actingAs($this->student)->get(route('student.sessions.index'))->assertSee('Awaiting mentor');
        $this->assertSame('Asia/Kolkata', config('idelta.display_timezone'));
        $this->assertSame('Asia/Kolkata', config('app.timezone'));
    }

    public function test_today_ends_at_1159_pm_in_kolkata(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-11 10:00:00', 'Asia/Kolkata'));

        $this->mentor->forceFill([
            'available_today' => true,
            'available_until' => now()->endOfDay(),
        ])->save();

        $this->assertSame('Asia/Kolkata', config('app.timezone'));
        $this->assertDatabaseHas('tutor_profiles', [
            'id' => $this->mentor->id,
            'available_until' => '2026-12-11 23:59:59',
        ]);
    }

    public function test_request_created_at_1130_pm_expires_after_midnight(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-11 23:30:00', 'Asia/Kolkata'));
        $this->actingAs($this->student)->post(route('request.store'), $this->requestPayload())->assertRedirect();

        $enquiry = $this->student->enquiries()->firstOrFail();

        $this->assertSame('2026-12-12 23:30:00', $enquiry->expires_at->format('Y-m-d H:i:s'));
        $this->assertSame('Asia/Kolkata', $enquiry->expires_at->timezoneName);
    }

    public function test_midnight_job_clears_available_today_using_kolkata_date(): void
    {
        $this->mentor->forceFill([
            'available_today' => true,
            'available_until' => Carbon::parse('2026-12-11 23:59:59', 'Asia/Kolkata'),
        ])->save();
        Carbon::setTestNow(Carbon::parse('2026-12-12 00:00:00', 'Asia/Kolkata'));

        $this->artisan('idelta:clear-available-today')->assertSuccessful();

        $this->assertDatabaseHas('tutor_profiles', [
            'id' => $this->mentor->id,
            'available_today' => false,
            'available_until' => null,
        ]);
    }

    public function test_request_submission_is_limited_per_student_to_ten_per_hour(): void
    {
        $this->actingAs($this->student);
        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post(route('request.store'), [])->assertSessionHasErrors();
        }

        $this->post(route('request.store'), [])->assertTooManyRequests();
    }

    public function test_demo_seeder_does_not_create_demo_users_outside_local_environment(): void
    {
        $this->seed(\Database\Seeders\DemoSeeder::class);
        $this->assertDatabaseMissing('users', ['email' => 'student@idelta.test']);
    }

    private function requestPayload(): array
    {
        return [
            'type' => 'general', 'tutor_profile_id' => $this->mentor->id, 'subject_id' => $this->subjectId,
            'class_level_id' => $this->classId, 'board_id' => $this->boardId, 'preferred_day' => now()->addDay()->toDateString(),
            'preferred_time' => '15:00', 'message' => 'Please help me with this subject.', 'submission_token' => \Illuminate\Support\Str::uuid()->toString(),
        ];
    }
}
