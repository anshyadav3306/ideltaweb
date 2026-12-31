<?php

namespace Database\Seeders;

use App\Support\SchoolSubjectCatalogue;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class LookupSeeder extends Seeder
{
    public function run(): void
    {
        SchoolSubjectCatalogue::sync();

        DB::table('class_levels')->insertOrIgnore([
            'name' => 'College', 'slug' => 'college', 'group' => 'college', 'has_streams' => false, 'sort' => 13,
        ]);
        $college = DB::table('class_levels')->where('slug', 'college')->value('id');
        foreach (['Engineering Mathematics', 'Data Structures and Algorithms', 'DBMS', 'Programming', 'Physics', 'Accounting', 'Economics', 'English Communication'] as $name) {
            self::attachSubject($name, $college, 'college');
        }

        // Higher education and entrance-exam levels are shared by student requests,
        // student profiles, mentor profiles, and the subject directory.
        $levels = [
            'diploma' => ['Diploma', 'higher_education', 14],
            'graduation-degree' => ['Graduation / Degree', 'higher_education', 15],
            'post-graduation' => ['Post-graduation', 'higher_education', 16],
            'competitive-exams' => ['Competitive Exams', 'exam', 17],
        ];
        foreach ($levels as $slug => [$name, $group, $sort]) {
            DB::table('class_levels')->insertOrIgnore([
                'name' => $name, 'slug' => $slug, 'group' => $group, 'has_streams' => false, 'sort' => $sort,
            ]);
        }

        $levelIds = DB::table('class_levels')->whereIn('slug', array_keys($levels))->pluck('id', 'slug');
        $subjectsByLevel = [
            'diploma' => [
                'Engineering Mathematics', 'Mathematics', 'Applied Mathematics', 'Physics', 'Chemistry',
                'Electrical Engineering', 'Electronics', 'Mechanical Engineering', 'Civil Engineering',
                'Automobile Technology', 'Programming', 'Data Structures and Algorithms', 'DBMS',
                'Accounting', 'Economics', 'Business Studies', 'English Communication',
            ],
            'graduation-degree' => [
                'Mathematics', 'Applied Mathematics', 'Statistics', 'Engineering Mathematics', 'Physics',
                'Chemistry', 'Biology', 'Computer Science', 'Programming', 'Data Structures and Algorithms',
                'DBMS', 'Data Science', 'Accounting', 'Economics', 'Business Studies', 'Finance', 'English',
                'History', 'Political Science', 'Psychology', 'Sociology', 'Biotechnology',
            ],
            'post-graduation' => [
                'Advanced Mathematics', 'Applied Mathematics', 'Statistics', 'Physics', 'Chemistry',
                'Biotechnology', 'Computer Science', 'Programming', 'Data Science', 'Artificial Intelligence',
                'Machine Learning', 'Accounting', 'Economics', 'Finance', 'Business Studies', 'English',
                'Psychology', 'Sociology', 'Political Science', 'Research Methodology',
            ],
            'competitive-exams' => [
                'NEET Biology', 'NEET Physics', 'NEET Chemistry',
                'JEE Main Physics', 'JEE Main Chemistry', 'JEE Main Mathematics',
                'JEE Advanced Physics', 'JEE Advanced Chemistry', 'JEE Advanced Mathematics',
                'BITSAT Physics', 'BITSAT Chemistry', 'BITSAT Mathematics',
                'SAT Mathematics', 'SAT Reading & Writing',
            ],
        ];
        foreach ($subjectsByLevel as $slug => $names) {
            foreach ($names as $name) self::attachSubject($name, $levelIds[$slug], $slug === 'competitive-exams' ? 'exam' : 'college');
        }

        foreach (['Vashi', 'Nerul', 'Belapur CBD', 'Kharghar', 'Airoli', 'Panvel', 'Seawoods', 'Kopar Khairane', 'Ghansoli', 'Turbhe', 'Sanpada', 'Ulwe'] as $name) {
            DB::table('localities')->insertOrIgnore(['name' => $name, 'slug' => Str::slug($name)]);
        }
    }

    private static function attachSubject(string $name, int $classLevelId, string $group): void
    {
        $subject = DB::table('subjects')->where('name', $name)->first();
        $id = $subject?->id ?? DB::table('subjects')->insertGetId([
            'name' => $name, 'slug' => Str::slug($name), 'group' => $group,
            'sort' => (int) DB::table('subjects')->max('sort') + 1,
        ]);

        if (! DB::table('subject_class')->where('subject_id', $id)->where('class_level_id', $classLevelId)
            ->whereNull('board_id')->whereNull('stream_id')->exists()) {
            DB::table('subject_class')->insert([
                'subject_id' => $id, 'class_level_id' => $classLevelId, 'board_id' => null, 'stream_id' => null,
            ]);
        }
    }
}
