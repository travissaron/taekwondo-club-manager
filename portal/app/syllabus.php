<?php
/**
 * Taekwondo Club Manager — English-First Grading Syllabus
 * Sovereign standalone curriculum covering Kup & Dan progression:
 * Kibon (Basics), Poomsae (Forms), Kyorugi (Sparring), and Breaking / Self-Defense.
 */
declare(strict_types=1);

/** Five Tenets of Taekwondo (grouped into 3 cards for the dashboard) */
function judo_mottos(): array {
    return [
        'seiryoku' => [
            'kanji' => '예의 · 염치',
            'romaji' => 'Courtesy & Integrity',
            'english' => 'Respect Others & Know Right from Wrong',
            'meaning' => 'Treat instructors, training partners, and opponents with courtesy and uphold personal integrity.',
            'author' => 'Tenets of Taekwondo',
        ],
        'jita' => [
            'kanji' => '인내 · 극기',
            'romaji' => 'Perseverance & Self-Control',
            'english' => 'Patience Under Effort & Composure Under Pressure',
            'meaning' => 'Overcome technical challenges through steady practice while maintaining complete self-control.',
            'author' => 'Tenets of Taekwondo',
        ],
        'fukuda' => [
            'kanji' => '백절불굴',
            'romaji' => 'Indomitable Spirit',
            'english' => 'Courage & Conviction in Every Challenge',
            'meaning' => 'Stand firm with quiet confidence and never give up on personal growth.',
            'author' => 'Tenets of Taekwondo',
        ],
    ];
}

