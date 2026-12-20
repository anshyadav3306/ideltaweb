<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Tests\TestCase;

class MentorDemoBookingTest extends TestCase
{
    use RefreshDatabase;

    private function mentor(): TutorProfile
    {
        $user = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active', 'email_verified_at' => now()]);
        $mentor = TutorProfile::create([
            'user_id' => $user->id, 'slug' => 'demo-mentor', 'verification_status' => 'approved',
            'modes' => ['online'], 'fee_per_minute' => 10, 'languages' => ['english'],
        ]);
        $mentor->rates()->createMany([
            ['duration_minutes' => 15, 'fee_inr' => 150],
            ['duration_minutes' => 30, 'fee_inr' => 300],
            ['duration_minutes' => 60, 'fee_inr' => 600],
        ]);
        $mentor->subjects()->attach(DB::table('subjects')->where('name', 'Mathematics')->value('id'), [
            'class_level_id' => DB::table('class_levels')->where('slug', 'class-10')->value('id'),
            'board_id' => DB::table('boards')->where('name', 'CBSE')->value('id'),
        ]);
        return $mentor;
    }

    public function test_guest_is_sent_to_login_and_student_returns_to_demo_form(): void
    {
        $mentor = $this->mentor();
        $url = route('mentors.book-demo', $mentor->slug);
        $this->get(route('tutors', ['language' => 'english', 'max_rate' => 10]))
            ->assertOk()->assertSee('Book Demo')->assertSee('₹10');
        $this->get(route('tutors', ['natural' => 'Mathematics mentor speaking English']))
            ->assertOk()->assertViewHas('tutors', fn ($items) => $items->total() === 1);
        $this->get(route('tutors', ['language' => 'marathi']))
            ->assertOk()->assertViewHas('tutors', fn ($items) => $items->total() === 0);
        $this->get($url)->assertRedirect(route('login'));

        $student = User::factory()->create(['role' => UserRole::Student, 'status' => 'active', 'email_verified_at' => now()]);
        $this->post(route('login'), ['email' => $student->email, 'password' => 'password'])->assertRedirect($url);
        $this->get($url)->assertRedirect(route('request.create', ['type' => 'demo', 'tutor' => $mentor->slug]));
        $this->get(route('request.create', ['type' => 'demo', 'tutor' => $mentor->slug]))
            ->assertOk()->assertSee('Book a Demo');
    }

    public function test_demo_request_is_recorded_as_online(): void
    {
        $mentor = $this->mentor();
        $student = User::factory()->create(['role' => UserRole::Student, 'status' => 'active', 'email_verified_at' => now()]);
        $student->studentProfile()->create(['date_of_birth' => now()->subYears(20)->toDateString()]);

        $this->actingAs($student)->post(route('request.store'), [
            'type' => 'demo', 'submission_token' => Str::uuid()->toString(), 'tutor_profile_id' => $mentor->id,
            'subject_id' => DB::table('subjects')->where('name', 'Mathematics')->value('id'),
            'class_level_id' => DB::table('class_levels')->where('slug', 'class-10')->value('id'),
            'board_id' => DB::table('boards')->where('name', 'CBSE')->value('id'),
            'duration_minutes' => 15, 'preferred_day' => now()->addDay()->toDateString(),
            'preferred_time' => '15:00', 'message' => 'I would like to request a demo.',
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('enquiries', ['student_id' => $student->id, 'tutor_profile_id' => $mentor->id, 'type' => 'demo', 'preferred_mode' => 'online']);
    }

    public function test_mentor_can_save_a_minute_fee_and_teaching_languages(): void
    {
        $user = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active']);
        $mentor = TutorProfile::create(['user_id' => $user->id, 'slug' => 'new-mentor']);

        $this->actingAs($user)->put(route('tutor.profile.update'), [
            'experience_years' => 0, 'modes' => ['online'],
            'fee_per_minute' => '12.50', 'languages' => ['', 'english', 'hindi', 'marathi'],
        ])->assertSessionHasNoErrors();

        $this->assertSame('12.50', $mentor->fresh()->fee_per_minute);
        $this->assertSame(['english', 'hindi', 'marathi'], $mentor->fresh()->languages);
        $this->assertDatabaseHas('tutor_rates', ['tutor_profile_id' => $mentor->id, 'duration_minutes' => 15, 'fee_inr' => 188]);
        $this->assertDatabaseHas('tutor_rates', ['tutor_profile_id' => $mentor->id, 'duration_minutes' => 30, 'fee_inr' => 375]);
        $this->assertDatabaseHas('tutor_rates', ['tutor_profile_id' => $mentor->id, 'duration_minutes' => 60, 'fee_inr' => 750]);
    }
}
