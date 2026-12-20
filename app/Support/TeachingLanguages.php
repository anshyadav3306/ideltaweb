<?php

namespace App\Support;

class TeachingLanguages
{
    public const OPTIONS = [
        'hindi' => 'Hindi',
        'english' => 'English',
        'marathi' => 'Marathi',
    ];

    public static function withExisting(array $existing = []): array
    {
        $options = self::OPTIONS;
        foreach ($existing as $language) {
            if (! is_string($language) || trim($language) === '') continue;
            $key = mb_strtolower(trim($language));
            $options[$key] ??= mb_convert_case($key, MB_CASE_TITLE, 'UTF-8');
        }
        return $options;
    }
}
