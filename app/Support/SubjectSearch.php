<?php

namespace App\Support;

class SubjectSearch
{
    public static function apply($query, ?string $term): void
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower(trim($term ?? '')), -1, PREG_SPLIT_NO_EMPTY);
        $aliases = [
            'maths' => 'math', 'mathematics' => 'math', 'mth' => 'math', 'mths' => 'math',
            'cs' => 'computer science',
        ];

        foreach ($words ?: [] as $word) {
            if ($word === 'and') continue;
            foreach (explode(' ', $aliases[$word] ?? $word) as $part) {
                $query->whereRaw('LOWER(subjects.name) LIKE ?', ['%'.$part.'%']);
            }
        }
    }
}
