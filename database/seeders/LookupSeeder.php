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
            $subject = DB::table('subjects')->where('name', $name)->first();
            $id = $subject?->id ?? DB::table('subjects')->insertGetId([
                'name' => $name, 'slug' => Str::slug($name), 'group' => 'college',
                'sort' => (int) DB::table('subjects')->max('sort') + 1,
            ]);
            if (! DB::table('subject_class')->where('subject_id', $id)->where('class_level_id', $college)->whereNull('board_id')->whereNull('stream_id')->exists()) {
                DB::table('subject_class')->insert(['subject_id' => $id, 'class_level_id' => $college, 'board_id' => null, 'stream_id' => null]);
            }
        }

        foreach (['Vashi', 'Nerul', 'Belapur CBD', 'Kharghar', 'Airoli', 'Panvel', 'Seawoods', 'Kopar Khairane', 'Ghansoli', 'Turbhe', 'Sanpada', 'Ulwe'] as $name) {
            DB::table('localities')->insertOrIgnore(['name' => $name, 'slug' => Str::slug($name)]);
        }
    }
}
