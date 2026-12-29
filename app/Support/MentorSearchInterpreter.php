<?php

namespace App\Support;

use Illuminate\Support\Facades\DB;

class MentorSearchInterpreter
{
    private static function normalize(string $text): string
    {
        $text = mb_strtolower(str_replace('&', ' and ', $text));
        $text = preg_replace('/[^\p{L}\p{N}]+/u', ' ', $text);
        return trim(preg_replace('/\s+/', ' ', preg_replace('/\band\b/u', ' ', $text)));
    }

    private static function contains(string $text, string $phrase): bool
    {
        return $phrase !== '' && str_contains(' '.$text.' ', ' '.$phrase.' ');
    }

    public static function interpret(string $text): array
    {
        $normalized = self::normalize($text);
        $corrected = self::normalize(SubjectSearch::correctedTerm($normalized));
        $filters = [];
        $details = [];

        $subjects = DB::table('subjects')->orderByRaw('LENGTH(name) DESC')->get(['id', 'name']);
        $matches = [];
        foreach ($subjects as $subject) {
            $name = self::normalize($subject->name);
            if (self::contains($corrected, $name)) $matches[] = [$subject, strlen($name)];
        }
        foreach ([
            'maths' => 'Mathematics', 'math' => 'Mathematics', 'mth' => 'Mathematics', 'mths' => 'Mathematics',
            'cs' => 'Computer Science',
        ] as $alias => $name) {
            if (! self::contains($normalized, $alias)) continue;
            $subject = $subjects->firstWhere('name', $name);
            if ($subject) $matches[] = [$subject, strlen($alias)];
        }
        if ($matches) {
            usort($matches, fn ($a, $b) => $b[1] <=> $a[1]);
            $subject = $matches[0][0];
            $filters['subject'] = $subject->id;
            $details[] = $subject->name;
        }

        foreach (DB::table('boards')->get(['id', 'name']) as $board) {
            $aliases = match ($board->name) {
                'ICSE / ISC' => ['icse', 'isc', 'cisce'],
                'IGCSE / AS / A Level' => ['igcse', 'cambridge', 'edexcel', 'a level'],
                'State Board' => ['state board', 'hsc', 'ssc', 'maharashtra board'],
                default => [self::normalize($board->name)],
            };
            foreach ($aliases as $alias) {
                if (! self::contains($normalized, $alias)) continue;
                $filters['board'] = $board->id;
                $details[] = $board->name;
                break 2;
            }
        }

        if (preg_match('/\b(?:class|grade|year|standard|std)\s*(\d{1,2})(?:st|nd|rd|th)?\b|\b(\d{1,2})(?:st|nd|rd|th)\s+(?:class|grade|year|standard)\b/iu', $text, $match)) {
            $grade = (int) ($match[1] ?: $match[2]);
            $class = DB::table('class_levels')->where('slug', 'class-'.$grade)->first(['id', 'name']);
            if ($class) {
                $filters['class'] = $class->id;
                $details[] = $class->name;
            }
        }

        foreach (DB::table('localities')->where('active', true)->get(['id', 'name']) as $area) {
            if (! self::contains($normalized, self::normalize($area->name))) continue;
            $filters['locality'] = $area->id;
            $details[] = $area->name;
            break;
        }

        foreach (TeachingLanguages::OPTIONS as $language => $label) {
            if (! preg_match('/\b(?:speaks?|speaking|in|language)\s+'.preg_quote($language, '/').'\b/iu', $text)) continue;
            $filters['language'] = $language;
            $details[] = $label;
            break;
        }

        $home = preg_match('/\b(?:home tuition|home tutor|at home|home visit)\b/iu', $text);
        $online = preg_match('/\bonline\b/iu', $text);
        if ($home || $online) {
            $filters['mode'] = $home ? 'home' : 'online';
            $details[] = $home ? 'Home tuition' : 'Online';
        }

        $budget = null;
        if (preg_match('/\b(under|below|less than|up to|upto|at most|maximum|max|budget(?: of)?)\s*(?:₹|rs\.?|inr)?\s*([\d,]+)\b/iu', $text, $match)) {
            $amount = (int) str_replace(',', '', $match[2]);
            $monthly = ($filters['mode'] ?? null) === 'home' || preg_match('/\b(?:monthly|per month|a month)\b/iu', $text);
            $duration = null;
            if (! $monthly && preg_match('/\b(?:per hour|an hour|hourly)\b/iu', $text)) $duration = 60;
            if (! $monthly && preg_match('/\b(?:per|for)\s+(15|30|60)\s*(?:min(?:ute)?s?)\b/iu', $text, $length)) {
                $duration = (int) $length[1];
            }
            $budget = [
                'amount' => $amount,
                'operator' => in_array(mb_strtolower($match[1]), ['under', 'below', 'less than'], true) ? '<' : '<=',
                'monthly' => (bool) $monthly,
                'duration' => $duration,
            ];
            $details[] = ($budget['operator'] === '<' ? 'Under ' : 'Up to ').'₹'.number_format($amount)
                .($monthly ? ' per month' : ($duration ? ' per '.$duration.' minute online session' : ' per online session'));
        }

        return compact('filters', 'details', 'budget');
    }
}