/** Complete Taekwondo Kup & Dan Progression (English-first) */
function grades(): array {
    static $grades = null;
    if ($grades) return $grades;

    $grades = [
        'foundations' => [
            'slug' => 'foundations',
            'level' => 0,
            'name' => '10th Kup (White Belt — Foundations)',
            'japanese' => '10급 · 백대',
            'belt' => 'White Belt',
            'belt_color' => '#E8EEEC',
            'belt_text' => '#0D1E1C',
            'min_time' => 'Introductory',
            'points_required' => 0,
            'equivalency' => '10th Kup White Belt — Tenets, stances, basic punches, blocks & front kick',
            'purpose' => 'Dojang etiquette, attention/ready stances, basic blocks, straight punch, and front snap kick.',
            'intro' => 'White belt establishes posture, bowing etiquette, and clean foundational mechanics.',
            'sections' => [
                'etiquette' => [
                    'title' => 'Dojang Etiquette & Tenets',
                    'intro' => 'Respectful conduct and uniform care.',
                    'items' => [
                        't01' => ['label' => 'Five Tenets of Taekwondo', 'sub' => 'Courtesy, Integrity, Perseverance, Self-Control, Indomitable Spirit.'],
                        't02' => ['label' => 'Dobok & Belt Care — Wearing and tying the belt', 'sub' => 'Clean uniform, bowing when entering/leaving the mat.'],
                        't03' => ['label' => 'Attention (Charyeot), Bow (Gyeongnye) & Ready Stance (Joonbi)', 'sub' => 'Crisp posture and focus on command.'],
                    ],
                ],
                'basics' => [
                    'title' => 'Basic Stances, Blocks & Kicks',
                    'intro' => 'Core movements for 9th Kup promotion.',
                    'items' => [
                        't04' => ['label' => 'Walking Stance (Ap Seogi) & Front Stance (Ap Kubi)', 'sub' => 'Balanced weight distribution and straight rear leg in Ap Kubi.'],
                        't05' => ['label' => 'Low Block, Middle Punch & High Block', 'sub' => 'Chambering at the hip and clean rotation at impact.'],
                        't06' => ['label' => 'Front Snap Kick (Ap Chagi) & Axe Kick (Naeryeo Chagi)', 'sub' => 'High chamber, ball-of-foot extension, controlled recoil.'],
                    ],
                ],
            ],
        ],

        '9th-kup' => [
            'slug' => '9th-kup',
            'level' => 1,
            'name' => '9th Kup (Yellow Stripe)',
            'japanese' => '9급',
            'belt' => 'Yellow Stripe',
            'belt_color' => '#F3D27A',
            'belt_text' => '#1A180E',
            'min_time' => 'Minimum 2–3 months',
            'points_required' => 0,
            'equivalency' => '9th Kup — Kibon Poomsae & Roundhouse Kick',
            'purpose' => 'Basic form coordination, roundhouse kick pivot, and one-step partner drills.',
            'intro' => 'Yellow stripe introduces your first formal pattern and pivoting kicks.',
            'sections' => [
                'forms' => [
                    'title' => 'Basics & Pattern',
                    'intro' => 'Coordination in motion.',
                    'items' => [
                        't9_01' => ['label' => 'Taegeuk Il Jang (Form 1) — First Half or Basic Form', 'sub' => 'Clean turns, Ap Seogi & Ap Kubi transitions.'],
                        't9_02' => ['label' => 'Roundhouse Kick (Dollyo Chagi) — Pad & Air', 'sub' => '180° pivot on supporting foot, instep contact.'],
                        't9_03' => ['label' => 'Basic One-Step Defense (Hanbon Kyorugi)', 'sub' => 'Distance, block, and counter-punch.'],
                    ],
                ],
            ],
        ],

        '8th-kup' => [
            'slug' => '8th-kup',
            'level' => 2,
            'name' => '8th Kup (Yellow Belt)',
            'japanese' => '8급 · 황대',
            'belt' => 'Yellow Belt',
            'belt_color' => '#E5A918',
            'belt_text' => '#1A180E',
            'min_time' => 'Minimum 3 months',
            'points_required' => 0,
            'equivalency' => '8th–7th Kup Yellow Belt — Taegeuk 1–2 & Side Kick',
            'purpose' => 'Taegeuk Il Jang & Yi Jang, side kick mechanics, and introductory sparring footwork.',
            'intro' => 'Yellow belt develops lateral balance, side kicks, and structured sparring movement.',
            'sections' => [
                'poomsae' => [
                    'title' => 'Poomsae & Kicking',
                    'intro' => 'Taegeuk forms and kicking control.',
                    'items' => [
                        't8_01' => ['label' => 'Taegeuk Il Jang (1) & Taegeuk Yi Jang (2)', 'sub' => 'Accurate stances, high blocks, and rising front kicks.'],
                        't8_02' => ['label' => 'Side Kick (Yeop Chagi) & Back Stance (Dwit Kubi)', 'sub' => 'Chambering across the body and striking with the heel/blade.'],
                        't8_03' => ['label' => 'Sparring Footwork & Guard (Bouncing, Slide, Switch)', 'sub' => 'Staying light on the balls of the feet.'],
                    ],
                ],
            ],
        ],

        '6th-kup' => [
            'slug' => '6th-kup',
            'level' => 3,
            'name' => '6th Kup (Green Belt)',
            'japanese' => '6급 · 녹대',
            'belt' => 'Green Belt',
            'belt_color' => '#1F8A4D',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 4–6 months',
            'points_required' => 0,
            'equivalency' => '6th–5th Kup Green Belt — Taegeuk 3–4, Back Kick & Free Sparring',
            'purpose' => 'Knife-hand blocks, spinning back kick, Taegeuk 3–4, and controlled Kyorugi rounds.',
            'intro' => 'Green belt combines rotational kicks with multi-direction Poomsae.',
            'sections' => [
                'poomsae' => [
                    'title' => 'Poomsae, Kyorugi & Combinations',
                    'intro' => 'Intermediate forms and live sparring.',
                    'items' => [
                        't6_01' => ['label' => 'Taegeuk Sam Jang (3) & Taegeuk Sa Jang (4)', 'sub' => 'Knife-hand blocks (Sonnal Makgi) and side-kick combinations.'],
                        't6_02' => ['label' => 'Spinning Back Kick (Dwit Chagi)', 'sub' => 'Spot target over the shoulder and drive straight with the heel.'],
                        't6_03' => ['label' => '2-Minute Controlled Kyorugi Sparring Rounds', 'sub' => 'Counter-kicking, ring awareness, and clean scoring targets.'],
                    ],
                ],
            ],
        ],

        '4th-kup' => [
            'slug' => '4th-kup',
            'level' => 4,
            'name' => '4th Kup (Blue Belt)',
            'japanese' => '4급 · 청대',
            'belt' => 'Blue Belt',
            'belt_color' => '#2563EB',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 6 months',
            'points_required' => 0,
            'equivalency' => '4th–3rd Kup Blue Belt — Taegeuk 5–6 & Spinning Hook Kick',
            'purpose' => 'Advanced Poomsae (Taegeuk 5–6), elbow/backfist strikes, spinning hook kick, and board breaking.',
            'intro' => 'Blue belt introduces dynamic spinning kicks, double-kick combinations, and power breaking.',
            'sections' => [
                'poomsae' => [
                    'title' => 'Senior Kup Poomsae & Kyorugi',
                    'intro' => 'Precision, speed, and tactical sparring.',
                    'items' => [
                        't4_01' => ['label' => 'Taegeuk O Jang (5) & Taegeuk Yuk Jang (6)', 'sub' => 'Elbow strikes, hammerfist, and twisting high blocks.'],
                        't4_02' => ['label' => 'Spinning Hook Kick (Bandae Dollyo Chagi) & Double Kicks', 'sub' => 'Controlled head-height arc and clean balance recovery.'],
                        't4_03' => ['label' => 'Board Breaking (Gyeokpa) — Side or Back Kick', 'sub' => 'Proper alignment, target focus, and follow-through.'],
                    ],
                ],
            ],
        ],

        '2nd-kup' => [
            'slug' => '2nd-kup',
            'level' => 5,
            'name' => '2nd Kup (Red Belt)',
            'japanese' => '2급 · 홍대',
            'belt' => 'Red Belt',
            'belt_color' => '#C0392B',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 6–9 months',
            'points_required' => 0,
            'equivalency' => '2nd–1st Kup Red Belt — Taegeuk 7–8 & Jumping Kicks',
            'purpose' => 'Pre-Black Belt mastery: Taegeuk Chil Jang & Pal Jang, jumping kicks, and tactical sparring.',
            'intro' => 'Red belt signals readiness for Black Belt preparation—requiring sharp forms, power, and leadership.',
            'sections' => [
                'poomsae' => [
                    'title' => 'Pre-Dan Poomsae, Breaking & Sparring',
                    'intro' => 'Completing the Taegeuk series.',
                    'items' => [
                        't2_01' => ['label' => 'Taegeuk Chil Jang (7) & Taegeuk Pal Jang (8)', 'sub' => 'Tiger stance (Beom Seogi), double jumping front kick, and rhythm.'],
                        't2_02' => ['label' => 'Jumping Spinning Kick (Twio Dwit / Bandae Dollyo Chagi)', 'sub' => 'Explosive vertical lift and clean landing.'],
                        't2_03' => ['label' => 'Multi-Round Kyorugi & Self-Defense Combinations', 'sub' => 'Adapting to taller/shorter opponents and grab escapes.'],
                    ],
                ],
            ],
        ],

        '1st-dan' => [
            'slug' => '1st-dan',
            'level' => 6,
            'name' => '1st Dan / Poom (Black Belt)',
            'japanese' => '1단 · 흑대',
            'belt' => 'Black Belt',
            'belt_color' => '#14171A',
            'belt_text' => '#FFFFFF',
            'min_time' => 'Minimum 6–12 months at 1st Kup',
            'points_required' => 0,
            'equivalency' => '1st Dan (Black Belt) Examination Standard',
            'purpose' => 'Koryo Poomsae, full Taegeuk mastery, multi-station breaking, Kyorugi, and mentoring.',
            'intro' => '1st Dan represents mastery of all Kup fundamentals and the beginning of Black Belt study.',
            'sections' => [
                'dan' => [
                    'title' => 'Black Belt Poomsae, Breaking & Leadership',
                    'intro' => 'Kukkiwon-aligned Black Belt assessment.',
                    'items' => [
                        'td_01' => ['label' => 'Koryo Poomsae + Random Taegeuk 1–8 Selection', 'sub' => 'Side-kick precision, breathing control, and commanding presence.'],
                        'td_02' => ['label' => 'Multi-Station Board Breaking (Power & Speed/Jump)', 'sub' => 'Demonstrating both hand and kicking breaking techniques.'],
                        'td_03' => ['label' => '3-Round Kyorugi & Assistant Instructor Hours', 'sub' => 'Clean sportsmanship and mentoring junior Kup students.'],
                    ],
                ],
            ],
        ],
    ];

    return $grades;
}

