<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class SubjectSearch
{
    public static function apply($query, ?string $term): void
    {
        $words = self::correctedWords($term);

        if (! $words) return;

        $query->where(function ($search) use ($words): void {
            foreach ($words as $word) {
                if ($word === 'and') continue;
                $search->whereRaw('LOWER(subjects.name) LIKE ?', ['%'.$word.'%']);
            }
        });
    }

    public static function correctedTerm(?string $term): string
    {
        return implode(' ', self::correctedWords($term));
    }

    private static function correctedWords(?string $term): array
    {
        $words = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower(trim($term ?? '')), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        if (! $words) return [];
        $aliases = [
            'maths' => 'math', 'mathematics' => 'math', 'mth' => 'math', 'mths' => 'math',
            'cs' => 'computer science',
        ];

        $loadDictionary = function (): array {
            $unique = [];
            foreach (DB::table('subjects')->pluck('name') as $name) {
                foreach (preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($name), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $part) {
                    if (mb_strlen($part) >= 4 && preg_match('/^[a-z0-9]+$/', $part)) $unique[$part] = true;
                }
            }
            return array_keys($unique);
        };
        try {
            $dictionary = Cache::remember('subject-search.dictionary', now()->addHours(6), $loadDictionary);
        } catch (Throwable) {
            $dictionary = $loadDictionary();
        }

        return collect($words)->flatMap(function (string $word) use ($aliases, $dictionary): array {
            $word = $aliases[$word] ?? self::closestWord($word, $dictionary);
            return explode(' ', $aliases[$word] ?? $word);
        })->filter()->unique()->values()->all();
    }

    private static function closestWord(string $word, array $dictionary): string
    {
        if (mb_strlen($word) < 4 || ! preg_match('/^[a-z0-9]+$/', $word)) return $word;

        $limit = mb_strlen($word) >= 8 ? 2 : 1;
        $best = $word;
        $bestDistance = $limit + 1;
        foreach ($dictionary as $candidate) {
            if (abs(mb_strlen($word) - mb_strlen($candidate)) > $limit) continue;
            $distance = levenshtein($word, $candidate);
            if ($distance < $bestDistance) {
                $best = $candidate;
                $bestDistance = $distance;
                if ($distance === 1) break;
            }
        }

        return $best;
    }
}
