<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\TutorProfile;
use App\Models\User;
use App\Support\SchoolSubjectCatalogue;
use Database\Seeders\LookupSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SchoolSubjectCatalogueTest extends TestCase
{
    use RefreshDatabase;

    private function id(string $table, string $name): int
    {
        return (int) DB::table($table)->where('name', $name)->value('id');
    }

    public function test_catalogue_is_repeatable_and_respects_board_class_and_stream(): void
    {
        $count = DB::table('subject_class')->count();
        $this->seed(LookupSeeder::class);
        $afterSeed = DB::table('subject_class')->count();
        $this->seed(LookupSeeder::class);
        $this->assertSame($afterSeed, DB::table('subject_class')->count());
        $this->assertGreaterThanOrEqual($count, $afterSeed);

        $class = $this->id('class_levels', 'Class 11');
        $cbse = $this->id('boards', 'CBSE');
        $science = $this->id('streams', 'Science');
        $commerce = $this->id('streams', 'Commerce');
        $physics = $this->id('subjects', 'Physics');
        $english = $this->id('subjects', 'English');
        $this->assertTrue(SchoolSubjectCatalogue::offers($physics, $class, $cbse, $science));
        $this->assertFalse(SchoolSubjectCatalogue::offers($physics, $class, $cbse, $commerce));
        $this->assertTrue(SchoolSubjectCatalogue::offers($english, $class, $cbse, $commerce));
        $this->assertFalse(SchoolSubjectCatalogue::offers($physics, $class, $cbse, null));
        $this->assertFalse(SchoolSubjectCatalogue::offers($physics, $this->id('class_levels', 'Class 5'), $cbse, null));
        $this->assertTrue(SchoolSubjectCatalogue::offers(
            $this->id('subjects', 'Additional Mathematics'), $this->id('class_levels', 'Class 9'),
            $this->id('boards', 'IGCSE / AS / A Level'), null
        ));
    }

    public function test_pages_render_and_mentor_assignments_use_the_same_combination(): void
    {
        $this->get(route('subjects'))->assertOk()->assertSee('Subject catalogue');
        $this->get(route('tutors'))->assertOk();
        $this->get(route('request.create'))->assertOk();

        $user = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active']);
        $profile = TutorProfile::create(['user_id' => $user->id, 'slug' => 'catalogue-mentor']);
        $this->actingAs($user)->get(route('tutor.profile'))->assertOk();
        $subject = $this->id('subjects', 'Physics');
        $class = $this->id('class_levels', 'Class 11');
        $board = $this->id('boards', 'CBSE');
        $stream = $this->id('streams', 'Science');
        $profile->subjects()->attach($subject, ['class_level_id' => $class, 'board_id' => $board, 'stream_id' => $stream]);
        $this->assertTrue(SchoolSubjectCatalogue::mentorTeaches($profile->id, $subject, $class, $board, $stream));
        $this->assertFalse(SchoolSubjectCatalogue::mentorTeaches(
            $profile->id, $subject, $class, $this->id('boards', 'State Board'), $stream
        ));
    }

    public function test_mentor_profile_saves_only_valid_board_and_stream_combinations(): void
    {
        $user = User::factory()->create(['role' => UserRole::Tutor, 'status' => 'active']);
        $profile = TutorProfile::create(['user_id' => $user->id, 'slug' => 'catalogue-profile']);
        $row = [
            'subject_id' => $this->id('subjects', 'Physics'),
            'class_level_id' => $this->id('class_levels', 'Class 11'),
            'board_id' => $this->id('boards', 'CBSE'),
            'stream_id' => $this->id('streams', 'Science'),
        ];
        $payload = ['experience_years' => 0, 'modes' => ['online'], 'subjects' => [$row]];
        $this->actingAs($user)->put(route('tutor.profile.update'), $payload)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('tutor_subjects', ['tutor_profile_id' => $profile->id, ...$row]);

        $payload['subjects'][0]['stream_id'] = $this->id('streams', 'Commerce');
        $this->put(route('tutor.profile.update'), $payload)->assertSessionHasErrors('subjects.0.subject_id');
        $this->assertDatabaseHas('tutor_subjects', ['tutor_profile_id' => $profile->id, ...$row]);
    }

    public function test_subject_search_works_with_catalogue_filters(): void
    {
        $response = $this->get(route('subjects', [
            'q' => 'Physics',
            'board' => $this->id('boards', 'CBSE'),
            'class' => $this->id('class_levels', 'Class 11'),
            'stream' => $this->id('streams', 'Science'),
        ]));

        $response->assertOk()->assertSee('Search subjects')->assertSee('Physics');
        $response->assertViewHas('subjects', fn ($subjects) =>
            $subjects->total() === 1 && $subjects->first()->subject_name === 'Physics');
    }

    public function test_search_and_suggestions_match_words_without_punctuation_or_order(): void
    {
        $this->get(route('subjects', ['q' => 'design and art']))
            ->assertOk()->assertSee('Art & Design');

        $this->getJson(route('subjects.suggestions', ['q' => 'art design']))
            ->assertOk()->assertJsonFragment(['Art & Design']);

        $this->getJson(route('subjects.suggestions', ['q' => 'maths']))
            ->assertOk()->assertJsonFragment(['Mathematics']);

        $this->getJson(route('subjects.suggestions', ['q' => 'cs']))
            ->assertOk()->assertJsonFragment(['Computer Science']);
    }
}