function all_belt_ranks(): array {
    return [
        'white' => '10th Kup (White Belt)',
        '9th-kup' => '9th Kup (Yellow Stripe)',
        '8th-kup' => '8th–7th Kup (Yellow Belt)',
        '6th-kup' => '6th–5th Kup (Green Belt)',
        '4th-kup' => '4th–3rd Kup (Blue Belt)',
        '2nd-kup' => '2nd–1st Kup (Red Belt)',
        '1st-dan' => '1st Dan / Poom (Black Belt)',
        '2nd-dan' => '2nd Dan (Black Belt)',
        '3rd-dan' => '3rd Dan (Black Belt)',
        '4th-dan' => '4th Dan (Master Instructor)',
    ];
}

function grade_get(string $slug): ?array {
    if ($slug === 'white') $slug = 'foundations';
    if (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $slug)) $slug = '1st-dan';
    return grades()[$slug] ?? null;
}

function user_grade_context(string $beltRank): array {
    $all = array_keys(grades());
    if ($beltRank === 'white') {
        $currentSlug = 'foundations';
    } elseif (preg_match('/^(?:[2-9]|10)th-dan$|^(?:2nd|3rd)-dan$/', $beltRank)) {
        $currentSlug = '1st-dan';
    } elseif (isset(grades()[$beltRank])) {
        $currentSlug = $beltRank;
    } else {
        $currentSlug = 'foundations';
    }
    $idx = array_search($currentSlug, $all, true);
    if ($idx === false) $idx = 0;
    $nextSlug = ($idx < count($all) - 1) ? $all[$idx + 1] : $currentSlug;
    $prevSlug = ($idx > 0) ? $all[$idx - 1] : null;
    return [
        'current_slug' => $currentSlug,
        'current_grade' => grade_get($currentSlug),
        'next_slug' => $nextSlug,
        'next_grade' => grade_get($nextSlug),
        'prev_slug' => $prevSlug,
        'prev_grade' => $prevSlug ? grade_get($prevSlug) : null,
    ];
}

