<?php
/**
 * Judo Tora Ryu Grading & Training Portal — Database layer
 * SQLite with PDO, WAL mode, foreign keys, and multi-discipline extensibility.
 */
declare(strict_types=1);

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;

    $dsn = env('JUDO_DB_DSN');
    if (!$dsn) {
        $dir = APP_ROOT . '/data';
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        $dsn = 'sqlite:' . $dir . '/taekwondo.sqlite';
    }

    $pdo = new PDO($dsn, env('JUDO_DB_USER'), env('JUDO_DB_PASSWORD'), [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    if (str_starts_with($dsn, 'sqlite:')) {
        $pdo->exec('PRAGMA journal_mode=WAL');
        $pdo->exec('PRAGMA foreign_keys=ON');
        $pdo->exec('PRAGMA busy_timeout=5000');
    }

    return $pdo;
}

function db_has_column(PDO $db, string $table, string $column): bool {
    $stmt = $db->query("PRAGMA table_info($table)");
    foreach ($stmt->fetchAll() as $col) {
        if (strcasecmp($col['name'], $column) === 0) return true;
    }
    return false;
}

function db_migrate(): void {
    $db = db();

    $db->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE,
        role TEXT NOT NULL DEFAULT 'member',
        is_sensei INTEGER NOT NULL DEFAULT 0,
        sensei_type TEXT,
        teaching_groups TEXT,
        wwcc_number TEXT,
        wwcc_expiry TEXT,
        rank_credentials TEXT,
        credentials_json TEXT,
        dob TEXT,
        age_group TEXT DEFAULT 'Adults (Senior)',
        mon_rank TEXT,
        emergency_contact_name TEXT,
        emergency_contact_phone TEXT,
        medical_notes TEXT,
        kiosk_pin TEXT,
        kiosk_login_enabled INTEGER NOT NULL DEFAULT 0,
        discipline_ranks TEXT,
        advanced_track INTEGER NOT NULL DEFAULT 0,
        photo_path TEXT,
        hanko_path TEXT,
        signature_path TEXT,
        discipline TEXT NOT NULL DEFAULT 'judo',
        external_id TEXT,
        current_weight_kg REAL,
        target_weight_class TEXT,
        tora_ryu_start_date TEXT,
        judo_start_date TEXT,
        previous_senseis TEXT,
        profile_notes TEXT,
        password_hash TEXT,
        belt_rank TEXT NOT NULL DEFAULT 'white',
        member_no TEXT,
        invite_token TEXT UNIQUE,
        invite_expires TEXT,
        status TEXT NOT NULL DEFAULT 'active',
        certified_at TEXT,
        certified_by INTEGER,
        certificate_code TEXT,
        created_at TEXT NOT NULL,
        last_login_at TEXT
    )");

    // Safe column migrations for existing databases
    $newUserCols = [
        'is_sensei' => "INTEGER NOT NULL DEFAULT 0",
        'sensei_type' => "TEXT",
        'teaching_groups' => "TEXT",
        'wwcc_number' => "TEXT",
        'wwcc_expiry' => "TEXT",
        'rank_credentials' => "TEXT",
        'credentials_json' => "TEXT",
        'dob' => "TEXT",
        'age_group' => "TEXT DEFAULT 'Adults (Senior)'",
        'mon_rank' => "TEXT",
        'emergency_contact_name' => "TEXT",
        'emergency_contact_phone' => "TEXT",
        'medical_notes' => "TEXT",
        'kiosk_pin' => "TEXT",
        'kiosk_login_enabled' => "INTEGER NOT NULL DEFAULT 0",
        'discipline_ranks' => "TEXT",
        'advanced_track' => "INTEGER NOT NULL DEFAULT 0",
        'photo_path' => "TEXT",
        'hanko_path' => "TEXT",
        'signature_path' => "TEXT",
        'discipline' => "TEXT NOT NULL DEFAULT 'judo'",
        'external_id' => "TEXT",
        'current_weight_kg' => "REAL",
        'target_weight_class' => "TEXT",
        'tora_ryu_start_date' => "TEXT",
        'judo_start_date' => "TEXT",
        'previous_senseis' => "TEXT",
        'profile_notes' => "TEXT",
    ];
    foreach ($newUserCols as $col => $def) {
        if (!db_has_column($db, 'users', $col)) {
            $db->exec("ALTER TABLE users ADD COLUMN $col $def");
        }
    }

    $db->exec("CREATE TABLE IF NOT EXISTS login_attempts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        scope TEXT NOT NULL,
        attempt_key TEXT NOT NULL,
        ip TEXT NOT NULL,
        attempted_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS idx_login_attempts_lookup ON login_attempts(scope, attempt_key, ip, attempted_at)");

    $db->exec("CREATE TABLE IF NOT EXISTS role_requests (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL,
        requested_by INTEGER NOT NULL,
        request_type TEXT NOT NULL DEFAULT 'is_sensei',
        status TEXT NOT NULL DEFAULT 'pending',
        reviewed_by INTEGER,
        reviewed_at TEXT,
        created_at TEXT NOT NULL
    )");

    // Normalize legacy roles: 'student' -> 'member', and ensure 'sensei' or 'admin' have is_sensei flag if appropriate
    $db->exec("UPDATE users SET role = 'member' WHERE role = 'student'");
    $db->exec("UPDATE users SET is_sensei = 1 WHERE role = 'sensei' AND is_sensei = 0");
    // Promote primary account (#1) to admin + sensei if currently sensei
    $db->exec("UPDATE users SET role = 'admin', is_sensei = 1, sensei_type = COALESCE(sensei_type, 'coach'), teaching_groups = COALESCE(teaching_groups, 'All') WHERE id = 1 AND role = 'sensei'");

    $db->exec("CREATE TABLE IF NOT EXISTS progress (
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        item_key TEXT NOT NULL,
        completed_at TEXT NOT NULL,
        source TEXT NOT NULL DEFAULT 'member',
        status TEXT NOT NULL DEFAULT 'passed',
        sensei_id INTEGER,
        notes TEXT,
        PRIMARY KEY (user_id, item_key)
    )");

    if (!db_has_column($db, 'progress', 'status')) {
        $db->exec("ALTER TABLE progress ADD COLUMN status TEXT NOT NULL DEFAULT 'passed'");
    }

    $db->exec("CREATE INDEX IF NOT EXISTS progress_user_idx ON progress(user_id)");

    $db->exec("CREATE TABLE IF NOT EXISTS events (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER,
        actor_id INTEGER,
        type TEXT NOT NULL,
        detail TEXT,
        ip TEXT,
        created_at TEXT NOT NULL
    )");

    $db->exec("CREATE INDEX IF NOT EXISTS events_user_idx ON events(user_id, created_at)");

    $db->exec("CREATE TABLE IF NOT EXISTS user_fields (
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        key TEXT NOT NULL,
        value TEXT,
        PRIMARY KEY (user_id, key)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS grade_certifications (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        grade_slug TEXT NOT NULL,
        belt_name TEXT NOT NULL,
        mon_rank TEXT,
        outcome TEXT NOT NULL DEFAULT 'passed',
        is_advanced INTEGER NOT NULL DEFAULT 0,
        kata_performed TEXT,
        certified_at TEXT NOT NULL,
        certified_by INTEGER REFERENCES users(id),
        certificate_code TEXT NOT NULL,
        examiner_name TEXT,
        notes TEXT,
        failure_details TEXT
    )");

    $newCertCols = [
        'mon_rank' => "TEXT",
        'outcome' => "TEXT NOT NULL DEFAULT 'passed'",
        'is_advanced' => "INTEGER NOT NULL DEFAULT 0",
        'kata_performed' => "TEXT",
        'failure_details' => "TEXT",
    ];
    foreach ($newCertCols as $col => $def) {
        if (!db_has_column($db, 'grade_certifications', $col)) {
            $db->exec("ALTER TABLE grade_certifications ADD COLUMN $col $def");
        }
    }

    $db->exec("CREATE INDEX IF NOT EXISTS cert_user_idx ON grade_certifications(user_id)");
    $db->exec("CREATE INDEX IF NOT EXISTS cert_code_idx ON grade_certifications(certificate_code)");

    // Fight Record table (supports traditional & modern scoring + versioned ruleset + participation points, decoupled from Contest Pathway points)
    $db->exec("CREATE TABLE IF NOT EXISTS fight_records (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        discipline TEXT NOT NULL DEFAULT 'judo',
        ruleset TEXT NOT NULL DEFAULT 'IJF',
        ruleset_version TEXT,
        event_level TEXT NOT NULL DEFAULT 'Club',
        division TEXT,
        weight_kg REAL,
        opponent_weight_kg REAL,
        bout_date TEXT NOT NULL,
        competition TEXT NOT NULL,
        user_rank TEXT,
        opponent TEXT NOT NULL,
        opponent_rank TEXT,
        opponent_club TEXT,
        outcome TEXT NOT NULL,
        result_method TEXT NOT NULL,
        winning_technique TEXT,
        match_time TEXT,
        bout_points INTEGER NOT NULL DEFAULT 0,
        modified_points INTEGER NOT NULL DEFAULT 0,
        participation_points INTEGER NOT NULL DEFAULT 0,
        repeat_opponent_zeroed INTEGER NOT NULL DEFAULT 0,
        notes TEXT,
        recorded_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL
    )");
    $newFightCols = [
        'ruleset' => "TEXT NOT NULL DEFAULT 'IJF'",
        'ruleset_version' => "TEXT",
        'event_level' => "TEXT NOT NULL DEFAULT 'Club'",
        'division' => "TEXT",
        'weight_kg' => "REAL",
        'opponent_weight_kg' => "REAL",
        'user_rank' => "TEXT",
        'opponent_rank' => "TEXT",
        'opponent_club' => "TEXT",
        'modified_points' => "INTEGER NOT NULL DEFAULT 0",
        'winning_technique' => "TEXT",
        'match_time' => "TEXT",
        'repeat_opponent_zeroed' => "INTEGER NOT NULL DEFAULT 0",
    ];
    foreach ($newFightCols as $col => $def) {
        if (!db_has_column($db, 'fight_records', $col)) {
            $db->exec("ALTER TABLE fight_records ADD COLUMN $col $def");
        }
    }
    $db->exec("CREATE INDEX IF NOT EXISTS fight_user_idx ON fight_records(user_id, bout_date DESC)");

    // Training Log table (Dojo attendance, Kiosk check-in, Randori, Kata, Weights, Running, Cross-training)
    $db->exec("CREATE TABLE IF NOT EXISTS training_logs (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        discipline TEXT NOT NULL DEFAULT 'judo',
        log_date TEXT NOT NULL,
        activity_type TEXT NOT NULL,
        title TEXT NOT NULL,
        location TEXT,
        duration_mins INTEGER NOT NULL DEFAULT 60,
        intensity TEXT DEFAULT 'Moderate',
        user_weight_kg REAL,
        load_kg REAL,
        sets INTEGER,
        reps INTEGER,
        volume_load_kg REAL,
        rpe INTEGER,
        exercises_json TEXT,
        notes TEXT,
        verified_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL
    )");
    $newTrainingCols = [
        'location' => "TEXT",
        'user_weight_kg' => "REAL",
        'load_kg' => "REAL",
        'sets' => "INTEGER",
        'reps' => "INTEGER",
        'volume_load_kg' => "REAL",
        'rpe' => "INTEGER",
        'exercises_json' => "TEXT",
    ];
    foreach ($newTrainingCols as $col => $def) {
        if (!db_has_column($db, 'training_logs', $col)) {
            $db->exec("ALTER TABLE training_logs ADD COLUMN $col $def");
        }
    }
    $db->exec("CREATE INDEX IF NOT EXISTS training_user_idx ON training_logs(user_id, log_date DESC)");

    // Performance Characteristics & Body Weight / Strength Benchmarks
    $db->exec("CREATE TABLE IF NOT EXISTS performance_metrics (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        recorded_date TEXT NOT NULL,
        category TEXT NOT NULL DEFAULT 'Strength',
        metric_name TEXT NOT NULL,
        value REAL NOT NULL,
        unit TEXT NOT NULL DEFAULT 'kg',
        user_weight_kg REAL,
        relative_to_bw REAL,
        includes_bw INTEGER NOT NULL DEFAULT 0,
        notes TEXT,
        training_log_id INTEGER REFERENCES training_logs(id) ON DELETE CASCADE,
        recorded_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS perf_user_idx ON performance_metrics(user_id, recorded_date DESC)");
    $db->exec("CREATE INDEX IF NOT EXISTS perf_log_idx ON performance_metrics(training_log_id)");

    // Portal-wide settings (e.g. Global Kiosk PIN)
    $db->exec("CREATE TABLE IF NOT EXISTS portal_settings (
        setting_key TEXT PRIMARY KEY,
        setting_value TEXT,
        updated_at TEXT NOT NULL
    )");

    // Kiosk post-sign-in session feedback
    $db->exec("CREATE TABLE IF NOT EXISTS kiosk_feedback (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        training_log_id INTEGER,
        rating TEXT NOT NULL,
        comment TEXT,
        want_contact INTEGER NOT NULL DEFAULT 0,
        handled_by INTEGER REFERENCES users(id),
        handled_at TEXT,
        created_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS kiosk_fb_created_idx ON kiosk_feedback(created_at DESC)");

    // Current Techniques Working On (Focus Tracker)
    $db->exec("CREATE TABLE IF NOT EXISTS working_techniques (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        start_date TEXT NOT NULL,
        end_date TEXT,
        title TEXT NOT NULL,
        description TEXT,
        objective TEXT,
        result TEXT NOT NULL DEFAULT 'in_progress',
        created_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS work_tech_user_idx ON working_techniques(user_id, start_date DESC)");

    // Reflective Journal per Profile
    $db->exec("CREATE TABLE IF NOT EXISTS reflective_journals (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        entry_date TEXT NOT NULL,
        title TEXT NOT NULL,
        mood TEXT,
        content TEXT NOT NULL,
        shared_with_sensei INTEGER NOT NULL DEFAULT 1,
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS journal_user_idx ON reflective_journals(user_id, entry_date DESC)");

    // Injury & Interventions Log per Profile
    $db->exec("CREATE TABLE IF NOT EXISTS injuries (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        injury_date TEXT NOT NULL,
        body_area TEXT NOT NULL,
        injury_type TEXT,
        severity TEXT NOT NULL DEFAULT 'Mild',
        mat_restrictions TEXT,
        interventions TEXT,
        cleared_date TEXT,
        status TEXT NOT NULL DEFAULT 'Active',
        recorded_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS injuries_user_idx ON injuries(user_id, injury_date DESC)");

    // Video / Photo Gallery with Sharing & Commentary
    $db->exec("CREATE TABLE IF NOT EXISTS gallery_items (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        title TEXT NOT NULL,
        media_type TEXT NOT NULL DEFAULT 'photo',
        file_path TEXT,
        youtube_url TEXT,
        caption TEXT,
        visibility TEXT NOT NULL DEFAULT 'sensei',
        created_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS gallery_user_idx ON gallery_items(user_id, id DESC)");

    $db->exec("CREATE TABLE IF NOT EXISTS gallery_comments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        gallery_item_id INTEGER NOT NULL REFERENCES gallery_items(id) ON DELETE CASCADE,
        author_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        timestamp_label TEXT,
        comment TEXT NOT NULL,
        created_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS gallery_comments_item_idx ON gallery_comments(gallery_item_id, id ASC)");

    // Session Plan Templates & Session Plans (Group & Individual, Plan vs Actual)
    $db->exec("CREATE TABLE IF NOT EXISTS session_plan_templates (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL UNIQUE,
        category TEXT NOT NULL,
        drills_text TEXT NOT NULL,
        created_at TEXT NOT NULL
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS session_plans (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        scope TEXT NOT NULL DEFAULT 'group',
        target_group TEXT,
        user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
        template_id INTEGER REFERENCES session_plan_templates(id) ON DELETE SET NULL,
        plan_date TEXT NOT NULL,
        title TEXT NOT NULL,
        planned_drills TEXT NOT NULL,
        actual_drills TEXT,
        outcome_notes TEXT,
        status TEXT NOT NULL DEFAULT 'Planned',
        created_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS session_plans_date_idx ON session_plans(plan_date DESC, id DESC)");

    // Periodic Reviews (Group & Individual, Self-Serve + Sensei, Compare Last Review)
    $db->exec("CREATE TABLE IF NOT EXISTS periodic_reviews (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        scope TEXT NOT NULL DEFAULT 'individual',
        target_group TEXT,
        user_id INTEGER REFERENCES users(id) ON DELETE CASCADE,
        review_date TEXT NOT NULL,
        goals TEXT NOT NULL,
        current_level TEXT,
        steps_to_achieve TEXT,
        what_needs_work TEXT,
        created_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS reviews_user_idx ON periodic_reviews(user_id, review_date DESC, id DESC)");

    // Events Manager, Registrations & Recurring Class Calendar
    $db->exec("CREATE TABLE IF NOT EXISTS dojo_events (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        event_type TEXT NOT NULL DEFAULT 'Club Event',
        event_date TEXT NOT NULL,
        end_date TEXT,
        start_time TEXT,
        end_time TEXT,
        location TEXT,
        description TEXT,
        max_participants INTEGER,
        registration_open INTEGER NOT NULL DEFAULT 1,
        created_by INTEGER REFERENCES users(id),
        created_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS dojo_events_date_idx ON dojo_events(event_date ASC)");

    $db->exec("CREATE TABLE IF NOT EXISTS event_registrations (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        event_id INTEGER NOT NULL REFERENCES dojo_events(id) ON DELETE CASCADE,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        status TEXT NOT NULL DEFAULT 'Registered',
        division_notes TEXT,
        registered_at TEXT NOT NULL,
        UNIQUE(event_id, user_id)
    )");

    $db->exec("CREATE TABLE IF NOT EXISTS recurring_classes (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL,
        day_of_week INTEGER NOT NULL,
        start_time TEXT NOT NULL,
        end_time TEXT NOT NULL,
        location TEXT,
        cohort TEXT,
        instructor TEXT,
        active INTEGER NOT NULL DEFAULT 1
    )");

    // Store Products & Orders (Dolibarr + Stripe Integrated)
    $db->exec("CREATE TABLE IF NOT EXISTS store_products (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        category TEXT NOT NULL DEFAULT 'Merch',
        billing_type TEXT NOT NULL DEFAULT 'one_off',
        billing_interval TEXT,
        price_aud REAL NOT NULL DEFAULT 0,
        dolibarr_product_id INTEGER,
        dolibarr_test_product_id INTEGER,
        dolibarr_prod_product_id INTEGER,
        description TEXT,
        active INTEGER NOT NULL DEFAULT 1,
        created_at TEXT NOT NULL,
        updated_at TEXT NOT NULL
    )");

    foreach (['dolibarr_test_product_id' => 'INTEGER', 'dolibarr_prod_product_id' => 'INTEGER'] as $col => $def) {
        if (!db_has_column($db, 'store_products', $col)) {
            $db->exec("ALTER TABLE store_products ADD COLUMN $col $def");
        }
    }

    $db->exec("CREATE TABLE IF NOT EXISTS store_orders (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        order_ref TEXT NOT NULL UNIQUE,
        user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
        items_json TEXT NOT NULL,
        total_aud REAL NOT NULL DEFAULT 0,
        billing_type TEXT NOT NULL DEFAULT 'one_off',
        status TEXT NOT NULL DEFAULT 'Pending Payment',
        dolibarr_socid INTEGER,
        dolibarr_invoice_id INTEGER,
        dolibarr_invoice_ref TEXT,
        dolibarr_payment_url TEXT,
        created_at TEXT NOT NULL
    )");
    $db->exec("CREATE INDEX IF NOT EXISTS store_orders_user_idx ON store_orders(user_id, id DESC)");

    $prodCount = (int)$db->query("SELECT COUNT(*) FROM store_products")->fetchColumn();
    if ($prodCount === 0) {
        $now = now();
        $starterProds = [
            ['Club Gi (White)', 'Gi / Uniform', 'one_off', null, 135.00, 'Heavyweight double-weave judogi with club crest.'],
            ['Official Obi (Belt) — Kyu / Dan', 'Belts', 'one_off', null, 25.00, 'Standard competition-grade judo belt.'],
            ['Club Embroidered Patch', 'Patches', 'one_off', null, 18.00, 'Sew-on club crest patch for gi or gear bag.'],
            ['Kodokan & Club Study Guide', 'Books', 'one_off', null, 35.00, 'Printed syllabus & terminology handbook.'],
            ['Monthly Dojo Training Membership', 'Membership', 'recurring', 'monthly', 110.00, 'Unlimited weekly mat sessions (billed monthly via Dolibarr/Stripe).'],
            ['Term Mat Pass (10 Weeks)', 'Membership', 'recurring', 'quarterly', 280.00, 'Full school-term training pass.'],
        ];
        $insP = $db->prepare("INSERT INTO store_products (name, category, billing_type, billing_interval, price_aud, description, active, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, 1, ?, ?)");
        foreach ($starterProds as $sp) {
            $insP->execute([$sp[0], $sp[1], $sp[2], $sp[3], $sp[4], $sp[5], $now, $now]);
        }
    } else {
        // Restore starter prices if a prior sync with price_base_type=TTC zeroed them out
        $restorePrices = [
            'Club Gi (White)' => 135.00,
            'Official Obi (Belt) — Kyu / Dan' => 25.00,
            'Club Embroidered Patch' => 18.00,
            'Kodokan & Club Study Guide' => 35.00,
            'Monthly Dojo Training Membership' => 110.00,
            'Term Mat Pass (10 Weeks)' => 280.00,
        ];
        $updP = $db->prepare("UPDATE store_products SET price_aud = ? WHERE name = ? AND price_aud = 0");
        foreach ($restorePrices as $rName => $rPrice) {
            $updP->execute([$rPrice, $rName]);
        }
    }

    // Seed the 6 default Session Plan Templates if empty
    $tplCount = (int)$db->query("SELECT COUNT(*) FROM session_plan_templates")->fetchColumn();
    if ($tplCount === 0) {
        $now = now();
        $defaults = [
            ['Tachi-Waza 1', 'Technical Standing', "1. Warm-up & Ukemi (10m)\n2. Gripping / Kumi-kata drills (10m)\n3. Uchikomi: 3x20 speed + 3x10 power (15m)\n4. Nage-komi / Moving throws (15m)\n5. Randori: 5x3m situational rounds (20m)\n6. Cool-down & Rei (5m)"],
            ['Ne-Waza 1', 'Technical Groundwork', "1. Warm-up & Shrimping/Bridging (10m)\n2. Guard Passing: Knee-cut & Toreando drills (15m)\n3. Turtle Turnovers: Obi-tori-gaeshi & Sankaku (15m)\n4. Positional Ne-waza Randori: 6x3m (25m)\n5. Cool-down (5m)"],
            ['Endurance', 'Conditioning', "1. Dynamic mobility warm-up (10m)\n2. 4x4min high-pace Uchikomi/Nage-komi circuits (20m)\n3. 6x4min continuous Randori (1m rest) (30m)\n4. Core & grip endurance finisher (10m)"],
            ['Speed', 'Power & Speed', "1. CNS activation & sprint/plyo warm-up (10m)\n2. 10s all-out speed Uchikomi bursts x 8 (15m)\n3. Explosive Nage-komi on crash mat x 15 (15m)\n4. Reaction grip-fight rounds 6x1m (15m)\n5. Mobility cool-down (5m)"],
            ['Strength', 'Strength & S&C', "1. Warm-up & band activation (10m)\n2. Trap-Bar Deadlift / Squat: 4x5 (15m)\n3. Weighted Pull-ups / Gi-grip rows: 4x6 (15m)\n4. Overhead Press / Turkish Get-up: 3x8 (10m)\n5. Grip hangs & core (10m)"],
            ['Flexibility', 'Mobility & Recovery', "1. Light cardio / joint circles (10m)\n2. Hip & thoracic spine mobility flow (15m)\n3. Hamstring, adductor & shoulder PNF stretching (20m)\n4. Breathing & ukemi relaxation (10m)"],
        ];
        $ins = $db->prepare("INSERT INTO session_plan_templates (name, category, drills_text, created_at) VALUES (?, ?, ?, ?)");
        foreach ($defaults as $d) {
            $ins->execute([$d[0], $d[1], $d[2], $now]);
        }
    }
}

// ---- Scoring Constants (Dual Legacy & Modern Judo Scoring) -----------------

function fight_win_points_map(): array {
    return [
        'Ippon' => 10,
        'Wazari' => 5,
        'Yuko' => 3,
        'Koka' => 1,
        'Hansokumake' => 10,
        'Disqualification (Other / No Show)' => 10,
        'Keikoku' => 5,
        'Chui' => 3,
        'Shido' => 1,
        'Hantei' => 1,
    ];
}

function fight_loss_points_map(): array {
    return [
        'Ippon' => 0,
        'Wazari' => 0,
        'Yuko' => 0,
        'Koka' => 0,
        'Hansokumake' => 0,
        'Disqualification (Other / No Show)' => 0,
        'Keikoku' => 0,
        'Chui' => 0,
        'Shido' => 0,
        'Hantei' => 0,
    ];
}

function fight_calculate_points(string $outcome, string $method): int {
    $outcome = strtolower(trim($outcome));
    if ($outcome === 'win') {
        $map = fight_win_points_map();
        return $map[$method] ?? 0;
    }
    return 0;
}

/** Standard Judo Ranks for Opponent Rank Selector & Differential Point Calculation */
function fight_rank_options(): array {
    return [
        '' => '— Not Specified (Use Unmodified Points) —',
        '6th Kyu (White)' => '6th Kyu — White Belt (Rokkyu)',
        '5th Kyu (Yellow)' => '5th Kyu — Yellow Belt (Go-Kyu)',
        '4th Kyu (Orange)' => '4th Kyu — Orange Belt (Yon-Kyu)',
        '3rd Kyu (Green)' => '3rd Kyu — Green Belt (San-Kyu)',
        '2nd Kyu (Blue)' => '2nd Kyu — Blue Belt (Ni-Kyu)',
        '1st Kyu (Brown)' => '1st Kyu — Brown Belt (Ik-Kyu)',
        '1st Dan (Shodan)' => '1st Dan — Black Belt (Shodan)',
        '2nd Dan (Nidan)' => '2nd Dan — Black Belt (Nidan)',
        '3rd Dan (Sandan)' => '3rd Dan — Black Belt (Sandan)',
        '4th Dan (Yondan)' => '4th Dan — Black Belt (Yondan)',
        '5th Dan (Godan)' => '5th Dan — Black Belt (Godan)',
        '6th Dan+ (Kodansha)' => '6th Dan+ — Red & White / Red Belt (Kodansha)',
    ];
}

function fight_rank_level(?string $rank): ?int {
    if ($rank === null || trim($rank) === '') return null;
    $r = strtolower(trim($rank));
    $map = [
        'white' => 0, 'foundations' => 0, '6th-kyu' => 0, '6th kyu (white)' => 0, 'rokkyu' => 0,
        '5th-kyu' => 1, '5th kyu (yellow)' => 1, 'yellow' => 1, 'go-kyu' => 1,
        '4th-kyu' => 2, '4th kyu (orange)' => 2, 'orange' => 2, 'yon-kyu' => 2,
        '3rd-kyu' => 3, '3rd kyu (green)' => 3, 'green' => 3, 'san-kyu' => 3,
        '2nd-kyu' => 4, '2nd kyu (blue)' => 4, 'blue' => 4, 'ni-kyu' => 4,
        '1st-kyu' => 5, '1st kyu (brown)' => 5, 'brown' => 5, 'ik-kyu' => 5,
        '1st-dan' => 6, '1st dan (shodan)' => 6, 'shodan' => 6, 'black' => 6,
        '2nd-dan' => 7, '2nd dan (nidan)' => 7, 'nidan' => 7,
        '3rd-dan' => 8, '3rd dan (sandan)' => 8, 'sandan' => 8,
        '4th-dan' => 9, '4th dan (yondan)' => 9, 'yondan' => 9,
        '5th-dan' => 10, '5th dan (godan)' => 10, 'godan' => 10,
        '6th-dan' => 11, '6th-dan+' => 11, '6th dan+ (kodansha)' => 11, 'kodansha' => 11,
        '7th-dan' => 11, '8th-dan' => 11, '9th-dan' => 11, '10th-dan' => 11,
        'rokudan' => 11, 'shichidan' => 11, 'hachidan' => 11, 'kudan' => 11, 'judan' => 11,
    ];
    return $map[$r] ?? null;
}

function fight_rank_option_for_slug(?string $rank): string {
    $lvl = fight_rank_level($rank);
    if ($lvl === null) return '6th Kyu (White)';
    foreach (fight_rank_options() as $optKey => $optLabel) {
        if ($optKey !== '' && fight_rank_level($optKey) === $lvl) {
            return $optKey;
        }
    }
    return '6th Kyu (White)';
}

/** Rank-Modified Competition Points Matrix (UWA / Judo Australia 2025 Grading Scale: -2 to +2 Grades) */
function fight_rank_modified_matrix(): array {
    return [
        'Ippon' => [-2 => 5, -1 => 7, 0 => 10, 1 => 15, 2 => 20],
        'Waza-ari' => [-2 => 3, -1 => 5, 0 => 7, 1 => 10, 2 => 15],
        'Yuko' => [-2 => 1, -1 => 3, 0 => 5, 1 => 7, 2 => 10],
        'Golden Score / Minor' => [-2 => 1, -1 => 2, 0 => 3, 1 => 4, 2 => 5],
    ];
}

function fight_calculate_modified_points(string $outcome, string $method, ?string $userRank, ?string $opponentRank): int {
    $outcome = strtolower(trim($outcome));
    if ($outcome !== 'win') return 0;

    $oppLvl = fight_rank_level($opponentRank);
    $usrLvl = fight_rank_level($userRank);
    if ($oppLvl === null || $usrLvl === null) {
        return fight_calculate_points($outcome, $method);
    }

    $diff = max(-2, min(2, $oppLvl - $usrLvl));
    $matrix = fight_rank_modified_matrix();
    $m = strtolower(trim($method));

    if (in_array($m, ['ippon', 'hansokumake', 'disqualification (other / no show)'], true)) {
        return $matrix['Ippon'][$diff];
    }
    if (in_array($m, ['wazari', 'waza-ari', 'keikoku'], true)) {
        return $matrix['Waza-ari'][$diff];
    }
    if ($m === 'yuko') {
        return $matrix['Yuko'][$diff];
    }
    if (in_array($m, ['koka', 'chui', 'shido', 'hantei', 'golden score'], true)) {
        return $matrix['Golden Score / Minor'][$diff];
    }
    return fight_calculate_points($outcome, $method);
}

/** Compute exact age, competition calendar-year age, and Veterans / Masters eligibility (30+ M1/F1–M11/F11) */
function user_age_and_division(?string $dob): array {
    $dob = trim((string)$dob);
    if ($dob === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
        return [
            'has_dob' => false,
            'dob' => null,
            'age' => null,
            'comp_age' => null,
            'is_veteran' => false,
            'veteran_code' => null,
            'division_label' => 'DOB not recorded',
            'badge_text' => '',
        ];
    }
    try {
        $birth = new DateTimeImmutable($dob);
        $today = new DateTimeImmutable('today');
        $age = (int)$birth->diff($today)->y;
        $compAge = (int)$today->format('Y') - (int)$birth->format('Y');
    } catch (Exception $e) {
        return [
            'has_dob' => false,
            'dob' => null,
            'age' => null,
            'comp_age' => null,
            'is_veteran' => false,
            'veteran_code' => null,
            'division_label' => 'Invalid DOB',
            'badge_text' => '',
        ];
    }

    $isVet = ($compAge >= 30);
    $vetCode = null;
    if ($isVet) {
        $bracket = min(11, (int)floor(($compAge - 30) / 5) + 1);
        $low = 30 + ($bracket - 1) * 5;
        $high = ($bracket === 11) ? '80+' : ($low . '–' . ($low + 4));
        $vetCode = "M{$bracket}/F{$bracket} ({$high})";
        $divLabel = "Veterans / Masters · {$vetCode}";
    } elseif ($compAge >= 21) {
        $divLabel = 'Senior (21+)';
    } elseif ($compAge >= 18) {
        $divLabel = 'Junior (18–20)';
    } elseif ($compAge >= 15) {
        $divLabel = 'Cadet (15–17)';
    } elseif ($compAge >= 13) {
        $divLabel = 'Senior Boys / Girls (13–14)';
    } else {
        $divLabel = 'Kids / Mons (Under 13)';
    }

    return [
        'has_dob' => true,
        'dob' => $dob,
        'age' => $age,
        'comp_age' => $compAge,
        'is_veteran' => $isVet,
        'veteran_code' => $vetCode,
        'division_label' => $divLabel,
        'badge_text' => "Age {$age} · {$divLabel}",
    ];
}

// ---- Junior Mon Grades & Multi-Discipline Rank Options ---------------------

function junior_mon_ranks(): array {
    return [
        '' => '— Senior Kyu / Dan Track (No Mon / Stripe) —',
        '1st Mon (White / Yellow Tip)' => '1st Mon — White Belt / Yellow Tip (Foundations A)',
        '2nd Mon (White / 2 Yellow Tips)' => '2nd Mon — White Belt / 2 Yellow Tips (Foundations B)',
        '3rd Mon (Yellow Belt)' => '3rd Mon — Junior Yellow Belt (5th Kyu Equiv. A)',
        '4th Mon (Yellow / Orange Tip)' => '4th Mon — Yellow Belt / Orange Tip (5th Kyu Equiv. B)',
        '5th Mon (Orange Belt)' => '5th Mon — Junior Orange Belt (4th Kyu Equiv. A)',
        '6th Mon (Orange / Green Tip)' => '6th Mon — Orange Belt / Green Tip (4th Kyu Equiv. B)',
        '7th Mon (Green Belt)' => '7th Mon — Junior Green Belt (3rd Kyu Equiv. A)',
        '8th Mon (Green / Blue Tip)' => '8th Mon — Green Belt / Blue Tip (3rd Kyu Equiv. B)',
        '9th Mon (Blue Belt)' => '9th Mon — Junior Blue Belt (2nd Kyu Equiv. A)',
        '10th Mon (Blue / Brown Tip)' => '10th Mon — Blue Belt / Brown Tip (2nd Kyu Equiv. B)',
        '11th Mon (Brown Belt)' => '11th Mon — Junior Brown Belt (1st Kyu Equiv. A)',
        '12th Mon (Brown / Black Tip)' => '12th Mon — Brown Belt / Black Tip (1st Kyu Equiv. B)',
    ];
}

function supported_disciplines(): array {
    return [
        'judo' => 'Kodokan Judo (柔道)',
        'bjj' => 'Brazilian Jiu-Jitsu (BJJ / No-Gi)',
        'mma' => 'Mixed Martial Arts (MMA)',
        'striking' => 'Karate / Muay Thai / Kickboxing',
        'wrestling' => 'Freestyle / Greco-Roman Wrestling',
        's_and_c' => 'Strength & Conditioning',
    ];
}

function user_discipline_ranks(array $u): array {
    $raw = $u['discipline_ranks'] ?? '';
    if (!$raw) return [];
    $decoded = json_decode($raw, true);
    return is_array($decoded) ? $decoded : [];
}

function user_credentials(array $u): array {
    $raw = $u['credentials_json'] ?? '';
    if (is_string($raw) && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            $out = [];
            foreach ($decoded as $item) {
                if (!is_array($item)) continue;
                $desc = trim((string)($item['description'] ?? ''));
                $awarded = trim((string)($item['awarded_date'] ?? ''));
                $refresh = trim((string)($item['refresh_date'] ?? ''));
                $jaIjf = !empty($item['ja_ijf_required']);
                $file = trim((string)($item['file_path'] ?? ''));
                if ($desc === '' && $file === '') continue;
                $out[] = [
                    'description' => $desc,
                    'awarded_date' => $awarded,
                    'refresh_date' => $refresh,
                    'ja_ijf_required' => $jaIjf,
                    'file_path' => $file,
                ];
            }
            return $out;
        }
    }
    $legacy = trim((string)($u['rank_credentials'] ?? ''));
    if ($legacy !== '') {
        return [[
            'description' => $legacy,
            'awarded_date' => '',
            'refresh_date' => '',
            'ja_ijf_required' => false,
            'file_path' => '',
        ]];
    }
    return [];
}

function user_credentials_summary(array $items): string {
    $parts = [];
    foreach ($items as $item) {
        $desc = trim((string)($item['description'] ?? ''));
        if ($desc !== '') $parts[] = $desc;
    }
    return implode(' · ', $parts);
}

// ---- WWCC Status Helper ----------------------------------------------------

function wwcc_status(array $u): array {
    $groups = strtolower((string)($u['teaching_groups'] ?? ''));
    $needsWwcc = (user_is_sensei($u) && (str_contains($groups, 'kids') || str_contains($groups, 'teens') || str_contains($groups, 'all')));
    $num = trim((string)($u['wwcc_number'] ?? ''));
    $exp = trim((string)($u['wwcc_expiry'] ?? ''));

    if (!$needsWwcc && $num === '') {
        return ['state' => 'na', 'label' => 'N/A (Adults Only)'];
    }
    if ($num === '') {
        return ['state' => 'missing', 'label' => '⚠️ WWCC Missing'];
    }
    if ($exp !== '') {
        $today = date('Y-m-d');
        $soon = date('Y-m-d', strtotime('+30 days'));
        if ($exp < $today) {
            return ['state' => 'expired', 'label' => '🚨 WWCC Expired (' . $exp . ')'];
        }
        if ($exp <= $soon) {
            return ['state' => 'expiring', 'label' => '⏳ WWCC Expiring (' . $exp . ')'];
        }
        return ['state' => 'ok', 'label' => '✓ WWCC Valid (' . $num . ' · exp ' . $exp . ')'];
    }
    return ['state' => 'ok', 'label' => '✓ WWCC ' . $num];
}

function grading_pathways(): array {
    return [
        'competition' => [
            'label' => 'Contest / Competition Pathway (6 mo)',
            'short' => 'Contest / Competition',
            'desc' => 'Min 6 months between grades + accredited Contest Pathway points (30 / 50 / 100 pts) + technical requirements.',
        ],
        'knowledge' => [
            'label' => 'Knowledge / Technical Pathway (9 mo)',
            'short' => 'Knowledge / Technical',
            'desc' => 'Min 9 months between grades + comprehensive right & left technical mastery, kata, and refereeing theory.',
        ],
        'batsugun' => [
            'label' => 'Batsugun · 抜群 (Consecutive Ippon Wins vs Equal/Higher Rank)',
            'short' => 'Batsugun (抜群 · By Ippon)',
            'desc' => 'Instant / accelerated promotion earned by defeating a set of consecutive opponents of equal or higher rank by Ippon (一本) in sanctioned shiai/line-up (time-in-grade waived).',
        ],
        'complete' => [
            'label' => 'Complete / Combined Pathway (Contest + Knowledge)',
            'short' => 'Complete (Combined)',
            'desc' => 'Full mastery combining Contest Pathway points/shiai performance with complete Knowledge Pathway technical, kata, and officiating depth.',
        ],
    ];
}

function format_pathway_label(?string $key): string {
    $k = strtolower(trim((string)$key));
    $map = grading_pathways();
    return $map[$k]['short'] ?? ucfirst($k ?: 'Contest / Competition');
}

// ---- Time-in-Grade & Mat-Hours Readiness Helper ----------------------------

function user_grading_readiness(array $u, array $fields): array {
    $uid = (int)$u['id'];
    $pathway = strtolower($fields['pathway'] ?? 'competition');
    $points = (int)($fields['points'] ?? 0);
    $gradeCtx = user_grade_context($u['belt_rank']);
    $nextGrade = $gradeCtx['next_grade'];
    $reqPoints = in_array($pathway, ['competition', 'complete'], true) ? (int)($nextGrade['points_required'] ?? 0) : 0;

    // Determine required months in current grade
    $lvl = (int)($nextGrade['level'] ?? 0);
    if ($pathway === 'batsugun') {
        $reqMonths = 0; // Batsugun waives standard time-in-grade via consecutive shiai victories
    } elseif ($lvl <= 0) {
        $reqMonths = 0;
    } elseif ($lvl <= 2) {
        $reqMonths = 3; // 5th & 4th Kyu min 3 months
    } elseif ($lvl <= 5) {
        $reqMonths = ($pathway === 'knowledge') ? 9 : 6;
    } else {
        $reqMonths = 12; // 1st Dan min 12 months
    }

    // Baseline date: latest passed certification date, or user created_at
    $baseDateStr = !empty($u['certified_at']) ? $u['certified_at'] : ($u['created_at'] ?? now());
    $baseTs = strtotime(substr($baseDateStr, 0, 10)) ?: time();
    $daysInGrade = max(0, (int)floor((time() - $baseTs) / 86400));
    $monthsInGrade = round($daysInGrade / 30.44, 1);

    // Count mat sessions and hours since baseline date
    $baseDay = substr($baseDateStr, 0, 10);
    $stmt = db()->prepare("SELECT COUNT(*) AS sess, COALESCE(SUM(duration_mins), 0) AS mins
        FROM training_logs
        WHERE user_id = ? AND log_date >= ?");
    $stmt->execute([$uid, $baseDay]);
    $row = $stmt->fetch() ?: ['sess' => 0, 'mins' => 0];
    $matSessionsSince = (int)$row['sess'];
    $matHoursSince = round(((int)$row['mins']) / 60, 1);

    $nextStats = grade_progress_stats($uid, $gradeCtx['next_slug']);
    $timeMet = ($monthsInGrade >= $reqMonths);
    $pointsMet = ($points >= $reqPoints);
    $techMet = ($nextStats['total'] > 0 && $nextStats['done'] >= $nextStats['total']);

    $ready = ($timeMet && $pointsMet && $techMet);

    return [
        'ready' => $ready,
        'months_in_grade' => $monthsInGrade,
        'req_months' => $reqMonths,
        'time_met' => $timeMet,
        'points' => $points,
        'req_points' => $reqPoints,
        'points_met' => $pointsMet,
        'tech_done' => $nextStats['done'],
        'tech_total' => $nextStats['total'],
        'tech_pct' => $nextStats['pct'],
        'tech_met' => $techMet,
        'sessions_since_grade' => $matSessionsSince,
        'hours_since_grade' => $matHoursSince,
        'since_date' => $baseDay,
    ];
}

// ---- Query Helpers ---------------------------------------------------------

function user_find_by_id(int $id): ?array {
    $stmt = db()->prepare("SELECT * FROM users WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function user_find_by_email(string $email): ?array {
    $stmt = db()->prepare("SELECT * FROM users WHERE LOWER(email) = LOWER(?) LIMIT 1");
    $stmt->execute([trim($email)]);
    return $stmt->fetch() ?: null;
}

function user_find_by_invite(string $token): ?array {
    $stmt = db()->prepare("SELECT * FROM users WHERE invite_token = ? LIMIT 1");
    $stmt->execute([$token]);
    return $stmt->fetch() ?: null;
}

function users_count(): int {
    return (int)db()->query("SELECT COUNT(*) FROM users")->fetchColumn();
}

function users_list(): array {
    return db()->query("SELECT * FROM users ORDER BY CASE role WHEN 'admin' THEN 1 WHEN 'sensei' THEN 2 ELSE 3 END, name ASC")->fetchAll();
}

function students_list(): array {
    return db()->query("SELECT * FROM users ORDER BY name ASC")->fetchAll();
}

function user_create(string $name, string $email, string $role = 'member', string $belt = 'white', int $isSensei = 0): array {
    $now = now();
    if ($role === 'sensei') $isSensei = 1;
    $extId = club_cert_prefix() . '-' . strtoupper(bin2hex(random_bytes(4)));
    $stmt = db()->prepare("INSERT INTO users (name, email, role, is_sensei, belt_rank, external_id, status, created_at) VALUES (?, LOWER(?), ?, ?, ?, ?, 'active', ?)");
    $stmt->execute([trim($name), trim($email), $role, $isSensei, $belt, $extId, $now]);
    $id = (int)db()->lastInsertId();
    return user_find_by_id($id);
}

function user_set_password(int $id, string $password): void {
    $hash = password_hash($password, PASSWORD_BCRYPT);
    $stmt = db()->prepare("UPDATE users SET password_hash = ?, invite_token = NULL, invite_expires = NULL, status = 'active' WHERE id = ?");
    $stmt->execute([$hash, $id]);
}

function user_create_invite(string $name, string $email, string $role = 'member', string $belt = 'white', int $isSensei = 0, ?string $senseiType = null, ?string $teachingGroups = null): array {
    $token = bin2hex(random_bytes(20));
    $expires = (new DateTimeImmutable('+14 days', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    $now = now();
    if ($role === 'sensei') $isSensei = 1;
    $extId = club_cert_prefix() . '-' . strtoupper(bin2hex(random_bytes(4)));
    $stmt = db()->prepare("INSERT INTO users (name, email, role, is_sensei, sensei_type, teaching_groups, belt_rank, external_id, invite_token, invite_expires, status, created_at) VALUES (?, LOWER(?), ?, ?, ?, ?, ?, ?, ?, ?, 'invited', ?)");
    $stmt->execute([trim($name), trim($email), $role, $isSensei, $senseiType, $teachingGroups, $belt, $extId, $token, $expires, $now]);
    $id = (int)db()->lastInsertId();
    return user_find_by_id($id);
}

function user_update_profile(int $userId, array $data): void {
    $fields = [];
    $params = [];
    $allowed = [
        'name', 'role', 'is_sensei', 'sensei_type', 'teaching_groups',
        'wwcc_number', 'wwcc_expiry', 'rank_credentials', 'credentials_json', 'dob', 'age_group',
        'mon_rank', 'emergency_contact_name', 'emergency_contact_phone',
        'medical_notes', 'kiosk_pin', 'kiosk_login_enabled', 'discipline_ranks',
        'advanced_track', 'photo_path', 'hanko_path', 'signature_path', 'belt_rank', 'member_no', 'discipline',
        'current_weight_kg', 'target_weight_class',
        'tora_ryu_start_date', 'judo_start_date', 'previous_senseis', 'profile_notes'
    ];
    foreach ($allowed as $col) {
        if (array_key_exists($col, $data)) {
            $fields[] = "$col = ?";
            $params[] = $data[$col];
        }
    }
    if (empty($fields)) return;
    $params[] = $userId;
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
}

function user_progress_all(int $userId): array {
    $stmt = db()->prepare("SELECT item_key, completed_at, source, status, sensei_id, notes FROM progress WHERE user_id = ?");
    $stmt->execute([$userId]);
    $rows = $stmt->fetchAll();
    $out = [];
    foreach ($rows as $r) {
        $out[$r['item_key']] = $r;
    }
    return $out;
}

function progress_toggle(int $userId, string $itemKey, bool $done, string $source = 'member', ?int $senseiId = null, ?string $notes = null, string $status = 'passed'): void {
    if ($done || $status === 'failed') {
        $now = now();
        $stmt = db()->prepare("INSERT INTO progress (user_id, item_key, completed_at, source, status, sensei_id, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON CONFLICT(user_id, item_key) DO UPDATE SET completed_at = ?, source = ?, status = ?, sensei_id = ?, notes = ?");
        $stmt->execute([$userId, $itemKey, $now, $source, $status, $senseiId, $notes, $now, $source, $status, $senseiId, $notes]);
    } else {
        $stmt = db()->prepare("DELETE FROM progress WHERE user_id = ? AND item_key = ?");
        $stmt->execute([$userId, $itemKey]);
    }
}

/**
 * Sensei-verify every requirement in a grade at once (preserving any existing item notes unless a new bulk note is provided).
 */
function grade_sensei_verify_all(int $userId, string $gradeSlug, int $senseiId, ?string $notes = null): int {
    $allGrades = grades();
    if (!isset($allGrades[$gradeSlug])) return 0;
    $existing = user_progress_all($userId);
    $count = 0;
    $trimmedNote = ($notes !== null && trim($notes) !== '') ? trim($notes) : null;
    foreach ($allGrades[$gradeSlug]['sections'] as $sec) {
        foreach ($sec['items'] as $itemKey => $item) {
            $itemNote = $trimmedNote ?? ($existing[$itemKey]['notes'] ?? null);
            progress_toggle($userId, $itemKey, true, 'sensei', $senseiId, $itemNote, 'passed');
            $count++;
        }
    }
    return $count;
}

function log_event(string $type, ?int $userId = null, ?string $detail = null, ?int $actorId = null): void {
    $ip = $_SERVER['REMOTE_ADDR'] ?? null;
    $stmt = db()->prepare("INSERT INTO events (user_id, actor_id, type, detail, ip, created_at) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([$userId, $actorId, $type, $detail, $ip, now()]);
}

function user_fields(int $userId): array {
    $stmt = db()->prepare("SELECT key, value FROM user_fields WHERE user_id = ?");
    $stmt->execute([$userId]);
    return $stmt->fetchAll(PDO::FETCH_KEY_PAIR) ?: [];
}

function user_field_set(int $userId, string $key, ?string $value): void {
    if ($value === null || $value === '') {
        $stmt = db()->prepare("DELETE FROM user_fields WHERE user_id = ? AND key = ?");
        $stmt->execute([$userId, $key]);
    } else {
        $stmt = db()->prepare("INSERT INTO user_fields (user_id, key, value) VALUES (?, ?, ?)
            ON CONFLICT(user_id, key) DO UPDATE SET value = ?");
        $stmt->execute([$userId, $key, $value, $value]);
    }
}

function grade_assess(
    int $userId,
    string $gradeSlug,
    string $beltName,
    int $senseiId,
    string $examinerName,
    string $outcome = 'passed',
    bool $isAdvanced = false,
    ?string $kataPerformed = null,
    ?string $notes = null,
    ?string $failureDetails = null,
    ?string $customDate = null,
    ?string $monRank = null
): string {
    $cp = club_cert_prefix();
    $prefix = ($outcome === 'failed') ? 'ASSESS' : ($isAdvanced ? $cp . '-ADV' : $cp);
    $code = $prefix . '-' . strtoupper(substr($gradeSlug, 0, 3)) . '-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
    $recordedAt = $customDate ? ($customDate . ' 12:00:00') : now();

    $stmt = db()->prepare("INSERT INTO grade_certifications
        (user_id, grade_slug, belt_name, mon_rank, outcome, is_advanced, kata_performed, certified_at, certified_by, certificate_code, examiner_name, notes, failure_details)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        $gradeSlug,
        $beltName,
        $monRank,
        $outcome,
        $isAdvanced ? 1 : 0,
        $kataPerformed,
        $recordedAt,
        $senseiId,
        $code,
        $examinerName,
        $notes,
        $failureDetails
    ]);

    // Only promote user belt_rank if outcome is passed or standard_pass
    if ($outcome !== 'failed') {
        $uStmt = db()->prepare("UPDATE users SET belt_rank = ?, mon_rank = ?, advanced_track = ?, certified_at = ?, certified_by = ?, certificate_code = ? WHERE id = ?");
        $uStmt->execute([$gradeSlug, $monRank, $isAdvanced ? 1 : 0, $recordedAt, $senseiId, $code, $userId]);
        log_event('grade_certified', $userId, "Grade: $gradeSlug ($outcome, Adv: " . ($isAdvanced ? 'Yes' : 'No') . ", $code) by Sensei #$senseiId", $senseiId);
    } else {
        log_event('grade_failed', $userId, "Grading attempt recorded (requires resit): $gradeSlug ($code) by Sensei #$senseiId", $senseiId);
    }

    return $code;
}

function user_certifications(int $userId): array {
    $stmt = db()->prepare("SELECT gc.*, u.hanko_path AS examiner_hanko, u.signature_path AS examiner_signature, u.rank_credentials AS examiner_credentials
        FROM grade_certifications gc
        LEFT JOIN users u ON gc.certified_by = u.id
        WHERE gc.user_id = ?
        ORDER BY gc.certified_at DESC, gc.id DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function certification_find_by_code(string $code): ?array {
    $stmt = db()->prepare("SELECT gc.*,
        u.name AS student_name, u.external_id AS student_external_id, u.age_group AS student_age_group, u.belt_rank AS current_belt_rank, u.mon_rank AS current_mon_rank,
        ex.name AS sensei_name, ex.rank_credentials AS sensei_credentials, ex.hanko_path AS sensei_hanko, ex.signature_path AS sensei_signature
        FROM grade_certifications gc
        JOIN users u ON gc.user_id = u.id
        LEFT JOIN users ex ON gc.certified_by = ex.id
        WHERE UPPER(gc.certificate_code) = UPPER(?)
        LIMIT 1");
    $stmt->execute([trim($code)]);
    $row = $stmt->fetch();
    if ($row) return $row;

    // Fallback check against users.certificate_code or users.external_id
    $uStmt = db()->prepare("SELECT * FROM users WHERE UPPER(certificate_code) = UPPER(?) OR UPPER(external_id) = UPPER(?) LIMIT 1");
    $uStmt->execute([trim($code), trim($code)]);
    $u = $uStmt->fetch();
    if (!$u) return null;
    return [
        'certificate_code' => $u['certificate_code'] ?: $u['external_id'],
        'student_name' => $u['name'],
        'student_external_id' => $u['external_id'],
        'student_age_group' => $u['age_group'],
        'user_id' => $u['id'],
        'grade_slug' => $u['belt_rank'],
        'belt_name' => ucfirst(str_replace('-', ' ', $u['belt_rank'])) . ' Belt',
        'mon_rank' => $u['mon_rank'],
        'outcome' => 'passed',
        'is_advanced' => $u['advanced_track'],
        'certified_at' => $u['certified_at'] ?: $u['created_at'],
        'examiner_name' => club_setting('club_name') . ' Examining Panel',
        'sensei_credentials' => 'Official Dojo Record',
    ];
}

// ---- Fight Records Queries -------------------------------------------------

function user_fights_list(int $userId): array {
    $stmt = db()->prepare("SELECT * FROM fight_records WHERE user_id = ? ORDER BY bout_date DESC, id DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function fight_rulesets(): array {
    return [
        'IJF' => 'IJF (International Judo Federation)',
        'All-Japan' => 'All-Japan / Kodokan (Leg Grabs Allowed)',
        'Kosen' => 'Kosen Judo (高専柔道 — Extended Ne-Waza & Guard Pulls)',
        'Freestyle Judo' => 'Freestyle Judo / Open Rules',
        'Batsugun Line-Up' => 'Batsugun Line-Up (By Ippon Only)',
        'Dojo Ad-Hoc Shiai' => 'Dojo Ad-Hoc Shiai',
        'Cross-Art / BJJ / MMA' => 'Cross-Art / BJJ / MMA',
    ];
}

function fight_ruleset_version_presets(): array {
    return [
        '2025-01 (2025–2028 Cycle · Yuko restored)',
        '2022-01 (2022–2024 Cycle · Ippon/Waza-ari)',
        '2017-01 (2017–2021 Cycle · No Yuko)',
        '2010-01 (2010–2016 Cycle · Yuko / Leg Grab Restrictions)',
        '2009-01 (Pre-2009 · Yuko, Koka, Chui, Keikoku, Leg Grabs)',
        'Kodokan Traditional (Open Rules + Leg Grabs)',
        'Latest + Leg Grabs Allowed',
        'Latest - Chokes/Armlocks (Junior U13)',
    ];
}

function fight_event_levels(): array {
    return [
        'Club' => 'Club (Counts for Club only)',
        'State' => 'State (Counts for State & Club)',
        'National' => 'National (Counts for National, State & Club)',
        'International' => 'International (Counts for All Levels)',
    ];
}

function fight_normalize_event_level(?string $level): string {
    $v = strtolower(trim((string)$level));
    return match ($v) {
        'international', 'intl', 'oceania', 'ijf' => 'International',
        'national', 'nationals', 'aus' => 'National',
        'state', 'regional', 'state open' => 'State',
        default => 'Club',
    };
}

function fight_division_presets(): array {
    return [
        'Senior Men',
        'Senior Women',
        'Senior Open Weight',
        'Veterans / Masters',
        'Veterans Men',
        'Veterans Women',
        'Junior (U21)',
        'Cadet (U18)',
        'Senior Boys / Girls (U15)',
        'Kyu Grades',
        'Dan Grades',
        'Adaptive / VI (J1/J2)',
    ];
}

function fight_has_prior_win_same_tournament(int $userId, string $competition, string $boutDate, string $opponent): bool {
    $comp = strtolower(trim($competition));
    $opp = strtolower(trim($opponent));
    if ($comp === '' || $opp === '') return false;

    $stmt = db()->prepare("SELECT bout_date FROM fight_records
        WHERE user_id = ?
          AND LOWER(TRIM(competition)) = ?
          AND LOWER(TRIM(opponent)) = ?
          AND LOWER(outcome) = 'win'
          AND (bout_points > 0 OR modified_points > 0)");
    $stmt->execute([$userId, $comp, $opp]);
    $rows = $stmt->fetchAll();
    if (empty($rows)) return false;

    $targetTs = strtotime($boutDate ?: date('Y-m-d')) ?: time();
    foreach ($rows as $r) {
        $rowTs = strtotime((string)($r['bout_date'] ?? ''));
        if ($rowTs === false) continue;
        // Same tournament window: within ±3 days (covers same-day pools & multi-day Nationals/State weekends)
        if (abs($targetTs - $rowTs) <= 3 * 86400) {
            return true;
        }
    }
    return false;
}

function parse_positive_float(mixed $val): ?float {
    if ($val === null) return null;
    $s = trim((string)$val);
    if ($s === '' || !is_numeric($s)) return null;
    $f = (float)$s;
    return ($f > 0) ? round($f, 2) : null;
}

function parse_non_negative_float(mixed $val): ?float {
    if ($val === null) return null;
    $s = trim((string)$val);
    if ($s === '' || !is_numeric($s)) return null;
    $f = (float)$s;
    return ($f >= 0) ? round($f, 2) : null;
}

function fight_competition_first_weight(int $userId, string $competition, string $boutDate): ?float {
    $comp = strtolower(trim($competition));
    if ($comp === '') return null;

    $stmt = db()->prepare("SELECT bout_date, weight_kg FROM fight_records
        WHERE user_id = ?
          AND LOWER(TRIM(competition)) = ?
          AND weight_kg IS NOT NULL
          AND weight_kg > 0
        ORDER BY bout_date ASC, id ASC");
    $stmt->execute([$userId, $comp]);
    $rows = $stmt->fetchAll();
    if (empty($rows)) return null;

    $targetTs = strtotime($boutDate ?: date('Y-m-d')) ?: time();
    foreach ($rows as $r) {
        $rowTs = strtotime((string)($r['bout_date'] ?? ''));
        if ($rowTs === false || abs($targetTs - $rowTs) <= 3 * 86400) {
            return round((float)$r['weight_kg'], 2);
        }
    }
    return null;
}

function fight_record_add(int $userId, array $data, int $actorId): int {
    $outcome = $data['outcome'] ?? 'Win';
    $method = $data['result_method'] ?? 'Ippon';
    $boutDate = ($data['bout_date'] ?? '') ?: date('Y-m-d');
    $competition = trim((string)($data['competition'] ?? 'Tournament'));
    $opponent = trim((string)($data['opponent'] ?? 'Opponent'));
    $opponentRank = trim((string)($data['opponent_rank'] ?? ''));
    $opponentClub = trim((string)($data['opponent_club'] ?? ''));
    $division = trim((string)($data['division'] ?? ''));
    $matchTime = trim((string)($data['match_time'] ?? ''));
    $eventLevel = fight_normalize_event_level($data['event_level'] ?? 'Club');
    $winningTech = trim((string)($data['winning_technique'] ?? ''));

    $weightKg = parse_positive_float($data['weight_kg'] ?? null);
    if ($weightKg === null) {
        $weightKg = fight_competition_first_weight($userId, $competition, $boutDate);
    }
    $oppWeightKg = parse_positive_float($data['opponent_weight_kg'] ?? null);

    $u = user_find_by_id($userId);
    $defaultUserRank = fight_rank_option_for_slug($u['belt_rank'] ?? 'white');
    $userRank = trim((string)($data['user_rank'] ?? ''));
    if ($userRank === '') {
        $userRank = $defaultUserRank;
    }

    $allowRepeatPts = !empty($data['allow_repeat_points']);
    $isRepeatZeroed = false;
    if (
        strtolower(trim($outcome)) === 'win'
        && !$allowRepeatPts
        && (
            !empty($data['repeat_opponent_zeroed'])
            || fight_has_prior_win_same_tournament($userId, $competition, $boutDate, $opponent)
        )
    ) {
        $isRepeatZeroed = true;
        $boutPoints = 0;
        $modifiedPoints = 0;
    } else {
        $boutPoints = isset($data['bout_points']) && $data['bout_points'] !== ''
            ? (int)$data['bout_points']
            : fight_calculate_points($outcome, $method);

        $modifiedPoints = isset($data['modified_points']) && $data['modified_points'] !== ''
            ? (int)$data['modified_points']
            : fight_calculate_modified_points($outcome, $method, $userRank, $opponentRank !== '' ? $opponentRank : null);
    }

    $partPoints = (int)($data['participation_points'] ?? 0);

    $stmt = db()->prepare("INSERT INTO fight_records
        (user_id, discipline, ruleset, ruleset_version, event_level, division, weight_kg, opponent_weight_kg, bout_date, competition, user_rank, opponent, opponent_rank, opponent_club, outcome, result_method, winning_technique, match_time, bout_points, modified_points, participation_points, repeat_opponent_zeroed, notes, recorded_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        $data['discipline'] ?? 'judo',
        trim($data['ruleset'] ?? 'IJF'),
        trim($data['ruleset_version'] ?? '') ?: null,
        $eventLevel,
        $division !== '' ? $division : null,
        $weightKg,
        $oppWeightKg,
        $boutDate,
        $competition,
        $userRank !== '' ? $userRank : null,
        $opponent,
        $opponentRank !== '' ? $opponentRank : null,
        $opponentClub !== '' ? $opponentClub : null,
        $outcome,
        $method,
        $winningTech !== '' ? $winningTech : null,
        $matchTime !== '' ? $matchTime : null,
        $boutPoints,
        $modifiedPoints,
        $partPoints,
        $isRepeatZeroed ? 1 : 0,
        trim($data['notes'] ?? ''),
        $actorId,
        now()
    ]);
    $newId = (int)db()->lastInsertId();
    if ($weightKg !== null) {
        user_sync_current_weight($userId);
    }
    return $newId;
}

function fight_record_update_weight(int $fightId, int $userId, ?float $weightKg, bool $applyToCompetition = false): int {
    $stmt = db()->prepare("SELECT id, competition, bout_date FROM fight_records WHERE id = ? AND user_id = ? LIMIT 1");
    $stmt->execute([$fightId, $userId]);
    $row = $stmt->fetch();
    if (!$row) return 0;

    $upd = db()->prepare("UPDATE fight_records SET weight_kg = ? WHERE id = ? AND user_id = ?");
    $upd->execute([$weightKg, $fightId, $userId]);
    $updated = $upd->rowCount();

    if ($applyToCompetition && trim((string)$row['competition']) !== '') {
        $comp = strtolower(trim((string)$row['competition']));
        $targetTs = strtotime((string)$row['bout_date']) ?: time();
        $siblings = db()->prepare("SELECT id, bout_date FROM fight_records WHERE user_id = ? AND LOWER(TRIM(competition)) = ? AND id != ?");
        $siblings->execute([$userId, $comp, $fightId]);
        foreach ($siblings->fetchAll() as $sib) {
            $sibTs = strtotime((string)$sib['bout_date']);
            if ($sibTs === false || abs($targetTs - $sibTs) <= 3 * 86400) {
                $upd->execute([$weightKg, (int)$sib['id'], $userId]);
                $updated += $upd->rowCount();
            }
        }
    }

    user_sync_current_weight($userId);
    return $updated;
}

function fight_record_delete(int $fightId, int $userId): void {
    $stmt = db()->prepare("DELETE FROM fight_records WHERE id = ? AND user_id = ?");
    $stmt->execute([$fightId, $userId]);
    user_sync_current_weight($userId);
}

function fight_record_update(int $fightId, int $userId, array $data): void {
    $chk = db()->prepare("SELECT * FROM fight_records WHERE id = ? AND user_id = ? LIMIT 1");
    $chk->execute([$fightId, $userId]);
    $existing = $chk->fetch();
    if (!$existing) return;

    $outcome = trim((string)($data['outcome'] ?? $existing['outcome']));
    $method = trim((string)($data['result_method'] ?? $existing['result_method']));
    $userRank = trim((string)($data['user_rank'] ?? ($existing['user_rank'] ?? '')));
    $oppRank = trim((string)($data['opponent_rank'] ?? ($existing['opponent_rank'] ?? '')));
    $weightKg = array_key_exists('weight_kg', $data) ? parse_positive_float($data['weight_kg']) : $existing['weight_kg'];
    $oppWeightKg = array_key_exists('opponent_weight_kg', $data) ? parse_positive_float($data['opponent_weight_kg']) : $existing['opponent_weight_kg'];
    $boutPoints = isset($data['bout_points']) && $data['bout_points'] !== ''
        ? (int)$data['bout_points']
        : fight_calculate_points($outcome, $method);
    $modifiedPoints = isset($data['modified_points']) && $data['modified_points'] !== ''
        ? (int)$data['modified_points']
        : fight_calculate_modified_points($outcome, $method, $userRank, $oppRank !== '' ? $oppRank : null);

    $stmt = db()->prepare("UPDATE fight_records SET
        bout_date = ?, event_level = ?, competition = ?, division = ?,
        weight_kg = ?, opponent_weight_kg = ?, match_time = ?,
        ruleset = ?, ruleset_version = ?, opponent = ?, opponent_club = ?,
        user_rank = ?, opponent_rank = ?, outcome = ?, result_method = ?,
        winning_technique = ?, bout_points = ?, modified_points = ?,
        participation_points = ?, notes = ?
        WHERE id = ? AND user_id = ?");
    $stmt->execute([
        trim((string)($data['bout_date'] ?? $existing['bout_date'])) ?: $existing['bout_date'],
        fight_normalize_event_level($data['event_level'] ?? ($existing['event_level'] ?? 'Club')),
        trim((string)($data['competition'] ?? $existing['competition'])) ?: $existing['competition'],
        trim((string)($data['division'] ?? ($existing['division'] ?? ''))) ?: null,
        $weightKg,
        $oppWeightKg,
        trim((string)($data['match_time'] ?? ($existing['match_time'] ?? ''))) ?: null,
        trim((string)($data['ruleset'] ?? ($existing['ruleset'] ?? 'IJF'))),
        trim((string)($data['ruleset_version'] ?? ($existing['ruleset_version'] ?? ''))) ?: null,
        trim((string)($data['opponent'] ?? $existing['opponent'])) ?: $existing['opponent'],
        trim((string)($data['opponent_club'] ?? ($existing['opponent_club'] ?? ''))) ?: null,
        $userRank !== '' ? $userRank : null,
        $oppRank !== '' ? $oppRank : null,
        $outcome,
        $method,
        trim((string)($data['winning_technique'] ?? ($existing['winning_technique'] ?? ''))) ?: null,
        $boutPoints,
        $modifiedPoints,
        (int)($data['participation_points'] ?? $existing['participation_points']),
        trim((string)($data['notes'] ?? ($existing['notes'] ?? ''))),
        $fightId,
        $userId,
    ]);
    if ($weightKg !== null) {
        user_sync_current_weight($userId);
    }
}

function user_fight_stats(int $userId): array {
    $fights = user_fights_list($userId);
    $wins = 0;
    $losses = 0;
    $draws = 0;
    $boutPts = 0;
    $modPts = 0;
    $partPts = 0;

    // Hierarchy: International counts for all; National counts for National/State/Club;
    // State counts for State/Club; Club counts for Club only.
    $levelOrder = ['Club', 'State', 'National', 'International'];
    $cascadeTargets = [
        'International' => ['International', 'National', 'State', 'Club'],
        'National' => ['National', 'State', 'Club'],
        'State' => ['State', 'Club'],
        'Club' => ['Club'],
    ];

    $byLevel = [];
    foreach ($levelOrder as $lvl) {
        $byLevel[$lvl] = [
            'level' => $lvl,
            'direct_bouts' => 0,
            'direct_wins' => 0,
            'direct_losses' => 0,
            'direct_draws' => 0,
            'direct_bout_points' => 0,
            'direct_modified_points' => 0,
            'direct_participation_points' => 0,
            'direct_combined_points' => 0,
            'eligible_bouts' => 0,
            'eligible_wins' => 0,
            'eligible_bout_points' => 0,
            'eligible_modified_points' => 0,
            'eligible_participation_points' => 0,
            'eligible_combined_points' => 0,
        ];
    }

    $byDivisionMap = [];
    $latestWeightKg = null;
    $latestWeightDate = null;
    $latestWeightComp = null;

    foreach ($fights as $f) {
        $fWeight = (isset($f['weight_kg']) && $f['weight_kg'] !== null && (float)$f['weight_kg'] > 0)
            ? round((float)$f['weight_kg'], 2)
            : null;
        if ($fWeight !== null && $latestWeightKg === null) {
            $latestWeightKg = $fWeight;
            $latestWeightDate = $f['bout_date'] ?? null;
            $latestWeightComp = $f['competition'] ?? null;
        }
        $o = strtolower((string)($f['outcome'] ?? ''));
        $isWin = ($o === 'win');
        $isLoss = ($o === 'loss');
        if ($isWin) $wins++;
        elseif ($isLoss) $losses++;
        else $draws++;

        $bp = (int)($f['bout_points'] ?? 0);
        $mp = isset($f['modified_points']) && (int)$f['modified_points'] > 0
            ? (int)$f['modified_points']
            : ($isWin && empty($f['opponent_rank']) ? $bp : (int)($f['modified_points'] ?? 0));
        $pp = (int)($f['participation_points'] ?? 0);
        $cp = $mp + $pp;

        $boutPts += $bp;
        $modPts += $mp;
        $partPts += $pp;

        $lvl = fight_normalize_event_level($f['event_level'] ?? 'Club');

        // Direct tier stats
        $byLevel[$lvl]['direct_bouts']++;
        if ($isWin) $byLevel[$lvl]['direct_wins']++;
        elseif ($isLoss) $byLevel[$lvl]['direct_losses']++;
        else $byLevel[$lvl]['direct_draws']++;
        $byLevel[$lvl]['direct_bout_points'] += $bp;
        $byLevel[$lvl]['direct_modified_points'] += $mp;
        $byLevel[$lvl]['direct_participation_points'] += $pp;
        $byLevel[$lvl]['direct_combined_points'] += $cp;

        // Cascading eligible tier stats
        foreach ($cascadeTargets[$lvl] as $targetLvl) {
            $byLevel[$targetLvl]['eligible_bouts']++;
            if ($isWin) $byLevel[$targetLvl]['eligible_wins']++;
            $byLevel[$targetLvl]['eligible_bout_points'] += $bp;
            $byLevel[$targetLvl]['eligible_modified_points'] += $mp;
            $byLevel[$targetLvl]['eligible_participation_points'] += $pp;
            $byLevel[$targetLvl]['eligible_combined_points'] += $cp;
        }

        // Division grouping
        $divName = trim((string)($f['division'] ?? ''));
        if ($divName === '') {
            $divName = 'Unspecified Division';
        }
        $divKey = strtolower($divName);
        if (!isset($byDivisionMap[$divKey])) {
            $byDivisionMap[$divKey] = [
                'division' => $divName,
                'bouts' => 0,
                'wins' => 0,
                'losses' => 0,
                'draws' => 0,
                'bout_points' => 0,
                'modified_points' => 0,
                'participation_points' => 0,
                'combined_modified_points' => 0,
                'latest_weight_kg' => null,
                'eligible_by_level' => [
                    'Club' => 0,
                    'State' => 0,
                    'National' => 0,
                    'International' => 0,
                ],
                'eligible_mod_by_level' => [
                    'Club' => 0,
                    'State' => 0,
                    'National' => 0,
                    'International' => 0,
                ],
            ];
        }
        $d =& $byDivisionMap[$divKey];
        if ($fWeight !== null && $d['latest_weight_kg'] === null) {
            $d['latest_weight_kg'] = $fWeight;
        }
        $d['bouts']++;
        if ($isWin) $d['wins']++;
        elseif ($isLoss) $d['losses']++;
        else $d['draws']++;
        $d['bout_points'] += $bp;
        $d['modified_points'] += $mp;
        $d['participation_points'] += $pp;
        $d['combined_modified_points'] += $cp;
        foreach ($cascadeTargets[$lvl] as $targetLvl) {
            $d['eligible_by_level'][$targetLvl] += $cp;
            $d['eligible_mod_by_level'][$targetLvl] += $mp;
        }
        unset($d);
    }

    // Sort divisions: highest combined points first, 'Unspecified Division' last
    $byDivision = array_values($byDivisionMap);
    usort($byDivision, static function (array $a, array $b): int {
        $aUnspec = ($a['division'] === 'Unspecified Division') ? 1 : 0;
        $bUnspec = ($b['division'] === 'Unspecified Division') ? 1 : 0;
        if ($aUnspec !== $bUnspec) return $aUnspec <=> $bUnspec;
        if ($b['combined_modified_points'] !== $a['combined_modified_points']) {
            return $b['combined_modified_points'] <=> $a['combined_modified_points'];
        }
        return strcasecmp($a['division'], $b['division']);
    });

    return [
        'total' => count($fights),
        'wins' => $wins,
        'losses' => $losses,
        'draws' => $draws,
        'bout_points' => $boutPts,
        'modified_points' => $modPts,
        'participation_points' => $partPts,
        'combined_shiai_points' => $boutPts + $partPts,
        'combined_modified_points' => $modPts + $partPts,
        'latest_weight_kg' => $latestWeightKg,
        'latest_weight_date' => $latestWeightDate,
        'latest_weight_competition' => $latestWeightComp,
        'by_level' => $byLevel,
        'by_division' => $byDivision,
    ];
}

// ---- Weight, Strength Load & Performance Characteristics Helpers -------------

function judo_weight_classes(): array {
    return [
        '' => '— Not Set —',
        '-60 kg (Men / U21)' => '-60 kg (IJF Men)',
        '-66 kg (Men / U21)' => '-66 kg (IJF Men)',
        '-73 kg (Men / U21)' => '-73 kg (IJF Men)',
        '-81 kg (Men / U21)' => '-81 kg (IJF Men)',
        '-90 kg (Men / U21)' => '-90 kg (IJF Men)',
        '-100 kg (Men / U21)' => '-100 kg (IJF Men)',
        '+100 kg (Men / U21)' => '+100 kg (IJF Men Heavyweight)',
        '-48 kg (Women / U21)' => '-48 kg (IJF Women)',
        '-52 kg (Women / U21)' => '-52 kg (IJF Women)',
        '-57 kg (Women / U21)' => '-57 kg (IJF Women)',
        '-63 kg (Women / U21)' => '-63 kg (IJF Women)',
        '-70 kg (Women / U21)' => '-70 kg (IJF Women)',
        '-78 kg (Women / U21)' => '-78 kg (IJF Women)',
        '+78 kg (Women / U21)' => '+78 kg (IJF Women Heavyweight)',
        'Open Weight' => 'Open Weight (Unrestricted)',
    ];
}

function weight_class_limit_kg(?string $weightClass): ?float {
    $wc = trim((string)$weightClass);
    if ($wc === '' || str_starts_with($wc, '+')) return null;
    if (preg_match('/-(\d+(?:\.\d+)?)\s*kg/i', $wc, $m)) {
        return (float)$m[1];
    }
    return null;
}

function strength_exercise_presets(): array {
    return [
        'Back Squat',
        'Front Squat',
        'Trap Bar Deadlift',
        'Deadlift',
        'Romanian Deadlift',
        'Bench Press',
        'Incline Bench Press',
        'Overhead Press',
        'Weighted Pull-Up',
        'Gi / Towel Pull-Up',
        'Bent-Over Row',
        'Pendlay Row',
        'Power Clean',
        'Hang Clean',
        'Bulgarian Split Squat',
        'Hip Thrust',
        'Weighted Dip',
        "Farmer's Walk",
        'Sled Push / Pull',
    ];
}

function strength_session_templates(): array {
    return [
        [
            'id' => 'judo_power_pull',
            'label' => 'Judo Power & Pull',
            'title' => 'Judo Power & Pulling Strength',
            'duration' => 75,
            'exercises' => [
                ['name' => 'Back Squat', 'sets' => 4, 'reps' => 5, 'load' => '', 'includes_bw' => false],
                ['name' => 'Power Clean', 'sets' => 4, 'reps' => 3, 'load' => '', 'includes_bw' => false],
                ['name' => 'Weighted Pull-Up', 'sets' => 4, 'reps' => 6, 'load' => '', 'includes_bw' => true],
                ['name' => 'Bent-Over Row', 'sets' => 3, 'reps' => 8, 'load' => '', 'includes_bw' => false],
            ],
        ],
        [
            'id' => 'grip_posterior',
            'label' => 'Grip & Posterior Chain',
            'title' => 'Grip Endurance & Posterior Chain',
            'duration' => 65,
            'exercises' => [
                ['name' => 'Trap Bar Deadlift', 'sets' => 4, 'reps' => 5, 'load' => '', 'includes_bw' => false],
                ['name' => 'Romanian Deadlift', 'sets' => 3, 'reps' => 8, 'load' => '', 'includes_bw' => false],
                ['name' => 'Gi / Towel Pull-Up', 'sets' => 4, 'reps' => 6, 'load' => '', 'includes_bw' => true],
                ['name' => "Farmer's Walk", 'sets' => 4, 'reps' => 1, 'load' => '', 'includes_bw' => false],
            ],
        ],
        [
            'id' => 'upper_push_row',
            'label' => 'Upper Push & Pull',
            'title' => 'Upper Body Push & Pull Strength',
            'duration' => 60,
            'exercises' => [
                ['name' => 'Bench Press', 'sets' => 4, 'reps' => 5, 'load' => '', 'includes_bw' => false],
                ['name' => 'Overhead Press', 'sets' => 3, 'reps' => 6, 'load' => '', 'includes_bw' => false],
                ['name' => 'Weighted Dip', 'sets' => 3, 'reps' => 8, 'load' => '', 'includes_bw' => true],
                ['name' => 'Pendlay Row', 'sets' => 3, 'reps' => 8, 'load' => '', 'includes_bw' => false],
            ],
        ],
        [
            'id' => 'explosive_shiai',
            'label' => 'Explosive Shiai Power',
            'title' => 'Explosive Shiai Power & Legs',
            'duration' => 60,
            'exercises' => [
                ['name' => 'Front Squat', 'sets' => 3, 'reps' => 4, 'load' => '', 'includes_bw' => false],
                ['name' => 'Hang Clean', 'sets' => 4, 'reps' => 3, 'load' => '', 'includes_bw' => false],
                ['name' => 'Bulgarian Split Squat', 'sets' => 3, 'reps' => 6, 'load' => '', 'includes_bw' => false],
                ['name' => 'Sled Push / Pull', 'sets' => 4, 'reps' => 1, 'load' => '', 'includes_bw' => false],
            ],
        ],
    ];
}

function user_weekly_workload_series(int $userId, int $weeks = 8): array {
    $weeks = max(4, min(16, $weeks));
    $today = new DateTimeImmutable('today');
    $mondayOffset = ((int)$today->format('N')) - 1;
    $currentMonday = $today->modify("-{$mondayOffset} days");
    $startMonday = $currentMonday->modify('-' . ($weeks - 1) . ' weeks');
    $startDate = $startMonday->format('Y-m-d');

    $buckets = [];
    for ($i = 0; $i < $weeks; $i++) {
        $wkStart = $startMonday->modify("+{$i} weeks");
        $wkKey = $wkStart->format('Y-m-d');
        $buckets[$wkKey] = [
            'week_start' => $wkKey,
            'label' => $wkStart->format('j M'),
            'sessions' => 0,
            'mins' => 0,
            'load_au' => 0,
            'volume_load_kg' => 0.0,
        ];
    }

    $stmt = db()->prepare("SELECT log_date, duration_mins, rpe, volume_load_kg
        FROM training_logs
        WHERE user_id = ? AND log_date >= ?
        ORDER BY log_date ASC");
    $stmt->execute([$userId, $startDate]);
    foreach ($stmt->fetchAll() as $r) {
        try {
            $dt = new DateTimeImmutable((string)$r['log_date']);
        } catch (Exception $e) {
            continue;
        }
        $off = ((int)$dt->format('N')) - 1;
        $wkKey = $dt->modify("-{$off} days")->format('Y-m-d');
        if (!isset($buckets[$wkKey])) continue;
        $buckets[$wkKey]['sessions']++;
        $dur = (int)($r['duration_mins'] ?? 0);
        $buckets[$wkKey]['mins'] += $dur;
        if (isset($r['rpe']) && $r['rpe'] !== null && (int)$r['rpe'] > 0) {
            $buckets[$wkKey]['load_au'] += $dur * (int)$r['rpe'];
        }
        if (isset($r['volume_load_kg']) && $r['volume_load_kg'] !== null) {
            $buckets[$wkKey]['volume_load_kg'] += (float)$r['volume_load_kg'];
        }
    }

    foreach ($buckets as &$b) {
        $b['hours'] = round($b['mins'] / 60, 1);
        $b['volume_load_kg'] = round($b['volume_load_kg'], 1);
    }
    unset($b);
    return array_values($buckets);
}

function performance_metric_presets(): array {
    return [
        'Body Composition' => [
            ['name' => 'Body Weight', 'unit' => 'kg', 'includes_bw' => false],
        ],
        'Strength' => [
            ['name' => 'Back Squat', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Front Squat', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Trap Bar Deadlift', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Deadlift', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Bench Press', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Overhead Press', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Weighted Pull-Up', 'unit' => 'kg', 'includes_bw' => true],
            ['name' => 'Gi / Towel Pull-Up', 'unit' => 'kg', 'includes_bw' => true],
            ['name' => 'Bent-Over Row', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Weighted Dip', 'unit' => 'kg', 'includes_bw' => true],
        ],
        'Power' => [
            ['name' => 'Power Clean', 'unit' => 'kg', 'includes_bw' => false],
            ['name' => 'Vertical Jump', 'unit' => 'cm', 'includes_bw' => false],
            ['name' => 'Standing Broad Jump', 'unit' => 'cm', 'includes_bw' => false],
            ['name' => 'Medicine Ball Chest Pass', 'unit' => 'm', 'includes_bw' => false],
        ],
        'Grip & Judo Specific' => [
            ['name' => 'Gi Dead Hang', 'unit' => 'sec', 'includes_bw' => false],
            ['name' => '30s Uchikomi Speed', 'unit' => 'reps', 'includes_bw' => false],
            ['name' => '60s Nage-Komi', 'unit' => 'reps', 'includes_bw' => false],
            ['name' => 'Rope Climb', 'unit' => 'sec', 'includes_bw' => false],
            ['name' => "Farmer's Walk Load", 'unit' => 'kg', 'includes_bw' => false],
        ],
        'Endurance / Cardio' => [
            ['name' => '2.4 km Run', 'unit' => 'min', 'includes_bw' => false],
            ['name' => '5 km Run', 'unit' => 'min', 'includes_bw' => false],
            ['name' => 'Beep / Yo-Yo Test', 'unit' => 'level', 'includes_bw' => false],
            ['name' => '2000m Row', 'unit' => 'min', 'includes_bw' => false],
            ['name' => 'Resting Heart Rate', 'unit' => 'bpm', 'includes_bw' => false],
        ],
    ];
}

function user_weight_history(int $userId, int $limit = 30): array {
    $db = db();
    $rows = [];

    $q1 = $db->prepare("SELECT id, bout_date AS recorded_date, weight_kg, competition AS context, 'Competition' AS source, created_at
        FROM fight_records WHERE user_id = ? AND weight_kg IS NOT NULL AND weight_kg > 0");
    $q1->execute([$userId]);
    foreach ($q1->fetchAll() as $r) {
        $rows[] = [
            'id' => (int)$r['id'],
            'date' => (string)$r['recorded_date'],
            'weight_kg' => round((float)$r['weight_kg'], 2),
            'source' => 'Competition',
            'priority' => 2,
            'context' => (string)($r['context'] ?: 'Competition Weigh-In'),
            'created_at' => (string)$r['created_at'],
        ];
    }

    $q2 = $db->prepare("SELECT id, log_date AS recorded_date, user_weight_kg AS weight_kg, title AS context, activity_type, created_at
        FROM training_logs WHERE user_id = ? AND user_weight_kg IS NOT NULL AND user_weight_kg > 0");
    $q2->execute([$userId]);
    foreach ($q2->fetchAll() as $r) {
        $rows[] = [
            'id' => (int)$r['id'],
            'date' => (string)$r['recorded_date'],
            'weight_kg' => round((float)$r['weight_kg'], 2),
            'source' => 'Training',
            'priority' => 1,
            'context' => (string)($r['context'] ?: $r['activity_type']),
            'created_at' => (string)$r['created_at'],
        ];
    }

    $q3 = $db->prepare("SELECT id, recorded_date, value AS weight_kg, notes AS context, created_at
        FROM performance_metrics WHERE user_id = ? AND LOWER(TRIM(metric_name)) = 'body weight' AND value > 0");
    $q3->execute([$userId]);
    foreach ($q3->fetchAll() as $r) {
        $rows[] = [
            'id' => (int)$r['id'],
            'date' => (string)$r['recorded_date'],
            'weight_kg' => round((float)$r['weight_kg'], 2),
            'source' => 'Check-In',
            'priority' => 3,
            'context' => trim((string)($r['context'] ?? '')) ?: 'Weight Check-In',
            'created_at' => (string)$r['created_at'],
        ];
    }

    usort($rows, static function (array $a, array $b): int {
        $cmp = strcmp($b['date'], $a['date']);
        if ($cmp !== 0) return $cmp;
        $cmpTs = strcmp($b['created_at'], $a['created_at']);
        if ($cmpTs !== 0) return $cmpTs;
        if ($b['priority'] !== $a['priority']) return $b['priority'] <=> $a['priority'];
        return $b['id'] <=> $a['id'];
    });

    if ($limit > 0 && count($rows) > $limit) {
        $rows = array_slice($rows, 0, $limit);
    }
    return $rows;
}

function user_latest_weight_kg(int $userId): ?float {
    $history = user_weight_history($userId, 1);
    if (!empty($history)) {
        return (float)$history[0]['weight_kg'];
    }
    $u = user_find_by_id($userId);
    if ($u && isset($u['current_weight_kg']) && $u['current_weight_kg'] !== null && (float)$u['current_weight_kg'] > 0) {
        return round((float)$u['current_weight_kg'], 2);
    }
    return null;
}

function user_sync_current_weight(int $userId): ?float {
    $history = user_weight_history($userId, 1);
    if (!empty($history)) {
        $w = (float)$history[0]['weight_kg'];
        $stmt = db()->prepare("UPDATE users SET current_weight_kg = ? WHERE id = ?");
        $stmt->execute([$w, $userId]);
        return $w;
    }
    $u = user_find_by_id($userId);
    return ($u && isset($u['current_weight_kg']) && (float)$u['current_weight_kg'] > 0)
        ? round((float)$u['current_weight_kg'], 2)
        : null;
}

function training_normalize_exercises(array $data, ?float $userWeightKg): array {
    $items = [];

    if (!empty($data['exercises']) && is_array($data['exercises'])) {
        foreach ($data['exercises'] as $ex) {
            if (!is_array($ex)) continue;
            $name = trim((string)($ex['name'] ?? ''));
            if ($name === '') continue;
            $items[] = [
                'name' => $name,
                'sets' => max(1, (int)($ex['sets'] ?? 1)),
                'reps' => max(1, (int)($ex['reps'] ?? 1)),
                'load_kg' => parse_non_negative_float($ex['load_kg'] ?? 0) ?? 0.0,
                'includes_bw' => !empty($ex['includes_bw']),
            ];
        }
    } elseif (!empty($data['exercise_name']) && is_array($data['exercise_name'])) {
        $names = $data['exercise_name'];
        $setsArr = is_array($data['exercise_sets'] ?? null) ? $data['exercise_sets'] : [];
        $repsArr = is_array($data['exercise_reps'] ?? null) ? $data['exercise_reps'] : [];
        $loadArr = is_array($data['exercise_load'] ?? null) ? $data['exercise_load'] : [];
        $bwArr = is_array($data['exercise_includes_bw'] ?? null) ? $data['exercise_includes_bw'] : [];

        foreach ($names as $idx => $rawName) {
            $name = trim((string)$rawName);
            if ($name === '') continue;
            $items[] = [
                'name' => $name,
                'sets' => max(1, (int)($setsArr[$idx] ?? 1)),
                'reps' => max(1, (int)($repsArr[$idx] ?? 1)),
                'load_kg' => parse_non_negative_float($loadArr[$idx] ?? 0) ?? 0.0,
                'includes_bw' => !empty($bwArr[$idx]),
            ];
        }
    }

    $normalized = [];
    $totalVolume = 0.0;
    $peakLoad = 0.0;
    $totalSets = 0;
    $repsSum = 0;

    foreach ($items as $it) {
        $addedLoad = $it['load_kg'];
        $incBw = $it['includes_bw'];
        $effLoad = ($incBw && $userWeightKg !== null && $userWeightKg > 0)
            ? round($userWeightKg + $addedLoad, 2)
            : $addedLoad;
        $vol = round($it['sets'] * $it['reps'] * $effLoad, 1);
        $bwRatio = ($userWeightKg !== null && $userWeightKg > 0 && $effLoad > 0)
            ? round($effLoad / $userWeightKg, 2)
            : null;
        $est1rm = ($effLoad > 0)
            ? ($it['reps'] === 1 ? round($effLoad, 1) : round($effLoad * (1 + $it['reps'] / 30), 1))
            : null;
        $est1rmRatio = ($userWeightKg !== null && $userWeightKg > 0 && $est1rm !== null)
            ? round($est1rm / $userWeightKg, 2)
            : null;

        $totalVolume += $vol;
        if ($effLoad > $peakLoad) $peakLoad = $effLoad;
        $totalSets += $it['sets'];
        $repsSum += $it['reps'];

        $normalized[] = [
            'name' => $it['name'],
            'sets' => $it['sets'],
            'reps' => $it['reps'],
            'load_kg' => $addedLoad,
            'includes_bw' => $incBw,
            'effective_load_kg' => $effLoad,
            'volume_load_kg' => $vol,
            'bw_ratio' => $bwRatio,
            'est_1rm_kg' => $est1rm,
            'est_1rm_bw_ratio' => $est1rmRatio,
        ];
    }

    $count = count($normalized);
    return [
        'exercises' => $normalized,
        'peak_load_kg' => $peakLoad > 0 ? round($peakLoad, 2) : null,
        'total_sets' => $totalSets > 0 ? $totalSets : null,
        'avg_reps' => $count > 0 ? (int)round($repsSum / $count) : null,
        'total_volume_load_kg' => $totalVolume > 0 ? round($totalVolume, 1) : null,
    ];
}

function performance_metric_add(int $userId, array $data, ?int $actorId = null): int {
    $date = trim((string)($data['recorded_date'] ?? '')) ?: date('Y-m-d');
    $category = trim((string)($data['category'] ?? 'Strength')) ?: 'Strength';
    $metricName = trim((string)($data['metric_name'] ?? ''));
    $value = parse_non_negative_float($data['value'] ?? null);
    if ($metricName === '' || $value === null) {
        return 0;
    }
    $unit = trim((string)($data['unit'] ?? 'kg')) ?: 'kg';
    $includesBw = !empty($data['includes_bw']) ? 1 : 0;

    $userWeightKg = parse_positive_float($data['user_weight_kg'] ?? null);
    if (strcasecmp($metricName, 'Body Weight') === 0 && $unit === 'kg' && $value > 0) {
        $userWeightKg = $value;
    } elseif ($userWeightKg === null) {
        $userWeightKg = user_latest_weight_kg($userId);
    }

    $relBw = null;
    if ($unit === 'kg' && strcasecmp($metricName, 'Body Weight') !== 0 && $userWeightKg !== null && $userWeightKg > 0) {
        $effectiveVal = $includesBw ? ($userWeightKg + $value) : $value;
        if ($effectiveVal > 0) {
            $relBw = round($effectiveVal / $userWeightKg, 2);
        }
    }

    $stmt = db()->prepare("INSERT INTO performance_metrics
        (user_id, recorded_date, category, metric_name, value, unit, user_weight_kg, relative_to_bw, includes_bw, notes, training_log_id, recorded_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        $date,
        $category,
        $metricName,
        $value,
        $unit,
        $userWeightKg,
        $relBw,
        $includesBw,
        trim((string)($data['notes'] ?? '')) ?: null,
        !empty($data['training_log_id']) ? (int)$data['training_log_id'] : null,
        $actorId,
        now(),
    ]);
    $newId = (int)db()->lastInsertId();

    if (strcasecmp($metricName, 'Body Weight') === 0) {
        user_sync_current_weight($userId);
    }

    return $newId;
}

function performance_metric_delete(int $metricId, int $userId): void {
    $stmt = db()->prepare("DELETE FROM performance_metrics WHERE id = ? AND user_id = ?");
    $stmt->execute([$metricId, $userId]);
    user_sync_current_weight($userId);
}

function performance_metric_update(int $metricId, int $userId, array $data): void {
    $chk = db()->prepare("SELECT * FROM performance_metrics WHERE id = ? AND user_id = ? LIMIT 1");
    $chk->execute([$metricId, $userId]);
    $existing = $chk->fetch();
    if (!$existing) return;

    $date = trim((string)($data['recorded_date'] ?? $existing['recorded_date'])) ?: $existing['recorded_date'];
    $category = trim((string)($data['category'] ?? $existing['category'])) ?: $existing['category'];
    $metricName = trim((string)($data['metric_name'] ?? $existing['metric_name'])) ?: $existing['metric_name'];
    $value = is_numeric($data['value'] ?? null) ? (float)$data['value'] : (float)$existing['value'];
    $unit = trim((string)($data['unit'] ?? $existing['unit'])) ?: $existing['unit'];
    $includesBw = !empty($data['includes_bw']) ? 1 : 0;
    $userWeightKg = parse_positive_float($data['user_weight_kg'] ?? ($existing['user_weight_kg'] ?? null));
    if (strcasecmp($metricName, 'Body Weight') === 0 && $unit === 'kg' && $value > 0) {
        $userWeightKg = $value;
    }
    $relBw = null;
    if ($unit === 'kg' && strcasecmp($metricName, 'Body Weight') !== 0 && $userWeightKg !== null && $userWeightKg > 0) {
        $effectiveVal = $includesBw ? ($userWeightKg + $value) : $value;
        if ($effectiveVal > 0) $relBw = round($effectiveVal / $userWeightKg, 2);
    }

    $stmt = db()->prepare("UPDATE performance_metrics SET
        recorded_date = ?, category = ?, metric_name = ?, value = ?, unit = ?,
        user_weight_kg = ?, relative_to_bw = ?, includes_bw = ?, notes = ?
        WHERE id = ? AND user_id = ?");
    $stmt->execute([
        $date, $category, $metricName, $value, $unit,
        $userWeightKg, $relBw, $includesBw,
        trim((string)($data['notes'] ?? ($existing['notes'] ?? ''))) ?: null,
        $metricId, $userId,
    ]);
    if (strcasecmp($metricName, 'Body Weight') === 0) {
        user_sync_current_weight($userId);
    }
}

function user_performance_metrics_list(int $userId, int $limit = 60): array {
    $stmt = db()->prepare("SELECT * FROM performance_metrics WHERE user_id = ? ORDER BY recorded_date DESC, id DESC LIMIT ?");
    $stmt->execute([$userId, $limit]);
    return $stmt->fetchAll();
}

function user_performance_summary(int $userId): array {
    $u = user_find_by_id($userId);
    $weightHistory = user_weight_history($userId, 30);
    $latestWeight = $weightHistory[0] ?? null;
    if (!$latestWeight && $u && isset($u['current_weight_kg']) && (float)$u['current_weight_kg'] > 0) {
        $latestWeight = [
            'date' => substr((string)($u['created_at'] ?? date('Y-m-d')), 0, 10),
            'weight_kg' => round((float)$u['current_weight_kg'], 2),
            'source' => 'Profile',
            'context' => 'Profile Weight',
        ];
    }
    $prevWeight = $weightHistory[1] ?? null;
    $weightDelta = ($latestWeight && $prevWeight)
        ? round($latestWeight['weight_kg'] - $prevWeight['weight_kg'], 2)
        : null;

    $targetClass = trim((string)($u['target_weight_class'] ?? ''));
    $classLimitKg = weight_class_limit_kg($targetClass);
    $classDeltaKg = ($latestWeight && $classLimitKg !== null)
        ? round($latestWeight['weight_kg'] - $classLimitKg, 2)
        : null;

    $metrics = user_performance_metrics_list($userId, 200);
    $lowerBetterMetrics = ['2.4 km run', '5 km run', '2000m row', 'rope climb', 'resting heart rate'];
    $byMetric = [];
    $peakRelativeStrength = null;

    foreach ($metrics as $m) {
        $name = trim((string)$m['metric_name']);
        if (strcasecmp($name, 'Body Weight') === 0) continue;
        $key = strtolower($name);
        $val = (float)$m['value'];
        $rel = isset($m['relative_to_bw']) && $m['relative_to_bw'] !== null ? (float)$m['relative_to_bw'] : null;
        $isLowerBetter = in_array($key, $lowerBetterMetrics, true);

        if ($rel !== null && ($peakRelativeStrength === null || $rel > $peakRelativeStrength['relative_to_bw'])) {
            $peakRelativeStrength = [
                'metric_name' => $name,
                'value' => $val,
                'unit' => $m['unit'],
                'includes_bw' => !empty($m['includes_bw']),
                'user_weight_kg' => $m['user_weight_kg'] !== null ? (float)$m['user_weight_kg'] : null,
                'relative_to_bw' => $rel,
                'recorded_date' => $m['recorded_date'],
            ];
        }

        if (!isset($byMetric[$key])) {
            $byMetric[$key] = [
                'metric_name' => $name,
                'category' => $m['category'],
                'unit' => $m['unit'],
                'includes_bw' => !empty($m['includes_bw']),
                'latest_value' => $val,
                'latest_user_weight_kg' => $m['user_weight_kg'] !== null ? (float)$m['user_weight_kg'] : null,
                'latest_relative_bw' => $rel,
                'latest_date' => $m['recorded_date'],
                'best_value' => $val,
                'best_relative_bw' => $rel,
                'best_date' => $m['recorded_date'],
                'best_user_weight_kg' => $m['user_weight_kg'] !== null ? (float)$m['user_weight_kg'] : null,
                'count' => 1,
            ];
        } else {
            $b =& $byMetric[$key];
            $b['count']++;
            $betterVal = $isLowerBetter ? ($val < $b['best_value']) : ($val > $b['best_value']);
            if ($betterVal) {
                $b['best_value'] = $val;
                $b['best_date'] = $m['recorded_date'];
                $b['best_user_weight_kg'] = $m['user_weight_kg'] !== null ? (float)$m['user_weight_kg'] : null;
            }
            if ($rel !== null && ($b['best_relative_bw'] === null || $rel > $b['best_relative_bw'])) {
                $b['best_relative_bw'] = $rel;
            }
            unset($b);
        }
    }

    return [
        'latest_weight' => $latestWeight,
        'prev_weight' => $prevWeight,
        'weight_delta_kg' => $weightDelta,
        'weight_history' => $weightHistory,
        'target_weight_class' => $targetClass,
        'class_limit_kg' => $classLimitKg,
        'class_delta_kg' => $classDeltaKg,
        'peak_relative_strength' => $peakRelativeStrength,
        'best_metrics' => array_values($byMetric),
        'recent_metrics' => array_slice($metrics, 0, 50),
    ];
}

// ---- Training Logs & Kiosk Check-In Queries --------------------------------

function user_training_list(int $userId, int $limit = 100): array {
    $stmt = db()->prepare("SELECT * FROM training_logs WHERE user_id = ? ORDER BY log_date DESC, id DESC LIMIT ?");
    $stmt->execute([$userId, $limit]);
    return $stmt->fetchAll();
}

function training_log_add(int $userId, array $data): int {
    $loc = trim((string)($data['location'] ?? ''));
    $logDate = ($data['log_date'] ?? '') ?: date('Y-m-d');
    $actType = $data['activity_type'] ?? 'Dojo Mat Session';

    $userWeightKg = parse_positive_float($data['user_weight_kg'] ?? null);
    $rpeRaw = trim((string)($data['rpe'] ?? ''));
    $rpe = ($rpeRaw !== '' && is_numeric($rpeRaw)) ? max(1, min(10, (int)$rpeRaw)) : null;

    $exResult = training_normalize_exercises($data, $userWeightKg);
    $exercises = $exResult['exercises'];
    $exercisesJson = !empty($exercises) ? json_encode($exercises, JSON_UNESCAPED_UNICODE) : null;

    $loadKg = parse_non_negative_float($data['load_kg'] ?? null) ?? $exResult['peak_load_kg'];
    $sets = (!empty($data['sets']) && is_numeric($data['sets'])) ? max(1, (int)$data['sets']) : $exResult['total_sets'];
    $reps = (!empty($data['reps']) && is_numeric($data['reps'])) ? max(1, (int)$data['reps']) : $exResult['avg_reps'];

    $volumeLoadKg = parse_non_negative_float($data['volume_load_kg'] ?? null) ?? $exResult['total_volume_load_kg'];
    if ($volumeLoadKg === null && $loadKg !== null && $sets !== null && $reps !== null) {
        $volumeLoadKg = round($sets * $reps * $loadKg, 1);
    }

    $stmt = db()->prepare("INSERT INTO training_logs
        (user_id, discipline, log_date, activity_type, title, location, duration_mins, intensity, user_weight_kg, load_kg, sets, reps, volume_load_kg, rpe, exercises_json, notes, verified_by, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        $data['discipline'] ?? 'judo',
        $logDate,
        $actType,
        trim((string)($data['title'] ?? 'Judo Training')),
        $loc !== '' ? $loc : null,
        max(1, (int)($data['duration_mins'] ?? 60)),
        $data['intensity'] ?? 'Moderate',
        $userWeightKg,
        $loadKg,
        $sets,
        $reps,
        $volumeLoadKg,
        $rpe,
        $exercisesJson,
        trim((string)($data['notes'] ?? '')),
        $data['verified_by'] ?? null,
        now()
    ]);
    $logId = (int)db()->lastInsertId();

    // Sync body weight and strength benchmarks into performance_metrics when present
    if ($userWeightKg !== null) {
        user_sync_current_weight($userId);
    }

    $syncPerf = !array_key_exists('sync_performance', $data) || !empty($data['sync_performance']);
    if ($syncPerf && !empty($exercises)) {
        // Record best working set per exercise in this session into performance_metrics
        $bestPerEx = [];
        foreach ($exercises as $ex) {
            if ($ex['load_kg'] <= 0 && !$ex['includes_bw']) continue;
            $k = strtolower($ex['name']);
            if (!isset($bestPerEx[$k]) || $ex['effective_load_kg'] > $bestPerEx[$k]['effective_load_kg']) {
                $bestPerEx[$k] = $ex;
            }
        }
        $cat = str_contains(strtolower($actType), 'power') ? 'Power' : 'Strength';
        foreach ($bestPerEx as $ex) {
            performance_metric_add($userId, [
                'recorded_date' => $logDate,
                'category' => $cat,
                'metric_name' => $ex['name'],
                'value' => $ex['load_kg'],
                'unit' => 'kg',
                'user_weight_kg' => $userWeightKg,
                'includes_bw' => $ex['includes_bw'] ? 1 : 0,
                'notes' => "{$ex['sets']}×{$ex['reps']} (Vol {$ex['volume_load_kg']} kg)",
                'training_log_id' => $logId,
            ], $data['verified_by'] ?? $userId);
        }
    }

    return $logId;
}

function training_log_delete(int $logId, int $userId): void {
    $stmt = db()->prepare("DELETE FROM training_logs WHERE id = ? AND user_id = ?");
    $stmt->execute([$logId, $userId]);
    user_sync_current_weight($userId);
}

function training_log_update(int $logId, int $userId, array $data): void {
    $chk = db()->prepare("SELECT * FROM training_logs WHERE id = ? AND user_id = ? LIMIT 1");
    $chk->execute([$logId, $userId]);
    $existing = $chk->fetch();
    if (!$existing) return;

    $logDate = trim((string)($data['log_date'] ?? $existing['log_date'])) ?: $existing['log_date'];
    $actType = trim((string)($data['activity_type'] ?? $existing['activity_type'])) ?: $existing['activity_type'];
    $title = trim((string)($data['title'] ?? $existing['title'])) ?: $existing['title'];
    $loc = trim((string)($data['location'] ?? ($existing['location'] ?? ''))) ?: null;
    $dur = max(1, (int)($data['duration_mins'] ?? $existing['duration_mins']));
    $intensity = trim((string)($data['intensity'] ?? $existing['intensity'])) ?: $existing['intensity'];
    $rpeRaw = trim((string)($data['rpe'] ?? ''));
    $rpe = ($rpeRaw !== '' && is_numeric($rpeRaw)) ? max(1, min(10, (int)$rpeRaw)) : null;
    $userWeightKg = array_key_exists('user_weight_kg', $data) ? parse_positive_float($data['user_weight_kg']) : $existing['user_weight_kg'];
    $notes = trim((string)($data['notes'] ?? ($existing['notes'] ?? '')));

    $stmt = db()->prepare("UPDATE training_logs SET
        log_date = ?, activity_type = ?, title = ?, location = ?,
        duration_mins = ?, intensity = ?, rpe = ?, user_weight_kg = ?, notes = ?
        WHERE id = ? AND user_id = ?");
    $stmt->execute([$logDate, $actType, $title, $loc, $dur, $intensity, $rpe, $userWeightKg, $notes, $logId, $userId]);
    if ($userWeightKg !== null) {
        user_sync_current_weight($userId);
    }
}

function today_mat_checkins(?string $date = null): array {
    $date = $date ?: date('Y-m-d');
    $stmt = db()->prepare("SELECT tl.*, u.name AS user_name, u.belt_rank, u.mon_rank, u.age_group
        FROM training_logs tl
        JOIN users u ON tl.user_id = u.id
        WHERE tl.log_date = ?
        ORDER BY tl.id DESC");
    $stmt->execute([$date]);
    return $stmt->fetchAll();
}

function user_checked_in_today(int $userId, ?string $date = null): bool {
    $date = $date ?: date('Y-m-d');
    $stmt = db()->prepare("SELECT COUNT(*) FROM training_logs WHERE user_id = ? AND log_date = ?");
    $stmt->execute([$userId, $date]);
    return ((int)$stmt->fetchColumn()) > 0;
}

function kiosk_recent_duplicate(int $userId, string $title, int $windowSeconds = 120): bool {
    $cutoff = (new DateTimeImmutable("-{$windowSeconds} seconds", new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    $stmt = db()->prepare("SELECT COUNT(*) FROM training_logs WHERE user_id = ? AND title = ? AND created_at >= ?");
    $stmt->execute([$userId, $title, $cutoff]);
    return ((int)$stmt->fetchColumn()) > 0;
}

function user_training_stats(int $userId): array {
    $d7 = date('Y-m-d', strtotime('-6 days'));
    $d28 = date('Y-m-d', strtotime('-27 days'));
    $stmt = db()->prepare("SELECT
        COUNT(*) AS total_sessions,
        COALESCE(SUM(duration_mins), 0) AS total_mins,
        COALESCE(SUM(CASE WHEN activity_type IN ('Dojo Mat Session', 'Randori / Shiai', 'Kata Practice', 'Grading Seminar / Coaching Clinic') THEN 1 ELSE 0 END), 0) AS mat_sessions,
        COALESCE(SUM(CASE WHEN activity_type NOT IN ('Dojo Mat Session', 'Randori / Shiai', 'Kata Practice', 'Grading Seminar / Coaching Clinic') THEN 1 ELSE 0 END), 0) AS conditioning_sessions,
        COALESCE(SUM(CASE WHEN activity_type = 'Weights / Strength & Conditioning' OR volume_load_kg > 0 OR load_kg > 0 THEN 1 ELSE 0 END), 0) AS strength_sessions,
        COALESCE(SUM(volume_load_kg), 0) AS total_volume_load_kg,
        COALESCE(SUM(CASE WHEN log_date >= ? THEN COALESCE(volume_load_kg, 0) ELSE 0 END), 0) AS volume_load_7d_kg,
        COALESCE(SUM(CASE WHEN log_date >= ? THEN COALESCE(volume_load_kg, 0) ELSE 0 END), 0) AS volume_load_28d_kg,
        COALESCE(SUM(CASE WHEN log_date >= ? AND rpe IS NOT NULL THEN duration_mins * rpe ELSE 0 END), 0) AS load_au_7d,
        COALESCE(SUM(CASE WHEN log_date >= ? AND rpe IS NOT NULL THEN duration_mins * rpe ELSE 0 END), 0) AS load_au_28d,
        AVG(CASE WHEN rpe IS NOT NULL THEN rpe END) AS avg_rpe
        FROM training_logs WHERE user_id = ?");
    $stmt->execute([$d7, $d28, $d7, $d28, $userId]);
    $row = $stmt->fetch() ?: [
        'total_sessions' => 0, 'total_mins' => 0, 'mat_sessions' => 0, 'conditioning_sessions' => 0,
        'strength_sessions' => 0, 'total_volume_load_kg' => 0, 'volume_load_7d_kg' => 0,
        'volume_load_28d_kg' => 0, 'load_au_7d' => 0, 'load_au_28d' => 0, 'avg_rpe' => null,
    ];
    $row['total_hours'] = round(((int)$row['total_mins']) / 60, 1);
    $row['total_volume_load_kg'] = round((float)$row['total_volume_load_kg'], 1);
    $row['volume_load_7d_kg'] = round((float)$row['volume_load_7d_kg'], 1);
    $row['volume_load_28d_kg'] = round((float)$row['volume_load_28d_kg'], 1);
    $row['load_au_7d'] = (int)$row['load_au_7d'];
    $row['load_au_28d'] = (int)$row['load_au_28d'];
    $row['avg_rpe'] = $row['avg_rpe'] !== null ? round((float)$row['avg_rpe'], 1) : null;
    $row['latest_weight_kg'] = user_latest_weight_kg($userId);
    return $row;
}

// ---- Portable Martial Arts Passport Import ---------------------------------

function passport_import_json(int $targetUserId, array $payload, int $actorId): array {
    $importedFights = 0;
    $importedLogs = 0;
    $importedProgress = 0;
    $importedMetrics = 0;

    if (!empty($payload['member']) && is_array($payload['member'])) {
        $memberUpdates = [];
        if (!empty($payload['member']['discipline_ranks']) && is_array($payload['member']['discipline_ranks'])) {
            $u = user_find_by_id($targetUserId);
            $existing = $u ? user_discipline_ranks($u) : [];
            $merged = array_merge($existing, $payload['member']['discipline_ranks']);
            $memberUpdates['discipline_ranks'] = json_encode($merged, JSON_UNESCAPED_UNICODE);
        }
        if (isset($payload['member']['current_weight_kg'])) {
            $w = parse_positive_float($payload['member']['current_weight_kg']);
            if ($w !== null) $memberUpdates['current_weight_kg'] = $w;
        }
        if (!empty($payload['member']['target_weight_class'])) {
            $memberUpdates['target_weight_class'] = trim((string)$payload['member']['target_weight_class']);
        }
        if (!empty($memberUpdates)) {
            user_update_profile($targetUserId, $memberUpdates);
        }
    }

    if (!empty($payload['progression']['items']) && is_array($payload['progression']['items'])) {
        foreach ($payload['progression']['items'] as $itemKey => $itemData) {
            $status = $itemData['status'] ?? 'passed';
            $notes = $itemData['notes'] ?? null;
            progress_toggle($targetUserId, (string)$itemKey, $status !== 'failed', 'import', $actorId, $notes, $status);
            $importedProgress++;
        }
    }

    if (!empty($payload['fight_record']['bouts']) && is_array($payload['fight_record']['bouts'])) {
        foreach ($payload['fight_record']['bouts'] as $b) {
            if (empty($b['competition']) || empty($b['opponent'])) continue;
            fight_record_add($targetUserId, $b, $actorId);
            $importedFights++;
        }
    }

    if (!empty($payload['training_log']['sessions']) && is_array($payload['training_log']['sessions'])) {
        foreach ($payload['training_log']['sessions'] as $s) {
            if (empty($s['title'])) continue;
            if (!empty($s['exercises_json']) && empty($s['exercises']) && is_string($s['exercises_json'])) {
                $decodedEx = json_decode($s['exercises_json'], true);
                if (is_array($decodedEx)) $s['exercises'] = $decodedEx;
            }
            $s['sync_performance'] = false; // Performance metrics imported directly below if present
            training_log_add($targetUserId, $s);
            $importedLogs++;
        }
    }

    if (!empty($payload['performance_characteristics']['metrics']) && is_array($payload['performance_characteristics']['metrics'])) {
        foreach ($payload['performance_characteristics']['metrics'] as $pm) {
            if (empty($pm['metric_name']) || !isset($pm['value'])) continue;
            if (performance_metric_add($targetUserId, $pm, $actorId) > 0) {
                $importedMetrics++;
            }
        }
    }

    log_event('passport_imported', $targetUserId, "Imported $importedProgress items, $importedFights fights, $importedLogs training logs, $importedMetrics metrics", $actorId);
    return [
        'progress' => $importedProgress,
        'fights' => $importedFights,
        'logs' => $importedLogs,
        'metrics' => $importedMetrics,
    ];
}

// ---- Portal Settings & Kiosk PIN / Feedback Helpers ------------------------

function portal_setting_get(string $key, ?string $default = null): ?string {
    $stmt = db()->prepare("SELECT setting_value FROM portal_settings WHERE setting_key = ? LIMIT 1");
    $stmt->execute([$key]);
    $val = $stmt->fetchColumn();
    return ($val !== false && $val !== null && $val !== '') ? (string)$val : $default;
}

function portal_setting_set(string $key, ?string $value): void {
    $stmt = db()->prepare("INSERT INTO portal_settings (setting_key, setting_value, updated_at)
        VALUES (?, ?, ?)
        ON CONFLICT(setting_key) DO UPDATE SET setting_value = ?, updated_at = ?");
    $now = now();
    $stmt->execute([$key, $value, $now, $value, $now]);
}

// ---- Whitelabel Club Branding & Customisable Settings --------------------

function club_defaults(): array {
    return [
        'club_name' => env('JUDO_CLUB_NAME', 'Your Taekwondo Dojang'),
        'club_kanji' => env('JUDO_CLUB_KANJI', '태권'),
        'club_wordmark_main' => env('JUDO_WORDMARK_MAIN', 'Taekwondo'),
        'club_wordmark_sub' => env('JUDO_WORDMARK_SUB', 'Club'),
        'club_badge' => env('JUDO_CLUB_BADGE', 'Taekwondo · 태권도'),
        'portal_title' => env('JUDO_PORTAL_TITLE', 'Taekwondo Club Grading & Training Portal'),
        'club_location' => env('JUDO_CLUB_LOCATION', 'Main Dojang'),
        'club_affiliation' => 'Kup & Dan Poomsae, Kyorugi & Breaking Standards',
        'cert_prefix' => env('JUDO_CERT_PREFIX', 'TKD'),
        'accent_color' => '#1B2A4A',
        'kakuin_label' => 'Official Dojang Seal',
        'hero_eyebrow' => 'Taekwondo · Grading & Training Portal',
        'hero_headline' => 'The Path from White Belt to Black Belt.',
        'hero_lede' => 'An independent, English-first digital grading syllabus, Poomsae tracker, sparring log, and training portal for Taekwondo clubs.',
        'exam_card_title' => 'Dojang Grading Standards',
        'exam_card_body' => 'Kibon fundamentals, Poomsae forms, Kyorugi sparring, and breaking demonstrations verified by your club instructors.',
        'footer_note' => 'Taekwondo Club Manager · Sovereign DoGymPortal Edition (MIT License)',
        'contact_email' => env('JUDO_ADMIN_EMAIL', ''),
        'kakuin_image_path' => '',
        'sensei_hanko_default_path' => '',
        'club_emblem_path' => '',
        'landing_poster_path' => '',
        'update_manifest_url' => env('JUDO_UPDATE_MANIFEST_URL', ''),
    ];
}

function club_settings(): array {
    static $cache = null;
    if ($cache !== null) return $cache;
    $defaults = club_defaults();
    try {
        $rows = db()->query("SELECT setting_key, setting_value FROM portal_settings")->fetchAll();
        foreach ($rows as $r) {
            $k = (string)$r['setting_key'];
            $v = (string)($r['setting_value'] ?? '');
            if (array_key_exists($k, $defaults) && $v !== '') {
                $defaults[$k] = $v;
            }
        }
    } catch (Throwable $e) {
        // Fallback to defaults if table not yet created
    }
    $cache = $defaults;
    return $cache;
}

function club_setting(string $key, ?string $fallback = null): string {
    $all = club_settings();
    if (isset($all[$key]) && $all[$key] !== '') {
        return (string)$all[$key];
    }
    return $fallback ?? '';
}

function club_cert_prefix(): string {
    $raw = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', club_setting('cert_prefix', 'JCM')));
    return $raw !== '' ? substr($raw, 0, 6) : 'JCM';
}

function club_image(string $type): string {
    $map = [
        'kakuin' => ['kakuin_image_path', 'img/hanko-kakuin-placeholder.svg'],
        'sensei_hanko' => ['sensei_hanko_default_path', 'img/hanko-sensei-placeholder.svg'],
        'emblem' => ['club_emblem_path', 'img/club-emblem-placeholder.svg'],
        'poster' => ['landing_poster_path', 'img/gokyo-poster.jpg'],
    ];
    if (!isset($map[$type])) return asset('img/club-emblem-placeholder.svg');
    [$settingKey, $defaultRel] = $map[$type];
    $custom = club_setting($settingKey, '');
    if ($custom !== '' && file_exists(APP_ROOT . '/assets/' . ltrim($custom, '/'))) {
        return asset($custom);
    }
    return asset($defaultRel);
}

function global_kiosk_pin(): string {
    return portal_setting_get('kiosk_global_pin', env('JUDO_KIOSK_PIN', '1882')) ?: '1882';
}

function kiosk_pin_hash(string $pin): string {
    $pin = trim($pin);
    return $pin === '' ? '' : password_hash($pin, PASSWORD_DEFAULT);
}

function kiosk_pin_verify(string $pin, ?string $stored): bool {
    $pin = trim($pin);
    $stored = trim((string)$stored);
    if ($pin === '' || $stored === '') return false;
    return password_verify($pin, $stored);
}

function kiosk_pin_is_duplicate(string $pin, int $excludeUserId = 0): ?string {
    $pin = trim($pin);
    if ($pin === '') return null;
    if (hash_equals(global_kiosk_pin(), $pin)) {
        return 'This PIN matches the Global Dojo Kiosk PIN. Please choose a different personal PIN.';
    }
    $stmt = db()->prepare("SELECT id, name, kiosk_pin FROM users WHERE kiosk_pin IS NOT NULL AND kiosk_pin != '' AND kiosk_login_enabled = 1 AND id != ? AND status = 'active'");
    $stmt->execute([$excludeUserId]);
    foreach ($stmt->fetchAll() as $row) {
        if (kiosk_pin_verify($pin, $row['kiosk_pin'])) {
            return 'This PIN is already in use for Kiosk unlock/login by another Sensei/Admin (' . $row['name'] . '). Please choose a unique PIN.';
        }
    }
    return null;
}

function kiosk_find_sensei_by_pin(string $pin): ?array {
    $pin = trim($pin);
    if ($pin === '') return null;
    $stmt = db()->prepare("SELECT * FROM users WHERE kiosk_pin IS NOT NULL AND kiosk_pin != '' AND kiosk_login_enabled = 1 AND status = 'active' AND (role IN ('sensei', 'admin') OR is_sensei = 1)");
    $stmt->execute();
    foreach ($stmt->fetchAll() as $u) {
        if (kiosk_pin_verify($pin, $u['kiosk_pin'])) {
            return $u;
        }
    }
    return null;
}

function client_ip(): string {
    return substr((string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'), 0, 64);
}

function rate_limit_blocked(string $scope, string $key = '', int $maxAttempts = 10, int $windowSeconds = 900): bool {
    $cutoff = (new DateTimeImmutable("-{$windowSeconds} seconds", new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
    $ip = client_ip();
    $k = hash('sha256', strtolower(trim($key)));
    $stmt = db()->prepare("SELECT COUNT(*) FROM login_attempts WHERE scope = ? AND attempt_key = ? AND ip = ? AND attempted_at >= ?");
    $stmt->execute([$scope, $k, $ip, $cutoff]);
    return ((int)$stmt->fetchColumn()) >= $maxAttempts;
}

function rate_limit_record(string $scope, string $key = ''): void {
    $ip = client_ip();
    $k = hash('sha256', strtolower(trim($key)));
    db()->prepare("INSERT INTO login_attempts (scope, attempt_key, ip, attempted_at) VALUES (?, ?, ?, ?)")
        ->execute([$scope, $k, $ip, now()]);
    if (random_int(1, 20) === 1) {
        $old = (new DateTimeImmutable('-24 hours', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
        db()->prepare("DELETE FROM login_attempts WHERE attempted_at < ?")->execute([$old]);
    }
}

function rate_limit_clear(string $scope, string $key = ''): void {
    $ip = client_ip();
    $k = hash('sha256', strtolower(trim($key)));
    db()->prepare("DELETE FROM login_attempts WHERE scope = ? AND attempt_key = ? AND ip = ?")
        ->execute([$scope, $k, $ip]);
}

function role_request_create(int $userId, int $requestedBy, string $type = 'is_sensei'): bool {
    $chk = db()->prepare("SELECT id FROM role_requests WHERE user_id = ? AND request_type = ? AND status = 'pending' LIMIT 1");
    $chk->execute([$userId, $type]);
    if ($chk->fetch()) return false;
    db()->prepare("INSERT INTO role_requests (user_id, requested_by, request_type, status, created_at) VALUES (?, ?, ?, 'pending', ?)")
        ->execute([$userId, $requestedBy, $type, now()]);
    return true;
}

function role_requests_pending(): array {
    return db()->query("SELECT rr.*, u.name AS target_name, u.email AS target_email, r.name AS requester_name
        FROM role_requests rr
        JOIN users u ON u.id = rr.user_id
        JOIN users r ON r.id = rr.requested_by
        WHERE rr.status = 'pending'
        ORDER BY rr.created_at DESC")->fetchAll();
}

function role_request_resolve(int $reqId, int $adminId, bool $approve): ?array {
    $stmt = db()->prepare("SELECT * FROM role_requests WHERE id = ? AND status = 'pending' LIMIT 1");
    $stmt->execute([$reqId]);
    $req = $stmt->fetch();
    if (!$req) return null;
    $newStatus = $approve ? 'approved' : 'declined';
    db()->prepare("UPDATE role_requests SET status = ?, reviewed_by = ?, reviewed_at = ? WHERE id = ?")
        ->execute([$newStatus, $adminId, now(), $reqId]);
    if ($approve && $req['request_type'] === 'is_sensei') {
        db()->prepare("UPDATE users SET is_sensei = 1 WHERE id = ?")->execute([(int)$req['user_id']]);
    }
    return $req;
}

function kiosk_feedback_add(int $userId, string $rating, ?string $comment = null, bool $wantContact = false, ?int $trainingLogId = null): int {
    $stmt = db()->prepare("INSERT INTO kiosk_feedback (user_id, training_log_id, rating, comment, want_contact, created_at)
        VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        $trainingLogId,
        $rating,
        trim((string)$comment) ?: null,
        $wantContact ? 1 : 0,
        now(),
    ]);
    return (int)db()->lastInsertId();
}

function kiosk_feedback_recent(int $limit = 30): array {
    $stmt = db()->prepare("SELECT kf.*, u.name AS user_name, u.belt_rank
        FROM kiosk_feedback kf
        JOIN users u ON kf.user_id = u.id
        ORDER BY kf.id DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function kiosk_feedback_mark_handled(int $fbId, int $senseiId): void {
    $stmt = db()->prepare("UPDATE kiosk_feedback SET handled_by = ?, handled_at = ? WHERE id = ?");
    $stmt->execute([$senseiId, now(), $fbId]);
}

// ---- Current Techniques Working On Helpers ---------------------------------

function working_technique_results(): array {
    return [
        'in_progress' => ['label' => 'In Progress', 'badge' => 'active'],
        'fluent' => ['label' => 'Fluent', 'badge' => 'done'],
        'good' => ['label' => 'Good', 'badge' => 'done'],
        'needs more work' => ['label' => 'Needs More Work', 'badge' => 'warn'],
        'failed' => ['label' => 'Failed', 'badge' => 'err'],
        'cancelled' => ['label' => 'Cancelled', 'badge' => 'muted'],
    ];
}

function working_techniques_list(int $userId): array {
    $stmt = db()->prepare("SELECT * FROM working_techniques WHERE user_id = ? ORDER BY CASE WHEN result = 'in_progress' THEN 0 ELSE 1 END, start_date DESC, id DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function working_technique_add(int $userId, array $data, int $actorId): int {
    $now = now();
    $stmt = db()->prepare("INSERT INTO working_techniques (user_id, start_date, end_date, title, description, objective, result, created_by, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        trim((string)($data['start_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['end_date'] ?? '')) ?: null,
        trim((string)($data['title'] ?? 'Focus Technique')),
        trim((string)($data['description'] ?? '')) ?: null,
        trim((string)($data['objective'] ?? '')) ?: null,
        trim((string)($data['result'] ?? 'in_progress')) ?: 'in_progress',
        $actorId,
        $now,
        $now,
    ]);
    return (int)db()->lastInsertId();
}

function working_technique_update(int $id, int $userId, array $data): void {
    $stmt = db()->prepare("UPDATE working_techniques SET start_date = ?, end_date = ?, title = ?, description = ?, objective = ?, result = ?, updated_at = ?
        WHERE id = ? AND user_id = ?");
    $stmt->execute([
        trim((string)($data['start_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['end_date'] ?? '')) ?: null,
        trim((string)($data['title'] ?? 'Focus Technique')),
        trim((string)($data['description'] ?? '')) ?: null,
        trim((string)($data['objective'] ?? '')) ?: null,
        trim((string)($data['result'] ?? 'in_progress')) ?: 'in_progress',
        now(),
        $id,
        $userId,
    ]);
}

function working_technique_delete(int $id, int $userId): void {
    $stmt = db()->prepare("DELETE FROM working_techniques WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
}

// ---- Reflective Journal Helpers --------------------------------------------

function journal_entries_list(int $userId, bool $senseiView = false): array {
    $sql = "SELECT * FROM reflective_journals WHERE user_id = ?";
    if ($senseiView) {
        $sql .= " AND shared_with_sensei = 1";
    }
    $sql .= " ORDER BY entry_date DESC, id DESC";
    $stmt = db()->prepare($sql);
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function journal_entry_add(int $userId, array $data): int {
    $now = now();
    $stmt = db()->prepare("INSERT INTO reflective_journals (user_id, entry_date, title, mood, content, shared_with_sensei, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        trim((string)($data['entry_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['title'] ?? 'Training Reflection')),
        trim((string)($data['mood'] ?? '')) ?: null,
        trim((string)($data['content'] ?? '')),
        !empty($data['shared_with_sensei']) ? 1 : 0,
        $now,
        $now,
    ]);
    return (int)db()->lastInsertId();
}

function journal_entry_update(int $id, int $userId, array $data): void {
    $stmt = db()->prepare("UPDATE reflective_journals SET entry_date = ?, title = ?, mood = ?, content = ?, shared_with_sensei = ?, updated_at = ?
        WHERE id = ? AND user_id = ?");
    $stmt->execute([
        trim((string)($data['entry_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['title'] ?? 'Training Reflection')),
        trim((string)($data['mood'] ?? '')) ?: null,
        trim((string)($data['content'] ?? '')),
        !empty($data['shared_with_sensei']) ? 1 : 0,
        now(),
        $id,
        $userId,
    ]);
}

function journal_entry_delete(int $id, int $userId): void {
    $stmt = db()->prepare("DELETE FROM reflective_journals WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
}

// ---- Birthday Throws Tradition Helpers -------------------------------------

function user_birthday_status(array $user): array {
    $dob = trim((string)($user['dob'] ?? ''));
    if ($dob === '' || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dob)) {
        return ['has_dob' => false, 'is_birthday_window' => false, 'is_today' => false, 'age' => null, 'fulfilled' => false, 'year' => (int)date('Y')];
    }
    $year = (int)date('Y');
    $birthYear = (int)substr($dob, 0, 4);
    $turningAge = max(1, $year - $birthYear);
    $todayMd = date('m-d');
    $dobMd = substr($dob, 5, 5);
    $isToday = ($todayMd === $dobMd);

    $thisYearBday = strtotime("$year-$dobMd");
    $todayTs = strtotime(date('Y-m-d'));
    $diffDays = ($thisYearBday !== false && $todayTs !== false) ? (int)round(($todayTs - $thisYearBday) / 86400) : 999;
    $inWindow = ($diffDays >= -1 && $diffDays <= 6);

    $fields = user_fields((int)$user['id']);
    $fulfilled = !empty($fields['birthday_throws_' . $year]);

    return [
        'has_dob' => true,
        'is_birthday_window' => $inWindow,
        'is_today' => $isToday,
        'diff_days' => $diffDays,
        'age' => $turningAge,
        'fulfilled' => $fulfilled,
        'fulfilled_info' => $fields['birthday_throws_' . $year] ?? '',
        'year' => $year,
    ];
}

function user_birthday_mark_fulfilled(int $userId, int $year, int $throwsCount, int $actorId): void {
    user_field_set($userId, 'birthday_throws_' . $year, "Fulfilled ($throwsCount throws) on " . date('Y-m-d') . " (marked by #$actorId)");
    log_event('birthday_throws_fulfilled', $userId, "Birthday throws tradition fulfilled ($throwsCount throws for $year)", $actorId);
}

// ---- Injury & Interventions Helpers ----------------------------------------

function injuries_list(int $userId): array {
    $stmt = db()->prepare("SELECT * FROM injuries WHERE user_id = ? ORDER BY CASE WHEN status = 'Cleared' THEN 1 ELSE 0 END, injury_date DESC, id DESC");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function injury_add(int $userId, array $data, int $actorId): int {
    $now = now();
    $stmt = db()->prepare("INSERT INTO injuries (user_id, injury_date, body_area, injury_type, severity, mat_restrictions, interventions, cleared_date, status, recorded_by, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        trim((string)($data['injury_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['body_area'] ?? 'General')),
        trim((string)($data['injury_type'] ?? '')) ?: null,
        trim((string)($data['severity'] ?? 'Mild')) ?: 'Mild',
        trim((string)($data['mat_restrictions'] ?? '')) ?: null,
        trim((string)($data['interventions'] ?? '')) ?: null,
        trim((string)($data['cleared_date'] ?? '')) ?: null,
        trim((string)($data['status'] ?? 'Active')) ?: 'Active',
        $actorId,
        $now,
        $now,
    ]);
    return (int)db()->lastInsertId();
}

function injury_update(int $id, int $userId, array $data): void {
    $stmt = db()->prepare("UPDATE injuries SET injury_date = ?, body_area = ?, injury_type = ?, severity = ?, mat_restrictions = ?, interventions = ?, cleared_date = ?, status = ?, updated_at = ?
        WHERE id = ? AND user_id = ?");
    $stmt->execute([
        trim((string)($data['injury_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['body_area'] ?? 'General')),
        trim((string)($data['injury_type'] ?? '')) ?: null,
        trim((string)($data['severity'] ?? 'Mild')) ?: 'Mild',
        trim((string)($data['mat_restrictions'] ?? '')) ?: null,
        trim((string)($data['interventions'] ?? '')) ?: null,
        trim((string)($data['cleared_date'] ?? '')) ?: null,
        trim((string)($data['status'] ?? 'Active')) ?: 'Active',
        now(),
        $id,
        $userId,
    ]);
}

function injury_delete(int $id, int $userId): void {
    $stmt = db()->prepare("DELETE FROM injuries WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
}

// ---- Video / Photo Gallery & Commentary Helpers ----------------------------

function gallery_items_for_user(int $targetUserId, int $viewerId, bool $viewerIsSensei): array {
    if ($targetUserId === $viewerId) {
        $stmt = db()->prepare("SELECT g.*, u.name AS owner_name FROM gallery_items g JOIN users u ON g.user_id = u.id WHERE g.user_id = ? ORDER BY g.id DESC");
        $stmt->execute([$targetUserId]);
    } elseif ($viewerIsSensei) {
        $stmt = db()->prepare("SELECT g.*, u.name AS owner_name FROM gallery_items g JOIN users u ON g.user_id = u.id WHERE g.user_id = ? AND g.visibility IN ('sensei', 'club') ORDER BY g.id DESC");
        $stmt->execute([$targetUserId]);
    } else {
        $stmt = db()->prepare("SELECT g.*, u.name AS owner_name FROM gallery_items g JOIN users u ON g.user_id = u.id WHERE g.user_id = ? AND g.visibility = 'club' ORDER BY g.id DESC");
        $stmt->execute([$targetUserId]);
    }
    return $stmt->fetchAll();
}

function gallery_club_shared_items(int $limit = 30): array {
    $stmt = db()->prepare("SELECT g.*, u.name AS owner_name FROM gallery_items g JOIN users u ON g.user_id = u.id WHERE g.visibility = 'club' ORDER BY g.id DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function gallery_item_add(int $userId, array $data): int {
    $stmt = db()->prepare("INSERT INTO gallery_items (user_id, title, media_type, file_path, youtube_url, caption, visibility, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $userId,
        trim((string)($data['title'] ?? 'Training Clip / Photo')),
        trim((string)($data['media_type'] ?? 'photo')),
        $data['file_path'] ?? null,
        trim((string)($data['youtube_url'] ?? '')) ?: null,
        trim((string)($data['caption'] ?? '')) ?: null,
        trim((string)($data['visibility'] ?? 'sensei')),
        now(),
    ]);
    return (int)db()->lastInsertId();
}

function gallery_item_delete(int $id, int $userId): void {
    $stmt = db()->prepare("DELETE FROM gallery_items WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
}

function gallery_comments_list(int $itemId): array {
    $stmt = db()->prepare("SELECT c.*, u.name AS author_name, u.role, u.is_sensei
        FROM gallery_comments c
        JOIN users u ON c.author_id = u.id
        WHERE c.gallery_item_id = ?
        ORDER BY c.id ASC");
    $stmt->execute([$itemId]);
    return $stmt->fetchAll();
}

function gallery_comment_add(int $itemId, int $authorId, string $comment, ?string $tsLabel = null): int {
    $stmt = db()->prepare("INSERT INTO gallery_comments (gallery_item_id, author_id, timestamp_label, comment, created_at) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$itemId, $authorId, trim((string)$tsLabel) ?: null, trim($comment), now()]);
    return (int)db()->lastInsertId();
}

// ---- Session Plans & Templates Helpers -------------------------------------

function session_plan_templates_list(): array {
    return db()->query("SELECT * FROM session_plan_templates ORDER BY id ASC")->fetchAll();
}

function session_plans_list(?int $userId = null, bool $isSensei = false): array {
    if ($isSensei && $userId === null) {
        return db()->query("SELECT sp.*, u.name AS member_name, t.name AS template_name
            FROM session_plans sp
            LEFT JOIN users u ON sp.user_id = u.id
            LEFT JOIN session_plan_templates t ON sp.template_id = t.id
            ORDER BY sp.plan_date DESC, sp.id DESC LIMIT 100")->fetchAll();
    }
    $stmt = db()->prepare("SELECT sp.*, u.name AS member_name, t.name AS template_name
        FROM session_plans sp
        LEFT JOIN users u ON sp.user_id = u.id
        LEFT JOIN session_plan_templates t ON sp.template_id = t.id
        WHERE sp.user_id = ? OR sp.scope = 'group'
        ORDER BY sp.plan_date DESC, sp.id DESC LIMIT 100");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function session_plan_add(array $data, int $actorId): int {
    $now = now();
    $scope = ($data['scope'] ?? 'group') === 'individual' ? 'individual' : 'group';
    $stmt = db()->prepare("INSERT INTO session_plans (scope, target_group, user_id, template_id, plan_date, title, planned_drills, actual_drills, outcome_notes, status, created_by, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $scope,
        $scope === 'group' ? (trim((string)($data['target_group'] ?? 'All')) ?: 'All') : null,
        $scope === 'individual' && !empty($data['user_id']) ? (int)$data['user_id'] : null,
        !empty($data['template_id']) ? (int)$data['template_id'] : null,
        trim((string)($data['plan_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['title'] ?? 'Training Session Plan')),
        trim((string)($data['planned_drills'] ?? '')),
        trim((string)($data['actual_drills'] ?? '')) ?: null,
        trim((string)($data['outcome_notes'] ?? '')) ?: null,
        trim((string)($data['status'] ?? 'Planned')) ?: 'Planned',
        $actorId,
        $now,
        $now,
    ]);
    return (int)db()->lastInsertId();
}

function session_plan_update_actual(int $id, array $data): void {
    $stmt = db()->prepare("UPDATE session_plans SET actual_drills = ?, outcome_notes = ?, status = ?, updated_at = ? WHERE id = ?");
    $stmt->execute([
        trim((string)($data['actual_drills'] ?? '')) ?: null,
        trim((string)($data['outcome_notes'] ?? '')) ?: null,
        trim((string)($data['status'] ?? 'Completed')) ?: 'Completed',
        now(),
        $id,
    ]);
}

function session_plan_delete(int $id): void {
    db()->prepare("DELETE FROM session_plans WHERE id = ?")->execute([$id]);
}

// ---- Periodic Reviews Helpers ----------------------------------------------

function periodic_reviews_list(?int $userId = null, bool $isSensei = false): array {
    if ($isSensei && $userId === null) {
        return db()->query("SELECT r.*, u.name AS member_name
            FROM periodic_reviews r
            LEFT JOIN users u ON r.user_id = u.id
            ORDER BY r.review_date DESC, r.id DESC LIMIT 100")->fetchAll();
    }
    $stmt = db()->prepare("SELECT r.*, u.name AS member_name
        FROM periodic_reviews r
        LEFT JOIN users u ON r.user_id = u.id
        WHERE r.user_id = ? OR r.scope = 'group'
        ORDER BY r.review_date DESC, r.id DESC LIMIT 100");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function periodic_review_add(array $data, int $actorId): int {
    $now = now();
    $scope = ($data['scope'] ?? 'individual') === 'group' ? 'group' : 'individual';
    $stmt = db()->prepare("INSERT INTO periodic_reviews (scope, target_group, user_id, review_date, goals, current_level, steps_to_achieve, what_needs_work, created_by, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $scope,
        $scope === 'group' ? (trim((string)($data['target_group'] ?? 'All')) ?: 'All') : null,
        $scope === 'individual' && !empty($data['user_id']) ? (int)$data['user_id'] : null,
        trim((string)($data['review_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['goals'] ?? '')),
        trim((string)($data['current_level'] ?? '')) ?: null,
        trim((string)($data['steps_to_achieve'] ?? '')) ?: null,
        trim((string)($data['what_needs_work'] ?? '')) ?: null,
        $actorId,
        $now,
        $now,
    ]);
    return (int)db()->lastInsertId();
}

function periodic_review_delete(int $id): void {
    db()->prepare("DELETE FROM periodic_reviews WHERE id = ?")->execute([$id]);
}

// ---- Admin Utility: Copy All Non-Profile Records Between Accounts ----------

function admin_copy_user_records(int $sourceUserId, int $targetUserId): array {
    if ($sourceUserId <= 0 || $targetUserId <= 0 || $sourceUserId === $targetUserId) {
        return ['error' => 'Source and target accounts must be different.'];
    }
    $db = db();
    $counts = [];

    // 1. Progress
    $rows = $db->prepare("SELECT item_key, completed_at, source, status, sensei_id, notes FROM progress WHERE user_id = ?");
    $rows->execute([$sourceUserId]);
    $insP = $db->prepare("INSERT OR IGNORE INTO progress (user_id, item_key, completed_at, source, status, sensei_id, notes) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $c = 0;
    foreach ($rows->fetchAll() as $r) {
        $insP->execute([$targetUserId, $r['item_key'], $r['completed_at'], $r['source'], $r['status'], $r['sensei_id'], $r['notes']]);
        $c += $insP->rowCount();
    }
    $counts['progress'] = $c;

    // 2. Training Logs
    $rows = $db->prepare("SELECT discipline, log_date, activity_type, title, location, duration_mins, intensity, user_weight_kg, load_kg, sets, reps, volume_load_kg, rpe, exercises_json, notes, verified_by, created_at FROM training_logs WHERE user_id = ?");
    $rows->execute([$sourceUserId]);
    $insT = $db->prepare("INSERT INTO training_logs (user_id, discipline, log_date, activity_type, title, location, duration_mins, intensity, user_weight_kg, load_kg, sets, reps, volume_load_kg, rpe, exercises_json, notes, verified_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $c = 0;
    foreach ($rows->fetchAll() as $r) {
        $insT->execute([$targetUserId, $r['discipline'], $r['log_date'], $r['activity_type'], $r['title'], $r['location'], $r['duration_mins'], $r['intensity'], $r['user_weight_kg'], $r['load_kg'], $r['sets'], $r['reps'], $r['volume_load_kg'], $r['rpe'], $r['exercises_json'], $r['notes'], $r['verified_by'], $r['created_at']]);
        $c++;
    }
    $counts['training_logs'] = $c;

    // 3. Fight Records
    $rows = $db->prepare("SELECT discipline, ruleset, ruleset_version, event_level, division, weight_kg, opponent_weight_kg, bout_date, competition, user_rank, opponent, opponent_rank, opponent_club, outcome, result_method, winning_technique, match_time, bout_points, modified_points, participation_points, repeat_opponent_zeroed, notes, recorded_by, created_at FROM fight_records WHERE user_id = ?");
    $rows->execute([$sourceUserId]);
    $insF = $db->prepare("INSERT INTO fight_records (user_id, discipline, ruleset, ruleset_version, event_level, division, weight_kg, opponent_weight_kg, bout_date, competition, user_rank, opponent, opponent_rank, opponent_club, outcome, result_method, winning_technique, match_time, bout_points, modified_points, participation_points, repeat_opponent_zeroed, notes, recorded_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $c = 0;
    foreach ($rows->fetchAll() as $r) {
        $insF->execute([$targetUserId, $r['discipline'], $r['ruleset'], $r['ruleset_version'], $r['event_level'], $r['division'], $r['weight_kg'], $r['opponent_weight_kg'], $r['bout_date'], $r['competition'], $r['user_rank'], $r['opponent'], $r['opponent_rank'], $r['opponent_club'], $r['outcome'], $r['result_method'], $r['winning_technique'], $r['match_time'], $r['bout_points'], $r['modified_points'], $r['participation_points'], $r['repeat_opponent_zeroed'], $r['notes'], $r['recorded_by'], $r['created_at']]);
        $c++;
    }
    $counts['fight_records'] = $c;

    // 4. Performance Metrics
    $rows = $db->prepare("SELECT recorded_date, category, metric_name, value, unit, user_weight_kg, relative_to_bw, includes_bw, notes, recorded_by, created_at FROM performance_metrics WHERE user_id = ?");
    $rows->execute([$sourceUserId]);
    $insM = $db->prepare("INSERT INTO performance_metrics (user_id, recorded_date, category, metric_name, value, unit, user_weight_kg, relative_to_bw, includes_bw, notes, recorded_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $c = 0;
    foreach ($rows->fetchAll() as $r) {
        $insM->execute([$targetUserId, $r['recorded_date'], $r['category'], $r['metric_name'], $r['value'], $r['unit'], $r['user_weight_kg'], $r['relative_to_bw'], $r['includes_bw'], $r['notes'], $r['recorded_by'], $r['created_at']]);
        $c++;
    }
    $counts['performance_metrics'] = $c;

    // 5. Working Techniques, Reflective Journals, Injuries
    $db->prepare("INSERT INTO working_techniques (user_id, start_date, end_date, title, description, objective, result, created_by, created_at, updated_at) SELECT ?, start_date, end_date, title, description, objective, result, created_by, created_at, updated_at FROM working_techniques WHERE user_id = ?")->execute([$targetUserId, $sourceUserId]);
    $db->prepare("INSERT INTO reflective_journals (user_id, entry_date, title, mood, content, shared_with_sensei, created_at, updated_at) SELECT ?, entry_date, title, mood, content, shared_with_sensei, created_at, updated_at FROM reflective_journals WHERE user_id = ?")->execute([$targetUserId, $sourceUserId]);
    $db->prepare("INSERT INTO injuries (user_id, injury_date, body_area, injury_type, severity, mat_restrictions, interventions, cleared_date, status, recorded_by, created_at, updated_at) SELECT ?, injury_date, body_area, injury_type, severity, mat_restrictions, interventions, cleared_date, status, recorded_by, created_at, updated_at FROM injuries WHERE user_id = ?")->execute([$targetUserId, $sourceUserId]);

    return $counts;
}

// ---- Events Manager & Calendar Helpers -------------------------------------

function dojo_events_list(): array {
    return db()->query("SELECT e.*, (SELECT COUNT(*) FROM event_registrations r WHERE r.event_id = e.id AND r.status != 'Cancelled') AS reg_count FROM dojo_events e ORDER BY e.event_date ASC, e.id DESC")->fetchAll();
}

function dojo_event_add(array $data, int $actorId): int {
    $stmt = db()->prepare("INSERT INTO dojo_events (title, event_type, event_date, end_date, start_time, end_time, location, description, max_participants, registration_open, created_by, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        trim((string)($data['title'] ?? 'Dojo Event')),
        trim((string)($data['event_type'] ?? 'Club Event')),
        trim((string)($data['event_date'] ?? '')) ?: date('Y-m-d'),
        trim((string)($data['end_date'] ?? '')) ?: null,
        trim((string)($data['start_time'] ?? '')) ?: null,
        trim((string)($data['end_time'] ?? '')) ?: null,
        trim((string)($data['location'] ?? '')) ?: null,
        trim((string)($data['description'] ?? '')) ?: null,
        !empty($data['max_participants']) ? (int)$data['max_participants'] : null,
        !empty($data['registration_open']) ? 1 : 0,
        $actorId,
        now(),
    ]);
    return (int)db()->lastInsertId();
}

function dojo_event_delete(int $id): void {
    db()->prepare("DELETE FROM dojo_events WHERE id = ?")->execute([$id]);
}

function event_register_user(int $eventId, int $userId, ?string $notes = null): void {
    $stmt = db()->prepare("INSERT INTO event_registrations (event_id, user_id, status, division_notes, registered_at)
        VALUES (?, ?, 'Registered', ?, ?)
        ON CONFLICT(event_id, user_id) DO UPDATE SET status = 'Registered', division_notes = ?, registered_at = ?");
    $now = now();
    $n = trim((string)$notes) ?: null;
    $stmt->execute([$eventId, $userId, $n, $now, $n, $now]);
}

function user_event_registrations_map(int $userId): array {
    $stmt = db()->prepare("SELECT event_id, status FROM event_registrations WHERE user_id = ?");
    $stmt->execute([$userId]);
    $out = [];
    foreach ($stmt->fetchAll() as $r) {
        $out[(int)$r['event_id']] = $r['status'];
    }
    return $out;
}

function recurring_classes_list(): array {
    return db()->query("SELECT * FROM recurring_classes WHERE active = 1 ORDER BY day_of_week ASC, start_time ASC")->fetchAll();
}

function recurring_class_add(array $data): int {
    $stmt = db()->prepare("INSERT INTO recurring_classes (title, day_of_week, start_time, end_time, location, cohort, instructor, active) VALUES (?, ?, ?, ?, ?, ?, ?, 1)");
    $stmt->execute([
        trim((string)($data['title'] ?? 'Judo Class')),
        max(1, min(7, (int)($data['day_of_week'] ?? 1))),
        trim((string)($data['start_time'] ?? '18:00')),
        trim((string)($data['end_time'] ?? '19:30')),
        trim((string)($data['location'] ?? '')) ?: null,
        trim((string)($data['cohort'] ?? 'All')) ?: 'All',
        trim((string)($data['instructor'] ?? '')) ?: null,
    ]);
    return (int)db()->lastInsertId();
}

function recurring_class_delete(int $id): void {
    db()->prepare("DELETE FROM recurring_classes WHERE id = ?")->execute([$id]);
}

// ---- Store Products & Orders Helpers ---------------------------------------

function store_products_list(bool $onlyActive = true): array {
    $sql = "SELECT * FROM store_products" . ($onlyActive ? " WHERE active = 1" : "") . " ORDER BY CASE WHEN billing_type = 'recurring' THEN 0 ELSE 1 END, category ASC, name ASC";
    return db()->query($sql)->fetchAll();
}

function store_product_find(int $id): ?array {
    $stmt = db()->prepare("SELECT * FROM store_products WHERE id = ? LIMIT 1");
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

function store_product_add(array $data): int {
    $now = now();
    $billType = ($data['billing_type'] ?? 'one_off') === 'recurring' ? 'recurring' : 'one_off';
    $stmt = db()->prepare("INSERT INTO store_products (name, category, billing_type, billing_interval, price_aud, dolibarr_product_id, description, active, created_at, updated_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)");
    $stmt->execute([
        trim((string)($data['name'] ?? 'Product')),
        trim((string)($data['category'] ?? 'Merch')),
        $billType,
        $billType === 'recurring' ? (trim((string)($data['billing_interval'] ?? 'monthly')) ?: 'monthly') : null,
        max(0, (float)($data['price_aud'] ?? 0)),
        !empty($data['dolibarr_product_id']) ? (int)$data['dolibarr_product_id'] : null,
        trim((string)($data['description'] ?? '')) ?: null,
        $now,
        $now,
    ]);
    return (int)db()->lastInsertId();
}

function store_product_delete(int $id): void {
    $p = store_product_find($id);
    if ($p) {
        dolibarr_disable_product($p);
    }
    db()->prepare("DELETE FROM store_products WHERE id = ?")->execute([$id]);
}

function store_orders_for_user(int $userId): array {
    $stmt = db()->prepare("SELECT * FROM store_orders WHERE user_id = ? ORDER BY id DESC LIMIT 50");
    $stmt->execute([$userId]);
    return $stmt->fetchAll();
}

function store_orders_all(int $limit = 50): array {
    $stmt = db()->prepare("SELECT o.*, u.name AS customer_name, u.email AS customer_email FROM store_orders o JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT ?");
    $stmt->execute([$limit]);
    return $stmt->fetchAll();
}

function store_order_update_status(int $orderId, string $status): bool {
    $allowed = ['Pending Payment', 'Paid', 'Fulfilled', 'Cancelled'];
    if ($orderId <= 0 || !in_array($status, $allowed, true)) return false;
    if (in_array($status, ['Paid', 'Fulfilled'], true)) {
        $stmt = db()->prepare("UPDATE store_orders SET status = ?, paid_at = COALESCE(paid_at, ?) WHERE id = ?");
        return $stmt->execute([$status, now(), $orderId]);
    }
    $stmt = db()->prepare("UPDATE store_orders SET status = ? WHERE id = ?");
    return $stmt->execute([$status, $orderId]);
}

function store_order_items_summary(?string $itemsJson): string {
    if (!$itemsJson) return '';
    $decoded = json_decode($itemsJson, true);
    if (!is_array($decoded)) return '';
    $parts = [];
    foreach ($decoded as $it) {
        if (!is_array($it)) continue;
        $qty = (int)($it['qty'] ?? 1);
        $name = trim((string)($it['name'] ?? 'Item'));
        if ($name !== '') $parts[] = $qty . 'x ' . $name;
    }
    return implode(', ', $parts);
}

function store_order_create(int $userId, array $items, float $totalAud, string $billingType, ?array $doliRes = null): int {
    $ref = club_cert_prefix() . '-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
    $stmt = db()->prepare("INSERT INTO store_orders (order_ref, user_id, items_json, total_aud, billing_type, status, dolibarr_socid, dolibarr_invoice_id, dolibarr_invoice_ref, dolibarr_payment_url, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $ref,
        $userId,
        json_encode($items, JSON_UNESCAPED_UNICODE),
        round($totalAud, 2),
        $billingType,
        (!empty($doliRes['ok']) ? 'Invoiced (Dolibarr)' : 'Pending Payment'),
        $doliRes['socid'] ?? null,
        $doliRes['invoice_id'] ?? null,
        $doliRes['invoice_ref'] ?? null,
        $doliRes['payment_url'] ?? null,
        now(),
    ]);
    return (int)db()->lastInsertId();
}
