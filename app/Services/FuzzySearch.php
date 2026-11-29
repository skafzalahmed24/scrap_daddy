<?php

namespace App\Services;

/**
 * Typo-tolerant item search for the app (the website does the same in the browser): "plasic", "alumium", "mobil fone" still find the item.
 * Used only when the normal "contains" search found nothing.
 */
class FuzzySearch
{
    private static function norm(string $t): string
    {
        return trim(preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9 ]/', ' ', mb_strtolower($t))));
    }

    /** Does the typed word match this word, allowing a small spelling mistake (1 for short words, 2 for long ones)? */
    private static function wordMatches(string $typed, string $word): bool
    {
        if ($typed === '' || str_contains($word, $typed)) {
            return true;
        }
        if (strlen($typed) < 4) {
            return false;
        }
        $allowed = strlen($typed) >= 7 ? 2 : 1;
        // compare with the start of the word as long as what was typed (people stop typing early), and with the whole word
        return levenshtein($typed, substr($word, 0, strlen($typed) + 1)) <= $allowed || levenshtein($typed, $word) <= $allowed;
    }

    /**
     * @param  iterable<object>  $rows  objects with ->uuid, ->name and optionally ->description
     * @return array<int,string>  matching uuids, best first
     */
    public static function match(iterable $rows, string $term): array
    {
        $tokens = array_values(array_filter(explode(' ', self::norm($term))));
        if (!$tokens) {
            return [];
        }
        $scored = [];
        foreach ($rows as $row) {
            $words = array_values(array_filter(explode(' ', self::norm($row->name . ' ' . ($row->description ?? '')))));
            $ok = true;
            foreach ($tokens as $t) {
                $hit = false;
                foreach ($words as $w) {
                    if (self::wordMatches($t, $w)) {
                        $hit = true;
                        break;
                    }
                }
                if (!$hit) {
                    $ok = false;
                    break;
                }
            }
            if ($ok) {
                $scored[$row->uuid] = levenshtein(self::norm($term), substr(self::norm($row->name), 0, strlen(self::norm($term)) + 2));
            }
        }
        asort($scored);

        return array_keys($scored);
    }
}