function gokyo_no_waza(): array {
    return [];
}

function katame_waza_library(): array {
    return [];
}

function documents(): array {
    return [
        [
            'slug' => 'tkd-syllabus',
            'title' => 'Taekwondo Grading Syllabus & Poomsae Guide',
            'category' => 'Syllabus',
            'filename' => 'Dojo-Grading-Syllabus.pdf',
            'description' => 'Complete Kup and Dan grading requirements, Poomsae list, and breaking standards.',
        ],
        [
            'slug' => 'code-of-conduct',
            'title' => 'Dojang Tenets & Member Code of Conduct',
            'category' => 'Club Policy',
            'filename' => 'Dojo-Code-of-Conduct.pdf',
            'description' => 'Dojang etiquette, protective sparring gear rules, and safety policy.',
        ],
    ];
}

function judo_terminology(): array {
    return [
        ['jp' => '도장', 'rom' => 'Dojang', 'en' => 'Taekwondo training hall'],
        ['jp' => '도복', 'rom' => 'Dobok', 'en' => 'Taekwondo training uniform'],
        ['jp' => '품새', 'rom' => 'Poomsae', 'en' => 'Formal choreographed patterns / forms'],
        ['jp' => '겨루기', 'rom' => 'Kyorugi', 'en' => 'Free sparring / competition'],
        ['jp' => '격파', 'rom' => 'Gyeokpa', 'en' => 'Board / power breaking'],
        ['jp' => '차렷', 'rom' => 'Charyeot', 'en' => 'Attention stance'],
        ['jp' => '경례', 'rom' => 'Gyeongnye', 'en' => 'Bow'],
        ['jp' => '준비', 'rom' => 'Joonbi', 'en' => 'Ready stance'],
        ['jp' => '시작', 'rom' => 'Sijak', 'en' => 'Begin'],
        ['jp' => '그만', 'rom' => 'Geuman', 'en' => 'Stop / Finish'],
        ['jp' => '앞차기', 'rom' => 'Ap Chagi', 'en' => 'Front snap kick'],
        ['jp' => '돌려차기', 'rom' => 'Dollyo Chagi', 'en' => 'Roundhouse kick'],
        ['jp' => '옆차기', 'rom' => 'Yeop Chagi', 'en' => 'Side thrust kick'],
        ['jp' => '뒤차기', 'rom' => 'Dwit Chagi', 'en' => 'Spinning back kick'],
        ['jp' => '내려차기', 'rom' => 'Naeryeo Chagi', 'en' => 'Axe kick'],
    ];
}

function grade_total_items(string $slug): int {
    $g = grade_get($slug);
    if (!$g) return 0;
    $count = 0;
    foreach ($g['sections'] as $sec) {
        $count += count($sec['items']);
    }
    return $count;
}

function grade_progress_stats(int $userId, string $slug): array {
    $g = grade_get($slug);
    if (!$g) return ['done' => 0, 'failed' => 0, 'total' => 0, 'pct' => 0];
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach ($g['sections'] as $sec) {
        foreach ($sec['items'] as $key => $item) {
            $total++;
            if (isset($userProgress[$key])) {
                if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                    $failed++;
                } else {
                    $done++;
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}

function overall_progress_stats(int $userId): array {
    $userProgress = user_progress_all($userId);
    $total = 0;
    $done = 0;
    $failed = 0;
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $key => $item) {
                $total++;
                if (isset($userProgress[$key])) {
                    if (($userProgress[$key]['status'] ?? 'passed') === 'failed') {
                        $failed++;
                    } else {
                        $done++;
                    }
                }
            }
        }
    }
    $pct = $total > 0 ? (int)round(($done / $total) * 100) : 0;
    return ['done' => $done, 'failed' => $failed, 'total' => $total, 'pct' => $pct];
}
