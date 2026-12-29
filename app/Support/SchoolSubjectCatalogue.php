<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use LogicException;
use Throwable;

class SchoolSubjectCatalogue
{
    public static function sync(): void
    {
        DB::transaction(function (): void {
            $catalogue = require database_path('data/school_subjects.php');

            for ($grade = 1; $grade <= 12; $grade++) {
                DB::table('class_levels')->insertOrIgnore([
                    'name' => "Class $grade", 'slug' => "class-$grade", 'group' => 'school',
                    'has_streams' => $grade >= 11, 'sort' => $grade,
                ]);
            }
            $classes = DB::table('class_levels')->pluck('id', 'slug');

            // Preserve the IDs used by existing profiles.
            if (! DB::table('boards')->where('name', 'ICSE / ISC')->exists()) {
                DB::table('boards')->where('name', 'ICSE')->update(['name' => 'ICSE / ISC']);
            }
            foreach (array_keys($catalogue) as $board) {
                DB::table('boards')->insertOrIgnore(['name' => $board]);
            }
            foreach (['Science', 'Commerce', 'Arts', 'Vocational'] as $stream) {
                DB::table('streams')->insertOrIgnore(['name' => $stream]);
            }
            if (! DB::table('subjects')->where('name', 'Mathematics')->exists()) {
                DB::table('subjects')->where('name', 'Maths')->update(['name' => 'Mathematics']);
            }

            $boards = DB::table('boards')->pluck('id', 'name');
            $streams = DB::table('streams')->pluck('id', 'name');
            $subjectIds = DB::table('subjects')->pluck('id', 'name')->all();
            $sort = (int) DB::table('subjects')->max('sort');
            foreach ($catalogue as $bands) {
                foreach ($bands as [, , , $names]) {
                    foreach ($names as $name) {
                        if (isset($subjectIds[$name])) continue;
                        $id = DB::table('subjects')->insertGetId([
                            'name' => $name, 'slug' => Str::slug($name), 'group' => 'school', 'sort' => ++$sort,
                        ]);
                        $subjectIds[$name] = $id;
                    }
                }
            }

            $existing = [];
            foreach (DB::table('subject_class')->whereNotNull('board_id')->get() as $row) {
                $existing[self::key($row->subject_id, $row->class_level_id, $row->board_id, $row->stream_id)] = true;
            }
            $rows = [];
            foreach ($catalogue as $board => $bands) {
                foreach ($bands as [$from, $to, $stream, $names]) {
                    for ($grade = $from; $grade <= $to; $grade++) {
                        foreach ($names as $name) {
                            $row = [
                                'subject_id' => $subjectIds[$name], 'class_level_id' => $classes["class-$grade"],
                                'board_id' => $boards[$board], 'stream_id' => $stream ? $streams[$stream] : null,
                            ];
                            $key = self::key(...array_values($row));
                            if (isset($existing[$key])) continue;
                            $existing[$key] = true;
                            $rows[] = $row;
                        }
                    }
                }
            }
            foreach (array_chunk($rows, 300) as $chunk) DB::table('subject_class')->insert($chunk);
        });

        Cache::forget('school-subject-catalogue.options');
    }

    private static function key($subject, $class, $board, $stream): string
    {
        return implode(':', [$subject, $class, $board, $stream ?? '-']);
    }

    public static function options()
    {
        $load = fn () => DB::table('subject_class')
            ->join('class_levels', 'class_levels.id', '=', 'subject_class.class_level_id')
            ->where(fn ($query) => $query->whereNotNull('subject_class.board_id')->orWhere('class_levels.group', '!=', 'school'))
            ->distinct()->get(['subject_class.subject_id', 'subject_class.class_level_id', 'subject_class.board_id', 'subject_class.stream_id']);

        try {
            return Cache::remember('school-subject-catalogue.options', now()->addHours(6), $load);
        } catch (Throwable) {
            return $load();
        }
    }

    public static function offers($subject, $class, $board, $stream): bool
    {
        if (! self::validContext($class, $board, $stream)) return false;
        $school = DB::table('class_levels')->where('id', $class)->where('group', 'school')->exists();
        if ($school && ! $board) return false;
        return DB::table('subject_class')
            ->where('subject_id', $subject)->where('class_level_id', $class)
            ->where('board_id', $school ? $board : null)
            ->where(fn ($query) => $stream ? $query->whereNull('stream_id')->orWhere('stream_id', $stream) : $query->whereNull('stream_id'))
            ->exists();
    }

    public static function validContext($class, $board, $stream): bool
    {
        $school = DB::table('class_levels')->where('id', $class)->where('group', 'school')->exists();
        if (! $school) return ! $board && ! $stream;
        if (! $board) return false;
        $rows = DB::table('subject_class')->where('class_level_id', $class)->where('board_id', $board);
        $hasStreams = (clone $rows)->whereNotNull('stream_id')->exists();
        return $hasStreams
            ? $stream && (clone $rows)->where('stream_id', $stream)->exists()
            : ! $stream && $rows->exists();
    }

    public static function mentorTeaches($mentorId, $subject, $class, $board, $stream): bool
    {
        return DB::table('tutor_subjects')->where('tutor_profile_id', $mentorId)
            ->where('subject_id', $subject)->where('class_level_id', $class)
            ->where('board_id', $board ?: null)
            ->where(function ($query) use ($stream) {
                $query->whereNull('stream_id');
                if ($stream) $query->orWhere('stream_id', $stream);
            })
            ->exists();
    }
}
