<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local')) {
            return;
        }

        $password = Hash::make(env('DEMO_PASSWORD', 'local-demo-password'));

        $student = User::firstOrNew(['email' => 'student@idelta.test']);
        $student->forceFill([
            'name' => 'Local Student',
            'phone' => '9000000001',
            'role' => UserRole::Student,
            'status' => 'active',
            'password' => $password,
            'email_verified_at' => now(),
        ])->save();
        $student->studentProfile()->firstOrCreate([], ['date_of_birth' => '2000-01-01']);

        $boards = DB::table('boards')->pluck('id', 'name');
        $localities = DB::table('localities')->whereIn('name', ['Vashi', 'Nerul'])->pluck('id');
        $classLevels = DB::table('class_levels')->whereIn('slug', ['class-9', 'class-10', 'class-11'])->pluck('id', 'slug');
        $subjects = DB::table('subjects')->pluck('id', 'name');

        // These accounts are local development fixtures, not real mentor listings.
        $mentors = [
            ['email' => 'mentor.one@idelta.test', 'phone' => '9000000011', 'name' => 'Local Demo Mentor One', 'slug' => 'local-demo-mentor-one',
                'headline' => 'Mathematics and science support for school students', 'monthly' => 6000, 'available' => true,
                'subjects' => [['Mathematics', 'class-9', 'CBSE'], ['Science', 'class-10', 'CBSE'], ['English', 'class-9', 'State Board']],
                'rates' => [300, 550, 1000]],
            ['email' => 'mentor.two@idelta.test', 'phone' => '9000000012', 'name' => 'Local Demo Mentor Two', 'slug' => 'local-demo-mentor-two',
                'headline' => 'English and humanities support for school students', 'monthly' => 6500, 'available' => false,
                'subjects' => [['English Language & Literature', 'class-9', 'ICSE / ISC'], ['History, Civics & Geography', 'class-10', 'ICSE / ISC']],
                'rates' => [350, 600, 1100]],
            ['email' => 'mentor.three@idelta.test', 'phone' => '9000000013', 'name' => 'Local Demo Mentor Three', 'slug' => 'local-demo-mentor-three',
                'headline' => 'Physics and mathematics support for senior classes', 'monthly' => 7000, 'available' => false,
                'subjects' => [['Physics', 'class-11', 'CBSE', 'Science'], ['Mathematics', 'class-11', 'CBSE', 'Science']],
                'rates' => [400, 700, 1300]],
        ];

        foreach ($mentors as $fixture) {
            $user = User::firstOrNew(['email' => $fixture['email']]);
            $user->forceFill([
                'name' => $fixture['name'],
                'phone' => $fixture['phone'],
                'role' => UserRole::Tutor,
                'status' => 'active',
                'password' => $password,
                'email_verified_at' => now(),
            ])->save();

            $profile = $user->tutorProfile()->firstOrNew(['user_id' => $user->id]);
            $profile->forceFill([
                'slug' => $fixture['slug'],
                'headline' => $fixture['headline'],
                'about' => 'Local development demo account.',
                'experience_years' => 0,
                'qualification' => 'Demo data for local testing',
                'fee_home_monthly' => $fixture['monthly'],
                'modes' => ['home', 'online'],
                'verification_status' => 'approved',
                'available_today' => $fixture['available'],
                'available_until' => $fixture['available'] ? now()->endOfDay() : null,
            ])->save();

            DB::table('tutor_subjects')->where('tutor_profile_id', $profile->id)->delete();
            foreach ($fixture['subjects'] as $assignment) {
                [$subjectName, $classSlug, $boardName] = $assignment;
                $streamName = $assignment[3] ?? null;
                if (isset($subjects[$subjectName], $classLevels[$classSlug], $boards[$boardName])) {
                    DB::table('tutor_subjects')->insert([
                        'tutor_profile_id' => $profile->id,
                        'subject_id' => $subjects[$subjectName],
                        'class_level_id' => $classLevels[$classSlug],
                        'board_id' => $boards[$boardName],
                        'stream_id' => $streamName ? DB::table('streams')->where('name', $streamName)->value('id') : null,
                    ]);
                }
            }

            DB::table('tutor_localities')->where('tutor_profile_id', $profile->id)->delete();
            foreach ($localities as $localityId) {
                DB::table('tutor_localities')->insert(['tutor_profile_id' => $profile->id, 'locality_id' => $localityId]);
            }

            DB::table('tutor_rates')->where('tutor_profile_id', $profile->id)->delete();
            foreach ([15, 30, 60] as $index => $duration) {
                DB::table('tutor_rates')->insert([
                    'tutor_profile_id' => $profile->id,
                    'duration_minutes' => $duration,
                    'fee_inr' => $fixture['rates'][$index],
                ]);
            }

            DB::table('tutor_availability')->where('tutor_profile_id', $profile->id)->delete();
            foreach ([1, 3, 5] as $weekday) {
                DB::table('tutor_availability')->insert([
                    'tutor_profile_id' => $profile->id,
                    'weekday' => $weekday,
                    'start_time' => '16:00:00',
                    'end_time' => '19:00:00',
                    'mode' => 'any',
                ]);
            }
        }
    }
}
