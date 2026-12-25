<?php
/**
 * Portal Internationalisation & Terminology Substitution Layer.
 *
 * Supports:
 * 1. Discipline-specific & admin-customisable terminology tokens ({venue}, {instructor}, {floor}, etc.)
 * 2. Customisable menu labels (nav_curriculum, nav_club_menu, nav_store, nav_kiosk, nav_instructor_portal)
 * 3. Locale-based string dictionaries in portal/app/lang/{locale}.php
 */

function portal_supported_locales(): array {
    return [
        'en' => 'English',
    ];
}

function portal_locale(): string {
    $loc = strtolower(trim(club_setting('portal_locale', 'en')));
    $supported = portal_supported_locales();
    return isset($supported[$loc]) ? $loc : 'en';
}

function portal_lang_strings(?string $locale = null): array {
    static $cache = [];
    $loc = $locale ?? portal_locale();
    if (isset($cache[$loc])) return $cache[$loc];

    $enFile = APP_ROOT . '/app/lang/en.php';
    $strings = is_readable($enFile) ? (require $enFile) : [];
    if (!is_array($strings)) $strings = [];

    if ($loc !== 'en') {
        $locFile = APP_ROOT . '/app/lang/' . basename($loc) . '.php';
        if (is_readable($locFile)) {
            $override = require $locFile;
            if (is_array($override)) {
                $strings = array_merge($strings, $override);
            }
        }
    }
    return $cache[$loc] = $strings;
}

function portal_term_tokens(): array {
    $venue = club_setting('term_venue', 'Club');
    $instructor = club_setting('term_instructor', 'Coach');
    $instructors = club_setting('term_instructors', 'Coaches');
    $floor = club_setting('term_floor', 'mats');
    $member = club_setting('term_member', 'Student');
    $members = club_setting('term_members', 'Students');
    $bout = club_setting('term_bout', 'Match');
    $sparring = club_setting('term_sparring', 'Sparring');

    return [
        'venue' => $venue,
        'venue_lower' => strtolower($venue),
        'instructor' => $instructor,
        'instructor_lower' => strtolower($instructor),
        'instructors' => $instructors,
        'instructors_lower' => strtolower($instructors),
        'floor' => $floor,
        'floor_uc' => ucfirst($floor),
        'member' => $member,
        'member_lower' => strtolower($member),
        'members' => $members,
        'members_lower' => strtolower($members),
        'bout' => $bout,
        'bout_lower' => strtolower($bout),
        'sparring' => $sparring,
        'sparring_lower' => strtolower($sparring),
    ];
}

function portal_interpolate(string $text, array $vars = []): string {
    $tokens = array_merge(portal_term_tokens(), $vars);
    $replace = [];
    foreach ($tokens as $k => $v) {
        $replace['{' . $k . '}'] = (string)$v;
    }
    return strtr($text, $replace);
}

function term(string $key, ?string $fallback = null): string {
    $val = club_setting($key, $fallback ?? '');
    if ($val === '') {
        $tokens = portal_term_tokens();
        $val = $tokens[$key] ?? ($fallback ?? $key);
    }
    return portal_interpolate($val);
}

function t(string $key, array $vars = [], ?string $fallback = null): string {
    $dict = portal_lang_strings();
    $raw = $dict[$key] ?? ($fallback ?? $key);
    return portal_interpolate((string)$raw, $vars);
}
