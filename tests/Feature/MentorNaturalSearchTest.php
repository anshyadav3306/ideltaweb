<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\TutorProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MentorNaturalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_and_directory_show_the_search_bar(): void
    {
        $this->get(route('home'))->assertOk()->assertSee('Describe the mentor you need');
        $this->get(route('tutors'))->assertOk()->assertSee('Describe the mentor you need');
    }

    public function test_directory_filters_use_the_catalogue_before_mentors_join(): void
    {
        $this->get(route('tutors'))->assertOk()
            ->assertViewHas('subjects', fn ($items) => $items->contains('name', 'Mathematics'))
            ->assertViewHas('boards', fn ($items) => $items->contains('name', 'CBSE'))
            ->assertViewHas('classes', fn ($items) => $items->contains('name', 'Class 10'))
            ->assertViewHas('languages', fn ($items) => $items->contains('hindi') && $items->contains('english') && $items->contains('marathi'));
    }

    public function test_natural_search_matches_subject_board_class_and_session_budget(): void
    {
        $subject = DB::table('subjects')->where('name', 'Mathematics')->value('id');
        $class = DB::table('class_levels')->where('slug', 'class-10')->value('id');
        $board = DB::table('boards')->where('name', 'CBSE')->value('id');
        $otherBoard = DB::table('boards')->where('name', 'State Board')->value('id');

        $makeMentor = function (string $slug, $boardId, int $fee) use ($subject, $class) {
            $user = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active', 'email_verified_at' => now()]);
            $profile = TutorProfile::create([
                'user_id' => $user->id, 'slug' => $slug, 'verification_status' => 'approved', 'modes' => ['online'],
            ]);
            $profile->subjects()->attach($subject, ['class_level_id' => $class, 'board_id' => $boardId]);
            $profile->rates()->create(['duration_minutes' => 60, 'fee_inr' => $fee]);
            return $profile;
        };

        $match = $makeMentor('matching', $board, 350);
        $makeMentor('wrong-board', $otherBoard, 300);
        $makeMentor('over-budget', $board, 450);

        $this->get(route('tutors', ['natural' => 'I want a maths teacher for CBSE class 10th under ₹400 per hour']))
            ->assertOk()
            ->assertViewHas('tutors', fn ($tutors) => $tutors->total() === 1 && $tutors->first()->id === $match->id)
            ->assertSee('/ min');
    }

    public function test_unrecognized_search_does_not_return_every_mentor(): void
    {
        $this->get(route('tutors', ['natural' => 'please find someone nice']))
            ->assertOk()->assertSee('No search details were recognized')
            ->assertViewHas('tutors', fn ($tutors) => $tutors->total() === 0);
    }
}
