<?php
/**
 * Taekwondo Club Manager — Native Curriculum & Reference Libraries (MIT)
 *
 * Covers the Five Tenets & Dojang Etiquette, Kibon (Stances, Blocks, Strikes, Kicks),
 * Taegeuk & Yudanja Poomsae, Kyorugi & Kyokpa (Breaking), and Para-Taekwondo.
 */
declare(strict_types=1);

function tkd_tenets_and_etiquette(): array {
    return [
        'tenets' => [
            ['kr' => '예의 (Ye-Ui)', 'en' => 'Courtesy', 'desc' => 'Show respect to instructors, seniors, training partners, and the dojang.'],
            ['kr' => '염치 (Yom-Chi)', 'en' => 'Integrity', 'desc' => 'Know right from wrong and take responsibility for your actions.'],
            ['kr' => '인내 (In-Nae)', 'en' => 'Perseverance', 'desc' => 'Stay patient and persistent through challenging drills and gradings.'],
            ['kr' => '극기 (Geuk-Gi)', 'en' => 'Self-Control', 'desc' => 'Maintain composure in sparring and never misuse techniques outside the dojang.'],
            ['kr' => '백절불굴 (Baekjeol-Bulgul)', 'en' => 'Indomitable Spirit', 'desc' => 'Face setbacks with quiet courage and keep moving forward.'],
        ],
        'etiquette' => [
            'Bow upon entering and leaving the dojang; bow to the flags/front when stepping onto the mat.',
            'Keep your dobok clean and neat; turn away from the instructor/front if adjusting your uniform or belt.',
            'Address instructors respectfully (Sabumnim / Kyosanim) and respond promptly on command.',
            'Never spar without full protective gear (hogu, headgear, shin/forearm guards, mouthguard, groin guard) and instructor supervision.',
        ],
    ];
}

function tkd_kibon_library(): array {
    return [
        'stances' => [
            'title' => 'Stances (Seogi · 서기)',
            'items' => [
                ['name' => 'Charyeot / Joonbi Seogi', 'en' => 'Attention & Ready Stances', 'grade' => '10th Kup'],
                ['name' => 'Ap Seogi & Ap Kubi', 'en' => 'Walking Stance & Front Stance (long, bent front knee)', 'grade' => '10th Kup'],
                ['name' => 'Juchum Seogi', 'en' => 'Horse-Riding / Sitting Stance', 'grade' => '9th–8th Kup'],
                ['name' => 'Dwit Kubi', 'en' => 'Back Stance (L-stance, 70% rear weight)', 'grade' => '7th–6th Kup'],
                ['name' => 'Beom Seogi & Kkoa Seogi', 'en' => 'Tiger (Cat) Stance & Cross-Legged Stance', 'grade' => '4th–2nd Kup'],
            ],
        ],
        'blocks_strikes' => [
            'title' => 'Blocks & Hand Techniques (Makgi & Jireugi)',
            'items' => [
                ['name' => 'Arae Makgi, Momtong Makgi & Olgul Makgi', 'en' => 'Low, Middle & High Blocks', 'grade' => '10th–9th Kup'],
                ['name' => 'Momtong Jireugi & Dubon Jireugi', 'en' => 'Middle Punch & Double Punch', 'grade' => '10th–8th Kup'],
                ['name' => 'Sonnal Makgi & Hansonnal Makgi', 'en' => 'Double Knife-Hand & Single Knife-Hand Blocks', 'grade' => '7th–6th Kup'],
                ['name' => 'Batangson Makgi, Palkup Chigi & Dung Jumeok', 'en' => 'Palm-Heel Block, Elbow Strike & Backfist', 'grade' => '5th–2nd Kup'],
            ],
        ],
        'kicks' => [
            'title' => 'Kicking Techniques (Chagi · 차기)',
            'items' => [
                ['name' => 'Ap Chagi & Naeryeo Chagi', 'en' => 'Front Snap Kick & Axe Kick', 'grade' => '10th Kup'],
                ['name' => 'Dollyo Chagi', 'en' => 'Roundhouse Kick (180° pivot)', 'grade' => '9th–8th Kup'],
                ['name' => 'Yop Chagi & Bandael Dollyo Chagi', 'en' => 'Side Thrust Kick & Crescent Kick', 'grade' => '8th–6th Kup'],
                ['name' => 'Dwit Chagi & Dwi Huryo Chagi', 'en' => 'Spinning Back Kick & Spinning Hook/Wheel Kick', 'grade' => '5th–3rd Kup'],
                ['name' => 'Twio Chagi (Jumping & 360° Kicks)', 'en' => 'Jumping Front, Side & Tornado Kicks', 'grade' => '2nd Kup – 1st Dan'],
            ],
        ],
    ];
}

function tkd_poomsae_library(): array {
    return [
        ['name' => 'Taegeuk Il Jang (1)', 'meaning' => 'Keon — Heaven & Light', 'grade' => '9th–8th Kup', 'focus' => 'Ap Seogi, Ap Kubi, Arae Makgi, Momtong Jireugi.', 'video_id' => 'WhkjRruCBTo', 'youtube_url' => 'https://www.youtube.com/watch?v=WhkjRruCBTo'],
        ['name' => 'Taegeuk Yi Jang (2)', 'meaning' => 'Tae — Joyfulness', 'grade' => '8th–7th Kup', 'focus' => 'Ap Chagi into high punch, Olgul Makgi.', 'video_id' => 'tGlrUplKHh8', 'youtube_url' => 'https://www.youtube.com/watch?v=tGlrUplKHh8'],
        ['name' => 'Taegeuk Sam Jang (3)', 'meaning' => 'Ri — Fire & Sun', 'grade' => '7th–6th Kup', 'focus' => 'Dwit Kubi, Hansonnal Makgi, double punches.', 'video_id' => 'ksSqKt0UkWo', 'youtube_url' => 'https://www.youtube.com/watch?v=ksSqKt0UkWo'],
        ['name' => 'Taegeuk Sa Jang (4)', 'meaning' => 'Jin — Thunder', 'grade' => '6th–5th Kup', 'focus' => 'Sonnal Makgi, Yop Chagi, Jebipoom Mok Chigi.', 'video_id' => 'Lt917gacJho', 'youtube_url' => 'https://www.youtube.com/watch?v=Lt917gacJho'],
        ['name' => 'Taegeuk Oh Jang (5)', 'meaning' => 'Seon — Wind', 'grade' => '5th–4th Kup', 'focus' => 'Me-jumeok, Palkup Chigi, Kkoa Seogi.', 'video_id' => 'VdqNEAHWCBM', 'youtube_url' => 'https://www.youtube.com/watch?v=VdqNEAHWCBM'],
        ['name' => 'Taegeuk Yuk Jang (6)', 'meaning' => 'Gam — Water', 'grade' => '4th–3rd Kup', 'focus' => 'Dollyo Chagi, Batangson Makgi, continuous flow.', 'video_id' => 'jcBwWo4wN7c', 'youtube_url' => 'https://www.youtube.com/watch?v=jcBwWo4wN7c'],
        ['name' => 'Taegeuk Chil Jang (7)', 'meaning' => 'Gan — Mountain', 'grade' => '3rd–2nd Kup', 'focus' => 'Beom Seogi, Bo-jumeok, knee strike, Gawi Makgi.', 'video_id' => '6FUM1p6qqhQ', 'youtube_url' => 'https://www.youtube.com/watch?v=6FUM1p6qqhQ'],
        ['name' => 'Taegeuk Pal Jang (8)', 'meaning' => 'Gon — Earth', 'grade' => '2nd–1st Kup', 'focus' => 'Double jumping front kick (Twio Ap Chagi), senior rhythm.', 'video_id' => 'Gr_Je2ZkgkI', 'youtube_url' => 'https://www.youtube.com/watch?v=Gr_Je2ZkgkI'],
        ['name' => 'Koryo, Keumgang, Taebaek & Senior Yudanja', 'meaning' => 'Black Belt Forms (1st Dan – 9th Dan)', 'grade' => '1st Dan+', 'focus' => 'High side kicks, Crane stance (Hakdari Seogi), and breath control.', 'video_id' => 'Q4dYdFRbE4U', 'youtube_url' => 'https://www.youtube.com/@kukkiwonpr/search?query=Poomsae'],
    ];
}

function tkd_kyorugi_and_breaking(): array {
    return [
        'scoring' => [
            ['action' => 'Valid Punch to Trunk Protector (Hogu)', 'pts' => '1 pt', 'notes' => 'Straight, forceful punch with proper rotation.'],
            ['action' => 'Valid Kick to Trunk Protector', 'pts' => '2 pts', 'notes' => '4 pts for a valid turning/spinning kick to the trunk.'],
            ['action' => 'Valid Kick to Head', 'pts' => '3 pts', 'notes' => '5 pts for a valid turning/spinning kick to the head.'],
            ['action' => 'Gam-jeom (Penalty)', 'pts' => '+1 pt (Opponent)', 'notes' => 'Awarded for grabbing, falling, stepping out, or attacking below the belt.'],
        ],
        'breaking' => 'Power and speed board breaking (Kyokpa) progresses from basic Ap/Yop Chagi at Senior Kup grades to multi-station & jumping breaks at 1st Dan (Shodan / Il-Dan).',
    ];
}

function adaptive_descriptions_library(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $path = __DIR__ . '/data/adaptive-descriptions.json';
    if (!is_file($path)) {
        return $cache = ['meta' => [], 'pathways' => []];
    }
    $decoded = json_decode((string)file_get_contents($path), true);
    return $cache = is_array($decoded) ? $decoded : ['meta' => [], 'pathways' => []];
}

function all_technique_names(): array {
    $names = [];
    foreach (grades() as $g) {
        foreach ($g['sections'] as $sec) {
            foreach ($sec['items'] as $item) {
                $names[] = $item['label'];
            }
        }
    }
    foreach (tkd_kibon_library() as $cat) {
        foreach ($cat['items'] as $item) {
            $names[] = $item['name'] . ' — ' . $item['en'];
        }
    }
    foreach (tkd_poomsae_library() as $p) {
        $names[] = $p['name'];
    }
    return array_values(array_unique($names));
}
