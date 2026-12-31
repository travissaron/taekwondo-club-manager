<?php
/**
 * Judo Tora Ryu Grading & Training Portal — Routes & Controllers
 */
declare(strict_types=1);

$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';
$path = '/' . trim(substr($uri, strlen(BASE_PATH)), '/');
if (str_starts_with($path, '/index.php')) {
    $path = '/' . trim(substr($path, strlen('/index.php')), '/');
}
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$post = ($method === 'POST');

// First-run setup: if no users exist, redirect to /setup
if (users_count() === 0) {
    if ($adminEmail = env('JUDO_ADMIN_EMAIL')) {
        $name = env('JUDO_ADMIN_NAME', 'Head Sensei');
        $admin = user_create($name, $adminEmail, 'admin', '1st-dan', 1);
        user_update_profile((int)$admin['id'], [
            'sensei_type' => 'coach',
            'teaching_groups' => 'All',
            'rank_credentials' => '1st Dan (Shodan) · Head Sensei',
            'credentials_json' => json_encode([[
                'description' => '1st Dan (Shodan) · Head Sensei',
                'awarded_date' => '',
                'refresh_date' => '',
                'ja_ijf_required' => false,
                'file_path' => '',
            ]], JSON_UNESCAPED_UNICODE),
        ]);
        if ($adminPass = env('JUDO_ADMIN_PASSWORD')) {
            user_set_password((int)$admin['id'], $adminPass);
            log_event('admin_bootstrap_env', (int)$admin['id']);
        }
    }
    if (users_count() === 0) {
        if ($path !== '/setup') redirect('/setup');
    }
}

// ---- Public Routes (No Login Required) -------------------------------------

// Setup page
if ($path === '/setup') {
    if (users_count() > 0) redirect('/');
    $error = null;
    if ($post) {
        csrf_check();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass1 = $_POST['password'] ?? '';
        $pass2 = $_POST['password2'] ?? '';
        $kioskPin = trim($_POST['kiosk_global_pin'] ?? '');

        $error = password_problem($pass1, $pass2);
        if (!$error && strlen($kioskPin) < 4) $error = 'Please set a Global Dojo Kiosk PIN (at least 4 characters).';
        if (!$error && !filter_var($email, FILTER_VALIDATE_EMAIL)) $error = 'Please enter a valid email address.';
        if (!$error && $name === '') $error = 'Please enter your full name.';

        if (!$error) {
            portal_setting_set('kiosk_global_pin', $kioskPin);
            $user = user_create($name, $email, 'admin', '1st-dan', 1);
            user_update_profile((int)$user['id'], [
                'sensei_type' => 'coach',
                'teaching_groups' => 'All',
                'rank_credentials' => '1st Dan (Shodan) · Head Sensei',
                'credentials_json' => json_encode([[
                    'description' => '1st Dan (Shodan) · Head Sensei',
                    'awarded_date' => '',
                    'refresh_date' => '',
                    'ja_ijf_required' => false,
                    'file_path' => '',
                ]], JSON_UNESCAPED_UNICODE),
            ]);
            user_set_password((int)$user['id'], $pass1);
            $_SESSION['user_id'] = (int)$user['id'];
            flash('ok', 'Admin & Sensei account created! Welcome to ' . club_setting('club_name') . '.');
            redirect('/');
        }
    }
    render('setup', ['title' => 'Initial Dojo Setup', 'error' => $error]);
    exit;
}

// Public Certificate & QR Verification (/verify or /verify/{code})
if ($path === '/verify' || preg_match('#^/verify/([A-Za-z0-9\-]+)$#', $path, $m)) {
    $code = isset($m[1]) ? trim($m[1]) : trim($_GET['code'] ?? '');
    $record = ($code !== '') ? certification_find_by_code($code) : null;
    render('verify', [
        'title' => 'Verify Official Certificate & Rank',
        'code' => $code,
        'record' => $record,
    ]);
    exit;
}

// Enforce true Kiosk navigation lock: while kiosk mode is active on this device, all non-kiosk routes redirect back to /kiosk
if (!empty($_SESSION['kiosk_unlocked']) && $path !== '/kiosk') {
    redirect('/kiosk');
}

// Dojo Entrance Self Sign-In Tablet Kiosk (/kiosk)
if ($path === '/kiosk') {
    $curr = current_user();
    $kioskPasscode = global_kiosk_pin();
    $kioskUnlocked = !empty($_SESSION['kiosk_unlocked']);

    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? '';

        if ($act === 'unlock_kiosk') {
            if (rate_limit_blocked('kiosk_pin', 'unlock', 10, 900)) {
                flash('error', 'Too many Kiosk PIN attempts. Please wait 15 minutes.');
                redirect('/kiosk');
            }
            $entered = trim($_POST['kiosk_passcode'] ?? '');
            if (hash_equals($kioskPasscode, $entered) || ($curr && user_is_sensei($curr) && $entered === '')) {
                rate_limit_clear('kiosk_pin', 'unlock');
                $_SESSION['kiosk_unlocked'] = true;
                flash('ok', 'Dojo Kiosk Mode activated & locked on this device.');
            } else {
                rate_limit_record('kiosk_pin', 'unlock');
                flash('error', 'Incorrect Dojo Kiosk Passcode.');
            }
            redirect('/kiosk');
        }

        if ($act === 'activate_kiosk_sensei' && $curr && user_is_sensei($curr)) {
            $_SESSION['kiosk_unlocked'] = true;
            flash('ok', 'Dojo Kiosk Mode activated & locked on this device.');
            redirect('/kiosk');
        }

        if ($act === 'confirm_sensei_exit') {
            if (rate_limit_blocked('kiosk_pin', 'sensei_pw', 10, 900)) {
                flash('error', 'Too many failed password attempts. Please wait 15 minutes.');
                redirect('/kiosk');
            }
            $pendingUid = (int)($_SESSION['kiosk_pending_sensei'] ?? 0);
            $pw = $_POST['sensei_password'] ?? '';
            $senseiUser = $pendingUid > 0 ? user_find_by_id($pendingUid) : null;
            if ($senseiUser && !empty($senseiUser['password_hash']) && password_verify($pw, $senseiUser['password_hash'])) {
                rate_limit_clear('kiosk_pin', 'sensei_pw');
                unset($_SESSION['kiosk_unlocked'], $_SESSION['kiosk_pending_feedback'], $_SESSION['kiosk_pending_sensei']);
                auth_login_user($senseiUser);
                log_event('kiosk_sensei_unlock', (int)$senseiUser['id'], 'Unlocked kiosk via personal Sensei PIN + password');
                flash('ok', 'Kiosk unlocked — signed in as ' . $senseiUser['name'] . '.');
                redirect('/admin');
            }
            rate_limit_record('kiosk_pin', 'sensei_pw');
            flash('error', 'Incorrect password for Sensei/Admin unlock.');
            redirect('/kiosk');
        }

        if ($act === 'cancel_sensei_exit') {
            unset($_SESSION['kiosk_pending_sensei']);
            redirect('/kiosk');
        }

        if ($act === 'exit_kiosk' || $act === 'lock_kiosk') {
            if (rate_limit_blocked('kiosk_pin', 'exit', 10, 900)) {
                flash('error', 'Too many Kiosk PIN attempts. Please wait 15 minutes.');
                redirect('/kiosk');
            }
            $entered = trim($_POST['exit_pin'] ?? '');
            if ($entered !== '' && hash_equals($kioskPasscode, $entered)) {
                rate_limit_clear('kiosk_pin', 'exit');
                unset($_SESSION['kiosk_unlocked'], $_SESSION['kiosk_pending_feedback'], $_SESSION['kiosk_pending_sensei']);
                auth_logout();
                flash('info', 'Kiosk exited via Global PIN and signed out.');
                redirect('/login');
            }
            $senseiUser = ($entered !== '') ? kiosk_find_sensei_by_pin($entered) : null;
            if ($senseiUser) {
                rate_limit_clear('kiosk_pin', 'exit');
                $_SESSION['kiosk_pending_sensei'] = (int)$senseiUser['id'];
                flash('info', 'PIN recognised for ' . $senseiUser['name'] . '. Please confirm your account password to sign in.');
                redirect('/kiosk');
            }
            rate_limit_record('kiosk_pin', 'exit');
            flash('error', 'Invalid Global Kiosk PIN or Sensei/Admin PIN.');
            redirect('/kiosk');
        }

        if ($act === 'session_feedback' && $kioskUnlocked) {
            $pending = $_SESSION['kiosk_pending_feedback'] ?? null;
            $fbUid = (int)($_POST['user_id'] ?? ($pending['user_id'] ?? 0));
            $rating = trim($_POST['rating'] ?? 'Good');
            $comment = trim($_POST['comment'] ?? '');
            $wantContact = !empty($_POST['want_contact']);
            $logId = isset($pending['log_id']) ? (int)$pending['log_id'] : null;
            if ($fbUid > 0) {
                kiosk_feedback_add($fbUid, $rating, $comment, $wantContact, $logId);
                log_event('kiosk_feedback', $fbUid, "Session feedback: $rating" . ($wantContact ? ' (requested contact)' : ''));
            }
            unset($_SESSION['kiosk_pending_feedback']);
            flash('ok', 'Thank you for your feedback! Have a great session.');
            redirect('/kiosk');
        }

        if ($act === 'skip_feedback' && $kioskUnlocked) {
            unset($_SESSION['kiosk_pending_feedback']);
            redirect('/kiosk');
        }

        if ($act === 'checkin' && $kioskUnlocked) {
            $uid = (int)($_POST['user_id'] ?? 0);
            $member = user_find_by_id($uid);
            if ($member) {
                $reqPin = trim((string)($member['kiosk_pin'] ?? ''));
                $enteredPin = trim((string)($_POST['member_pin'] ?? ''));
                if ($reqPin !== '') {
                    if (rate_limit_blocked('kiosk_pin', 'member_' . $uid, 10, 900)) {
                        flash('error', 'Too many PIN attempts for ' . $member['name'] . '. Please wait 15 minutes.');
                        redirect('/kiosk');
                    }
                    if (!kiosk_pin_verify($enteredPin, $reqPin)) {
                        rate_limit_record('kiosk_pin', 'member_' . $uid);
                        flash('error', 'Incorrect personal PIN for ' . $member['name'] . '.');
                        redirect('/kiosk');
                    }
                    rate_limit_clear('kiosk_pin', 'member_' . $uid);
                }
                $spec = $_POST['session_spec'] ?? 'Dojang Mat Session|Kibon, Poomsae & Kyorugi|90';
                $parts = explode('|', $spec);
                $actType = $parts[0] ?? 'Dojo Mat Session';
                $title = $parts[1] ?? 'Dojo Mat Session';
                $dur = (int)($parts[2] ?? 90);
                $fullTitle = $title . ' (Kiosk Self Sign-In)';

                // 2-minute accidental double-tap guard for the exact same session
                if (kiosk_recent_duplicate($uid, $fullTitle, 120)) {
                    flash('info', $member['name'] . ' was already signed in to "' . $title . '" moments ago (double-tap prevented). Select a different class or wait 2 minutes for another session.');
                    redirect('/kiosk');
                }

                $logId = training_log_add($uid, [
                    'discipline' => $member['discipline'] ?? 'taekwondo',
                    'log_date' => date('Y-m-d'),
                    'activity_type' => $actType,
                    'title' => $fullTitle,
                    'location' => club_setting('club_location', club_setting('club_name')),
                    'duration_mins' => $dur,
                    'intensity' => 'Moderate',
                    'notes' => 'Signed in at dojo entrance kiosk at ' . date('g:i a'),
                ]);
                log_event('kiosk_checkin', $uid, "Kiosk sign-in: $title");
                $_SESSION['kiosk_pending_feedback'] = [
                    'user_id' => $uid,
                    'name' => $member['name'],
                    'log_id' => $logId,
                ];
                flash('ok', 'Osu! ' . $member['name'] . ' signed in to ' . $title . ' (' . $dur . ' mins logged).');
            }
            redirect('/kiosk');
        }
    }

    $roster = users_list();
    $todayCheckins = today_mat_checkins(date('Y-m-d'));
    $pendingSensei = !empty($_SESSION['kiosk_pending_sensei']) ? user_find_by_id((int)$_SESSION['kiosk_pending_sensei']) : null;
    render('kiosk', [
        'title' => 'Dojo Entrance Self Sign-In Kiosk',
        'user' => $curr,
        'roster' => $roster,
        'todayCheckins' => $todayCheckins,
        'kioskUnlocked' => $kioskUnlocked,
        'pendingFeedback' => $_SESSION['kiosk_pending_feedback'] ?? null,
        'pendingSensei' => $pendingSensei,
        'todayDate' => date('Y-m-d'),
    ]);
    exit;
}

// Public Event Registration Profile Signup
if ($path === '/register-event') {
    if (is_logged_in()) redirect('/events');
    $error = null;
    if ($post) {
        csrf_check();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            $error = 'Please enter a valid name, email, and password (at least 8 characters).';
        } elseif (user_find_by_email($email)) {
            $error = 'An account with that email already exists. Please sign in.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $extId = 'EVT-' . strtoupper(bin2hex(random_bytes(4)));
            $stmt = db()->prepare("INSERT INTO users (name, email, role, is_sensei, belt_rank, emergency_contact_phone, external_id, password_hash, status, created_at) VALUES (?, LOWER(?), 'event_guest', 0, ?, ?, ?, ?, 'active', ?)");
            $stmt->execute([$name, $email, trim($_POST['belt_rank'] ?? 'white') ?: 'white', trim($_POST['emergency_contact_phone'] ?? '') ?: null, $extId, $hash, now()]);
            $newId = (int)db()->lastInsertId();
            if (!empty($_POST['club'])) user_field_set($newId, 'dojo', trim($_POST['club']));
            $newUser = user_find_by_id($newId);
            auth_login_user($newUser);
            flash('ok', 'Event Registration account created! You can now register for events.');
            redirect('/events');
        }
    }
    render('register_event', ['title' => 'Event Registration Account', 'error' => $error]);
    exit;
}

// Login
if ($path === '/login') {
    if (is_logged_in()) redirect('/');
    $error = null;
    if ($post) {
        csrf_check();
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        $error = auth_login($email, $password);
        if (!$error) {
            $dest = $_SESSION['after_login'] ?? '/';
            unset($_SESSION['after_login']);
            if (BASE_PATH !== '' && str_starts_with($dest, BASE_PATH)) {
                $dest = substr($dest, strlen(BASE_PATH)) ?: '/';
            }
            if (!str_starts_with($dest, '/') || str_starts_with($dest, '//') || str_starts_with($dest, '/login') || str_starts_with($dest, '/logout')) {
                $dest = '/';
            }
            $loggedUser = current_user();
            if (str_starts_with($dest, '/admin') && (!$loggedUser || !user_is_sensei($loggedUser))) {
                $dest = '/';
            }
            flash('ok', 'Welcome back to the ' . term('floor') . '!');
            redirect($dest);
        }
    }
    render('login', ['title' => 'Sign In', 'error' => $error]);
    exit;
}


// Forgot Password
if ($path === '/forgot-password') {
    if (is_logged_in()) redirect('/');
    $sent = false;
    $error = null;
    if ($post) {
        csrf_check();
        $email = trim(strtolower($_POST['email'] ?? ''));
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } elseif (rate_limit_blocked('forgot', $email, 5, 900) || rate_limit_blocked('forgot_ip', '', 15, 900)) {
            $error = 'Too many reset requests. Please wait 15 minutes before trying again.';
        } else {
            rate_limit_record('forgot', $email);
            rate_limit_record('forgot_ip', '');
            $u = user_find_by_email($email);
            if ($u && $u['status'] !== 'disabled') {
                $token = password_reset_create((int)$u['id']);
                $scheme = is_https() ? 'https' : 'http';
                $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
                $resetUrl = $scheme . '://' . $host . url('/reset-password?token=' . $token);
                $clubName = club_setting('club_name', 'DoGymPortal');
                $fromEmail = club_setting('club_email', 'noreply@' . preg_replace('/:\d+$/', '', $host));
                $subject = "[$clubName] Password Reset Request";
                $body = "Hello " . ($u['name'] ?: 'Member') . ",\n\n"
                    . "A password reset was requested for your $clubName account.\n"
                    . "Reset your password using the link below (valid for 1 hour):\n\n"
                    . $resetUrl . "\n\n"
                    . "If you did not request this, you can safely ignore this email.\n";
                $headers = "From: $clubName <$fromEmail>\r\nContent-Type: text/plain; charset=UTF-8\r\n";
                @mail($u['email'], $subject, $body, $headers);
                log_event('password_reset_requested', (int)$u['id'], "Password reset requested");
            }
            $sent = true;
        }
    }
    render('forgot_password', ['title' => 'Forgot Password', 'sent' => $sent, 'error' => $error]);
    exit;
}

// Reset Password
if ($path === '/reset-password') {
    if (is_logged_in()) redirect('/');
    $token = trim((string)($_POST['token'] ?? $_GET['token'] ?? ''));
    $resetRow = password_reset_find($token);
    $error = null;
    if ($post && $resetRow) {
        csrf_check();
        $pw1 = (string)($_POST['new_password'] ?? '');
        $pw2 = (string)($_POST['new_password2'] ?? '');
        if (strlen($pw1) < 8) {
            $error = 'Password must be at least 8 characters.';
        } elseif ($pw1 !== $pw2) {
            $error = 'Passwords do not match.';
        } else {
            password_reset_consume((int)$resetRow['id'], (int)$resetRow['user_id'], (string)$resetRow['email'], $pw1);
            flash('ok', 'Your password has been reset. Please sign in.');
            redirect('/login');
        }
    }
    render('reset_password', ['title' => 'Reset Password', 'token' => $token, 'valid' => (bool)$resetRow, 'error' => $error]);
    exit;
}

// Logout
if ($path === '/logout') {
    if ($post) {
        csrf_check();
        auth_logout();
        flash('info', 'You have been signed out.');
    }
    redirect('/login');
    exit;
}

// Accept Invitation
if (preg_match('#^/invite/([a-f0-9]{32,64})$#', $path, $m)) {
    $token = $m[1];
    $targetUser = user_find_by_invite($token);
    if (!$targetUser) {
        render('error', ['title' => 'Invitation Expired', 'message' => 'This invitation link is invalid or has already been used.']);
        exit;
    }
    $error = null;
    if ($post) {
        csrf_check();
        $pass1 = $_POST['password'] ?? '';
        $pass2 = $_POST['password2'] ?? '';
        $error = password_problem($pass1, $pass2);
        if (!$error) {
            user_set_password((int)$targetUser['id'], $pass1);
            $_SESSION['user_id'] = (int)$targetUser['id'];
            flash('ok', 'Your account has been activated! Welcome to the dojo.');
            redirect('/');
        }
    }
    render('invite', ['title' => 'Activate Account', 'inviteUser' => $targetUser, 'token' => $token, 'error' => $error]);
    exit;
}

// Public Store & Memberships (/store — available without login)
if ($path === '/store') {
    $curr = current_user();
    $cart = $_SESSION['store_cart'] ?? [];
    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? '';
        if ($act === 'add_to_cart') {
            $pid = (int)($_POST['product_id'] ?? 0);
            $qty = max(1, min(20, (int)($_POST['qty'] ?? 1)));
            $prod = store_product_find($pid);
            if ($prod) {
                $cart[$pid] = ($cart[$pid] ?? 0) + $qty;
                $_SESSION['store_cart'] = $cart;
                flash('ok', "Added {$prod['name']} to cart.");
            }
            redirect('/store');
        } elseif ($act === 'remove_from_cart') {
            $pid = (int)($_POST['product_id'] ?? 0);
            unset($cart[$pid]);
            $_SESSION['store_cart'] = $cart;
            redirect('/store');
        } elseif ($act === 'checkout' && $curr) {
            $items = [];
            $total = 0.0;
            $hasRec = false;
            foreach ($cart as $pid => $qty) {
                $pr = store_product_find((int)$pid);
                if (!$pr) continue;
                $lineTotal = (float)$pr['price_aud'] * (int)$qty;
                $total += $lineTotal;
                if ($pr['billing_type'] === 'recurring') $hasRec = true;
                $doliCol = dolibarr_product_id_col();
                $items[] = [
                    'id' => (int)$pr['id'],
                    'name' => $pr['name'],
                    'price_aud' => (float)$pr['price_aud'],
                    'qty' => (int)$qty,
                    'billing_type' => $pr['billing_type'],
                    'billing_interval' => $pr['billing_interval'],
                    'dolibarr_product_id' => $pr[$doliCol] ?? $pr['dolibarr_product_id'],
                ];
            }
            if (!empty($items)) {
                $bType = $hasRec ? 'recurring' : 'one_off';
                $doliRes = dolibarr_create_invoice_for_order($curr, $items);
                store_order_create((int)$curr['id'], $items, $total, $bType, $doliRes);
                unset($_SESSION['store_cart']);
                if (!empty($doliRes['ok'])) {
                    flash('ok', "Order & Dolibarr invoice {$doliRes['invoice_ref']} created! Click 'Pay via Stripe (Dolibarr)' below to complete payment.");
                } else {
                    flash('info', 'Order saved locally (Dolibarr invoice sync: ' . ($doliRes['error'] ?? 'not configured') . ').');
                }
            }
            redirect('/store');
        } elseif ($act === 'save_dolibarr_settings' && $curr && user_is_admin($curr)) {
            portal_setting_set('dolibarr_mode', ($_POST['dolibarr_mode'] ?? 'test') === 'prod' ? 'prod' : 'test');
            portal_setting_set('dolibarr_test_url', trim($_POST['dolibarr_test_url'] ?? ''));
            if (trim($_POST['dolibarr_test_key'] ?? '') !== '') {
                portal_setting_set('dolibarr_test_key', trim($_POST['dolibarr_test_key']));
            }
            portal_setting_set('dolibarr_prod_url', trim($_POST['dolibarr_prod_url'] ?? ''));
            if (trim($_POST['dolibarr_prod_key'] ?? '') !== '') {
                portal_setting_set('dolibarr_prod_key', trim($_POST['dolibarr_prod_key']));
            }
            flash('ok', 'Dolibarr settings updated.');
            redirect('/store');
        } elseif ($act === 'sync_dolibarr_products' && $curr && user_is_admin($curr)) {
            $syncRes = dolibarr_sync_products();
            if ($syncRes['ok']) {
                $pushed = (int)($syncRes['pushed'] ?? 0);
                $errNote = !empty($syncRes['errors']) ? ' (Errors: ' . implode('; ', $syncRes['errors']) . ')' : '';
                flash('ok', "Two-way sync complete: pushed {$pushed} local product(s) to Dolibarr, synced {$syncRes['count']} total from Dolibarr.{$errNote}");
            } else {
                flash('error', 'Dolibarr sync error: ' . ($syncRes['error'] ?? 'Unknown'));
            }
            redirect('/store');
        } elseif ($act === 'test_dolibarr' && $curr && user_is_admin($curr)) {
            $res = dolibarr_api_request('GET', 'users/info');
            if ($res['ok'] && is_array($res['data'])) {
                $login = $res['data']['login'] ?? 'unknown';
                $adm = !empty($res['data']['admin']) ? 'admin=1' : 'admin=0';
                flash('ok', "Dolibarr connection OK! Signed in as {$login} ({$adm}).");
            } else {
                flash('error', 'Dolibarr connection failed: ' . ($res['error'] ?? 'Unknown error'));
            }
            redirect('/store');
        } elseif ($act === 'add_product' && $curr && user_is_sensei($curr)) {
            store_product_add($_POST);
            flash('ok', 'Store product added.');
            redirect('/store');
        } elseif ($act === 'delete_product' && $curr && user_is_sensei($curr)) {
            store_product_delete((int)($_POST['product_id'] ?? 0));
            flash('info', 'Product removed from Store and disabled in Dolibarr (if linked).');
            redirect('/store');
        } elseif ($act === 'refresh_payments' && $curr) {
            $upd = dolibarr_refresh_pending_orders(user_is_admin($curr) ? null : (int)$curr['id']);
            flash('ok', $upd > 0 ? "Updated {$upd} order(s) to Paid from Dolibarr." : 'All pending Dolibarr invoices checked — no new payments yet.');
            redirect('/store');
        } elseif ($act === 'update_order_status' && $curr && user_is_admin($curr)) {
            $oid = (int)($_POST['order_id'] ?? 0);
            $newStatus = trim((string)($_POST['new_status'] ?? ''));
            if (store_order_update_status($oid, $newStatus)) {
                log_event('store_order_status', (int)$curr['id'], "Order #$oid marked $newStatus", (int)$curr['id']);
                flash('ok', "Order #$oid updated to $newStatus.");
            }
            redirect('/store');
        }
    }

    if ($curr && $path === '/store/orders.csv') {
        require_admin();
        $rows = store_orders_all(500);
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="dojo-store-orders-' . date('Y-m-d') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Order Ref', 'Date (UTC)', 'Customer Name', 'Customer Email', 'Items', 'Billing Type', 'Total (AUD)', 'Status', 'Dolibarr Invoice']);
        foreach ($rows as $r) {
            fputcsv($out, [
                $r['order_ref'],
                $r['created_at'],
                $r['customer_name'],
                $r['customer_email'],
                store_order_items_summary($r['items_json'] ?? ''),
                $r['billing_type'] ?? '',
                number_format((float)$r['total_aud'], 2, '.', ''),
                $r['status'],
                $r['dolibarr_invoice_ref'] ?? '',
            ]);
        }
        fclose($out);
        exit;
    }

    if ($curr) {
        dolibarr_refresh_pending_orders(user_is_admin($curr) ? null : (int)$curr['id']);
    }

    $cartItems = [];
    $cartTotal = 0.0;
    foreach ($cart as $pid => $qty) {
        $pr = store_product_find((int)$pid);
        if (!$pr) continue;
        $pr['qty'] = (int)$qty;
        $cartTotal += (float)$pr['price_aud'] * (int)$qty;
        $cartItems[] = $pr;
    }

    render('store', [
        'title' => 'Dojo Store & Memberships',
        'user' => $curr,
        'products' => store_products_list(true),
        'cartItems' => $cartItems,
        'cartTotal' => $cartTotal,
        'myOrders' => $curr ? store_orders_for_user((int)$curr['id']) : [],
        'allOrders' => ($curr && user_is_admin($curr)) ? store_orders_all(30) : [],
        'doliConfig' => dolibarr_config(),
    ]);
    exit;
}

// Public Store Account Creation (/store/register — does NOT grant grading portal access)
if ($path === '/store/register') {
    if (is_logged_in()) redirect('/store');
    $error = null;
    if ($post) {
        csrf_check();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass = $_POST['password'] ?? '';
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
            $error = 'Please enter a valid name, email, and password (at least 8 characters).';
        } elseif (user_find_by_email($email)) {
            $error = 'An account with that email already exists. Please sign in.';
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $extId = 'STR-' . strtoupper(bin2hex(random_bytes(4)));
            $stmt = db()->prepare("INSERT INTO users (name, email, role, is_sensei, belt_rank, external_id, password_hash, status, created_at) VALUES (?, LOWER(?), 'store', 0, 'white', ?, ?, 'active', ?)");
            $stmt->execute([$name, $email, $extId, $hash, now()]);
            $newId = (int)db()->lastInsertId();
            $newUser = user_find_by_id($newId);
            auth_login_user($newUser);
            flash('ok', 'Store account created! You can now complete checkout and view your orders.');
            redirect('/store');
        }
    }
    render('store_register', ['title' => 'Create Store Account', 'error' => $error]);
    exit;
}

// ---- Require Login for all routes below ------------------------------------
$user = require_login();

// Authenticated private uploads (/uploads/{filename}) — credential PDFs/images, signatures, personal seals
if (preg_match('#^/uploads/([A-Za-z0-9._-]+)$#', $path, $um)) {
    $fname = $um[1];
    $fullPath = APP_ROOT . '/data/uploads/' . $fname;
    if (!is_file($fullPath)) {
        http_response_code(404);
        echo 'File not found.';
        exit;
    }
    if (preg_match('/^cred_(\d+)_/', $fname, $cm)) {
        $ownerId = (int)$cm[1];
        if ((int)$user['id'] !== $ownerId && !user_is_sensei($user)) {
            http_response_code(403);
            echo 'Access denied.';
            exit;
        }
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($fullPath) ?: 'application/octet-stream';
    $allowedServe = ['image/png', 'image/jpeg', 'image/webp', 'application/pdf'];
    if (!in_array($mime, $allowedServe, true)) {
        $mime = 'application/octet-stream';
    }
    header('Content-Type: ' . $mime);
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: private, max-age=3600');
    header('Content-Disposition: inline; filename="' . rawurlencode($fname) . '"');
    header('Content-Length: ' . filesize($fullPath));
    readfile($fullPath);
    exit;
}

// Role-based access isolation for Store-only and Event-Registration-only accounts
if (($user['role'] ?? 'member') === 'store' && !in_array($path, ['/store', '/logout', '/profile'], true)) {
    flash('info', 'Store accounts have access to the Dojo Store & Orders. Contact a Sensei for a Grading Portal invitation.');
    redirect('/store');
}
if (($user['role'] ?? 'member') === 'event_guest' && !in_array($path, ['/events', '/calendar', '/store', '/logout', '/profile'], true)) {
    redirect('/events');
}

// Main Dashboard
if ($path === '/' || $path === '') {
    $progress = user_progress_all((int)$user['id']);
    $stats = overall_progress_stats((int)$user['id']);
    $gradeCtx = user_grade_context($user['belt_rank']);
    $currentGradeStats = grade_progress_stats((int)$user['id'], $gradeCtx['current_slug']);
    $nextGradeStats = grade_progress_stats((int)$user['id'], $gradeCtx['next_slug']);
    $fields = user_fields((int)$user['id']);
    $readiness = user_grading_readiness($user, $fields);
    $mottos = judo_mottos();
    $allGrades = grades();
    render('index', [
        'title' => 'Grading Syllabus Dashboard',
        'user' => $user,
        'progress' => $progress,
        'stats' => $stats,
        'gradeCtx' => $gradeCtx,
        'currentGradeStats' => $currentGradeStats,
        'nextGradeStats' => $nextGradeStats,
        'readiness' => $readiness,
        'mottos' => $mottos,
        'grades' => $allGrades,
    ]);
    exit;
}

// Grade Syllabus View
if (preg_match('#^/grade/([a-z0-9\-]+)$#', $path, $m)) {
    $slug = $m[1];
    $grade = grade_get($slug);
    if (!$grade) {
        render('error', ['title' => 'Grade Not Found', 'message' => 'The requested syllabus grade does not exist.']);
        exit;
    }
    $progress = user_progress_all((int)$user['id']);
    $stats = grade_progress_stats((int)$user['id'], $slug);
    $overallStats = overall_progress_stats((int)$user['id']);
    render('grade', [
        'title' => $grade['name'] . ' — Syllabus',
        'user' => $user,
        'grade' => $grade,
        'progress' => $progress,
        'stats' => $stats,
        'overallStats' => $overallStats,
    ]);
    exit;
}

// Toggle Item Progress (Member Self-check)
if (preg_match('#^/grade/([a-z0-9\-]+)/toggle$#', $path, $m)) {
    if (!$post) redirect('/grade/' . $m[1]);
    csrf_check();
    $slug = $m[1];
    $itemKey = trim($_POST['item_key'] ?? '');
    $done = !empty($_POST['done']);

    if ($itemKey !== '') {
        progress_toggle((int)$user['id'], $itemKey, $done, 'member', null, null, 'passed');
        log_event($done ? 'item_completed' : 'item_cleared', (int)$user['id'], "Item: $itemKey");
    }

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['CONTENT_TYPE']) && str_contains($_SERVER['CONTENT_TYPE'], 'json'))) {
        header('Content-Type: application/json');
        $stats = grade_progress_stats((int)$user['id'], $slug);
        $overall = overall_progress_stats((int)$user['id']);
        echo json_encode(['ok' => true, 'done' => $done, 'stats' => $stats, 'overall' => $overall]);
        exit;
    }

    redirect('/grade/' . $slug);
    exit;
}

// User Profile & Sensei Credentials / Hanko / Signature / Emergency / Multi-Discipline / Passport Import
if ($path === '/profile') {
    $fields = user_fields((int)$user['id']);
    if ($post) {
        csrf_check();
        $action = $_POST['action'] ?? 'update_profile';

        if ($action === 'update_profile') {
            $discRanks = [];
            foreach (supported_disciplines() as $dk => $dl) {
                $val = trim($_POST['disc_rank_' . $dk] ?? '');
                if ($val !== '') $discRanks[$dk] = $val;
            }

            $weightVal = parse_positive_float($_POST['current_weight_kg'] ?? null);
            $targetWeightClass = trim((string)($_POST['target_weight_class'] ?? ''));
            $credParsed = parse_credentials_post((int)$user['id']);
            foreach ($credParsed['errors'] as $credErr) {
                flash('error', $credErr);
            }

            $updates = [
                'name' => trim($_POST['name'] ?? $user['name']),
                'dob' => trim($_POST['dob'] ?? '') ?: null,
                'age_group' => $_POST['age_group'] ?? ($user['age_group'] ?? 'Adults (Senior)'),
                'mon_rank' => trim($_POST['mon_rank'] ?? ''),
                'rank_credentials' => $credParsed['summary'],
                'credentials_json' => $credParsed['json'],
                'discipline' => trim($_POST['discipline'] ?? 'taekwondo'),
                'discipline_ranks' => !empty($discRanks) ? json_encode($discRanks, JSON_UNESCAPED_UNICODE) : null,
                'current_weight_kg' => $weightVal,
                'target_weight_class' => $targetWeightClass !== '' ? $targetWeightClass : null,
                'emergency_contact_name' => trim($_POST['emergency_contact_name'] ?? ''),
                'emergency_contact_phone' => trim($_POST['emergency_contact_phone'] ?? ''),
                'medical_notes' => trim($_POST['medical_notes'] ?? ''),
                'tora_ryu_start_date' => trim($_POST['tora_ryu_start_date'] ?? '') ?: null,
                'judo_start_date' => trim($_POST['judo_start_date'] ?? '') ?: null,
                'previous_senseis' => trim($_POST['previous_senseis'] ?? '') ?: null,
                'profile_notes' => trim($_POST['profile_notes'] ?? '') ?: null,
            ];

            $newPinVal = trim($_POST['kiosk_pin'] ?? '');
            if (!empty($_POST['clear_kiosk_pin'])) {
                $updates['kiosk_pin'] = '';
                $effectivePinPresent = false;
            } elseif ($newPinVal !== '') {
                $updates['kiosk_pin'] = kiosk_pin_hash($newPinVal);
                $effectivePinPresent = true;
            } else {
                $effectivePinPresent = !empty($user['kiosk_pin']);
            }

            if (user_is_sensei($user)) {
                $updates['sensei_type'] = $_POST['sensei_type'] ?? 'coach';
                $groups = $_POST['teaching_groups'] ?? [];
                if (is_array($groups)) {
                    $updates['teaching_groups'] = implode(', ', array_map('trim', $groups));
                } else {
                    $updates['teaching_groups'] = trim((string)$groups);
                }
                $updates['wwcc_number'] = trim($_POST['wwcc_number'] ?? '');
                $updates['wwcc_expiry'] = trim($_POST['wwcc_expiry'] ?? '');
                $kioskLoginEnabled = !empty($_POST['kiosk_login_enabled']) ? 1 : 0;
                if ($kioskLoginEnabled && !$effectivePinPresent) {
                    flash('error', 'Please enter a Kiosk PIN before enabling Kiosk Unlock & Auto-Login.');
                    $kioskLoginEnabled = 0;
                } elseif ($kioskLoginEnabled && $newPinVal !== '' && ($dupErr = kiosk_pin_is_duplicate($newPinVal, (int)$user['id'])) !== null) {
                    flash('error', $dupErr);
                    $kioskLoginEnabled = 0;
                }
                $updates['kiosk_login_enabled'] = $kioskLoginEnabled;
            }

            // Handle Profile Photo upload (or removal)
            if (!empty($_POST['remove_photo'])) {
                $updates['photo_path'] = null;
            }
            if (!empty($_FILES['photo_file']['tmp_name']) && is_uploaded_file($_FILES['photo_file']['tmp_name'])) {
                $uploaded = handle_seal_upload($_FILES['photo_file'], 'avatar_' . $user['id']);
                if ($uploaded['ok']) {
                    $updates['photo_path'] = $uploaded['path'];
                } else {
                    flash('error', 'Profile photo upload error: ' . $uploaded['error']);
                }
            }

            // Handle Hanko upload
            if (!empty($_FILES['hanko_file']['tmp_name']) && is_uploaded_file($_FILES['hanko_file']['tmp_name'])) {
                $uploaded = handle_seal_upload($_FILES['hanko_file'], 'hanko_' . $user['id']);
                if ($uploaded['ok']) {
                    $updates['hanko_path'] = $uploaded['path'];
                } else {
                    flash('error', 'Hanko upload error: ' . $uploaded['error']);
                }
            }

            // Handle Digital Signature upload
            if (!empty($_FILES['signature_file']['tmp_name']) && is_uploaded_file($_FILES['signature_file']['tmp_name'])) {
                $uploaded = handle_seal_upload($_FILES['signature_file'], 'sig_' . $user['id']);
                if ($uploaded['ok']) {
                    $updates['signature_path'] = $uploaded['path'];
                } else {
                    flash('error', 'Signature upload error: ' . $uploaded['error']);
                }
            }

            $prevWeight = user_latest_weight_kg((int)$user['id']);
            user_update_profile((int)$user['id'], $updates);
            if ($weightVal !== null && ($prevWeight === null || abs($weightVal - $prevWeight) >= 0.01)) {
                performance_metric_add((int)$user['id'], [
                    'recorded_date' => date('Y-m-d'),
                    'category' => 'Body Composition',
                    'metric_name' => 'Body Weight',
                    'value' => $weightVal,
                    'unit' => 'kg',
                    'notes' => 'Updated via Profile',
                ], (int)$user['id']);
            }
            user_field_set((int)$user['id'], 'dojo', trim($_POST['dojo'] ?? ($fields['dojo'] ?? club_setting('club_name'))));
            flash('ok', 'Your profile, weight target, emergency contacts, multi-discipline ranks, and credentials have been saved.');
            redirect('/profile');
        }

        if ($action === 'import_passport') {
            if (!empty($_FILES['passport_file']['tmp_name']) && is_uploaded_file($_FILES['passport_file']['tmp_name'])) {
                $rawJson = file_get_contents($_FILES['passport_file']['tmp_name']);
                $decoded = json_decode((string)$rawJson, true);
                if (!is_array($decoded)) {
                    flash('error', 'Invalid JSON file uploaded.');
                } else {
                    $res = passport_import_json((int)$user['id'], $decoded, (int)$user['id']);
                    flash('ok', "Passport imported! Merged {$res['progress']} syllabus items, {$res['fights']} fight records, {$res['logs']} training sessions, and {$res['metrics']} performance metrics.");
                }
            } else {
                flash('error', 'Please select a valid JSON passport file to import.');
            }
            redirect('/profile');
        }

        if ($action === 'change_password') {
            $p1 = $_POST['new_password'] ?? '';
            $p2 = $_POST['new_password2'] ?? '';
            $err = password_problem($p1, $p2);
            if ($err) {
                flash('error', $err);
            } else {
                user_set_password((int)$user['id'], $p1);
                flash('ok', 'Your password has been updated.');
            }
            redirect('/profile');
        }
    }

    $user = user_find_by_id((int)$user['id']);
    $fields = user_fields((int)$user['id']);
    render('profile', [
        'title' => 'My Profile & Sensei Seal',
        'user' => $user,
        'fields' => $fields,
    ]);
    exit;
}

// Fight Record (Shiai & Tournament Log — Legacy & Modern Scoring)
if ($path === '/fights') {
    $targetUserId = (int)$user['id'];
    if (isset($_GET['user_id']) && user_is_sensei($user)) {
        $targetUserId = (int)$_GET['user_id'];
    }
    $targetUser = user_find_by_id($targetUserId) ?? $user;

    if (!empty($_GET['new_comp'])) {
        unset($_SESSION['last_fight_entry'][$targetUserId]);
        $q = ($targetUserId !== (int)$user['id']) ? '?user_id=' . $targetUserId : '';
        redirect('/fights' . $q);
    }

    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add') {
            $newId = fight_record_add($targetUserId, $_POST, (int)$user['id']);
            $chk = db()->prepare("SELECT repeat_opponent_zeroed, weight_kg, bout_date, competition, event_level, division, ruleset, ruleset_version, user_rank FROM fight_records WHERE id = ? LIMIT 1");
            $chk->execute([$newId]);
            $savedRow = $chk->fetch() ?: [];
            $_SESSION['last_fight_entry'][$targetUserId] = [
                'bout_date' => $savedRow['bout_date'] ?? ($_POST['bout_date'] ?? date('Y-m-d')),
                'event_level' => $savedRow['event_level'] ?? ($_POST['event_level'] ?? 'Club'),
                'competition' => $savedRow['competition'] ?? trim((string)($_POST['competition'] ?? '')),
                'division' => $savedRow['division'] ?? trim((string)($_POST['division'] ?? '')),
                'weight_kg' => $savedRow['weight_kg'] !== null ? (float)$savedRow['weight_kg'] : null,
                'ruleset' => $savedRow['ruleset'] ?? ($_POST['ruleset'] ?? 'IJF'),
                'ruleset_version' => $savedRow['ruleset_version'] ?? trim((string)($_POST['ruleset_version'] ?? '')),
                'user_rank' => $savedRow['user_rank'] ?? trim((string)($_POST['user_rank'] ?? '')),
            ];
            $isRep = (int)($savedRow['repeat_opponent_zeroed'] ?? 0);
            if ($isRep === 1) {
                flash('info', 'Fight record added — repeat win against the same opponent in this tournament was automatically recorded as 0 pts (best-of-3 / single-win cap).');
            } else {
                flash('ok', 'Fight record added to shiai log.');
            }
        } elseif ($act === 'update_weight') {
            $fid = (int)($_POST['fight_id'] ?? 0);
            $wVal = parse_positive_float($_POST['weight_kg'] ?? null);
            $applyComp = !empty($_POST['apply_to_competition']);
            $cnt = fight_record_update_weight($fid, $targetUserId, $wVal, $applyComp);
            if ($cnt > 0) {
                flash('ok', $applyComp
                    ? "Updated competition weigh-in weight across $cnt bout(s)."
                    : 'Updated bout weigh-in weight.');
            }
        } elseif ($act === 'edit') {
            $fid = (int)($_POST['fight_id'] ?? 0);
            if ($fid > 0) {
                fight_record_update($fid, $targetUserId, $_POST);
                flash('ok', 'Fight record updated.');
            }
        } elseif ($act === 'delete') {
            $fid = (int)($_POST['fight_id'] ?? 0);
            fight_record_delete($fid, $targetUserId);
            flash('info', 'Fight record removed.');
        }
        $q = ($targetUserId !== (int)$user['id']) ? '?user_id=' . $targetUserId : '';
        redirect('/fights' . $q);
    }

    $fights = user_fights_list($targetUserId);
    $fightStats = user_fight_stats($targetUserId);
    $fields = user_fields($targetUserId);
    $lastFightCtx = $_SESSION['last_fight_entry'][$targetUserId] ?? null;
    $latestUserWeight = user_latest_weight_kg($targetUserId);
    render('fights', [
        'title' => 'Fight Record & Shiai Log',
        'user' => $user,
        'targetUser' => $targetUser,
        'fights' => $fights,
        'fightStats' => $fightStats,
        'fields' => $fields,
        'lastFightCtx' => $lastFightCtx,
        'latestUserWeight' => $latestUserWeight,
        'winMap' => fight_win_points_map(),
        'lossMap' => fight_loss_points_map(),
        'rankOptions' => fight_rank_options(),
        'rankMatrix' => fight_rank_modified_matrix(),
        'eventLevels' => fight_event_levels(),
        'divisionPresets' => fight_division_presets(),
        'techniqueNames' => all_technique_names(),
    ]);
    exit;
}

// Training Log (Dojo Attendance, Randori, Kata, Weights, Running, Conditioning & Performance Characteristics)
if ($path === '/training') {
    $targetUserId = (int)$user['id'];
    if (isset($_GET['user_id']) && user_is_sensei($user)) {
        $targetUserId = (int)$_GET['user_id'];
    }
    $targetUser = user_find_by_id($targetUserId) ?? $user;

    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add') {
            $data = $_POST;
            if (user_is_sensei($user) && $targetUserId !== (int)$user['id']) {
                $data['verified_by'] = (int)$user['id'];
            }
            training_log_add($targetUserId, $data);
            flash('ok', 'Training session logged.');
        } elseif ($act === 'add_metric') {
            $mid = performance_metric_add($targetUserId, $_POST, (int)$user['id']);
            if ($mid > 0) {
                flash('ok', 'Performance characteristic / weight metric recorded.');
            } else {
                flash('error', 'Please provide a metric name and numeric value.');
            }
        } elseif ($act === 'edit_metric') {
            $mid = (int)($_POST['metric_id'] ?? 0);
            if ($mid > 0) {
                performance_metric_update($mid, $targetUserId, $_POST);
                flash('ok', 'Performance metric updated.');
            }
        } elseif ($act === 'delete_metric') {
            $mid = (int)($_POST['metric_id'] ?? 0);
            performance_metric_delete($mid, $targetUserId);
            flash('info', 'Performance metric removed.');
        } elseif ($act === 'update_weight_target') {
            $targetClass = trim((string)($_POST['target_weight_class'] ?? ''));
            $upd = ['target_weight_class' => $targetClass !== '' ? $targetClass : null];
            user_update_profile($targetUserId, $upd);
            $wVal = parse_positive_float($_POST['current_weight_kg'] ?? null);
            if ($wVal !== null) {
                performance_metric_add($targetUserId, [
                    'recorded_date' => date('Y-m-d'),
                    'category' => 'Body Composition',
                    'metric_name' => 'Body Weight',
                    'value' => $wVal,
                    'unit' => 'kg',
                    'notes' => 'Weight check-in',
                ], (int)$user['id']);
            }
            flash('ok', 'Weight target updated.');
        } elseif ($act === 'edit') {
            $lid = (int)($_POST['log_id'] ?? 0);
            if ($lid > 0) {
                training_log_update($lid, $targetUserId, $_POST);
                flash('ok', 'Training session updated.');
            }
        } elseif ($act === 'delete') {
            $lid = (int)($_POST['log_id'] ?? 0);
            training_log_delete($lid, $targetUserId);
            flash('info', 'Training entry deleted.');
        }
        $q = ($targetUserId !== (int)$user['id']) ? '?user_id=' . $targetUserId : '';
        redirect('/training' . $q);
    }

    $logs = user_training_list($targetUserId);
    $trainStats = user_training_stats($targetUserId);
    $perfSummary = user_performance_summary($targetUserId);
    $weeklyWorkload = user_weekly_workload_series($targetUserId, 8);
    $latestWeight = user_latest_weight_kg($targetUserId);
    render('training', [
        'title' => 'Training, Strength & Performance Log',
        'user' => $user,
        'targetUser' => $targetUser,
        'logs' => $logs,
        'trainStats' => $trainStats,
        'perfSummary' => $perfSummary,
        'weeklyWorkload' => $weeklyWorkload,
        'latestWeight' => $latestWeight,
        'weightClasses' => judo_weight_classes(),
        'exercisePresets' => strength_exercise_presets(),
        'strengthTemplates' => strength_session_templates(),
        'metricPresets' => performance_metric_presets(),
    ]);
    exit;
}

// Fundamentals Menu Page (Tenets & Dojang Etiquette)
if ($path === '/fundamentals') {
    $tenets = tkd_tenets_and_etiquette();
    render('fundamentals', ['title' => 'Five Tenets & Dojang Etiquette', 'user' => $user, 'tenets' => $tenets]);
    exit;
}

// Current Techniques Working On Tracker
if ($path === '/working-on') {
    $targetUserId = (int)$user['id'];
    if (isset($_GET['user_id']) && user_is_sensei($user)) {
        $targetUserId = (int)$_GET['user_id'];
    }
    $targetUser = user_find_by_id($targetUserId) ?? $user;
    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add') {
            working_technique_add($targetUserId, $_POST, (int)$user['id']);
            flash('ok', 'Focus technique added.');
        } elseif ($act === 'edit') {
            working_technique_update((int)($_POST['item_id'] ?? 0), $targetUserId, $_POST);
            flash('ok', 'Focus technique updated.');
        } elseif ($act === 'delete') {
            working_technique_delete((int)($_POST['item_id'] ?? 0), $targetUserId);
            flash('info', 'Focus technique removed.');
        }
        $q = ($targetUserId !== (int)$user['id']) ? '?user_id=' . $targetUserId : '';
        redirect('/working-on' . $q);
    }
    render('working_on', [
        'title' => 'Current Techniques Working On',
        'user' => $user,
        'targetUser' => $targetUser,
        'items' => working_techniques_list($targetUserId),
        'resultMap' => working_technique_results(),
        'techniqueNames' => all_technique_names(),
    ]);
    exit;
}

// Reflective Journal per Profile
if ($path === '/journal') {
    $targetUserId = (int)$user['id'];
    if (isset($_GET['user_id']) && user_is_sensei($user)) {
        $targetUserId = (int)$_GET['user_id'];
    }
    $targetUser = user_find_by_id($targetUserId) ?? $user;
    $isOther = ($targetUserId !== (int)$user['id']);
    if ($post && !$isOther) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add') {
            journal_entry_add($targetUserId, $_POST);
            flash('ok', 'Reflective journal entry saved.');
        } elseif ($act === 'edit') {
            journal_entry_update((int)($_POST['entry_id'] ?? 0), $targetUserId, $_POST);
            flash('ok', 'Journal entry updated.');
        } elseif ($act === 'delete') {
            journal_entry_delete((int)($_POST['entry_id'] ?? 0), $targetUserId);
            flash('info', 'Journal entry deleted.');
        }
        redirect('/journal');
    }
    render('journal', [
        'title' => 'Reflective Journal',
        'user' => $user,
        'targetUser' => $targetUser,
        'entries' => journal_entries_list($targetUserId, $isOther),
    ]);
    exit;
}

// Birthday Throws Tradition Fulfilment
if ($path === '/birthday-fulfill' && $post) {
    csrf_check();
    $targetId = (int)($_POST['target_user_id'] ?? $user['id']);
    if ($targetId !== (int)$user['id']) require_sensei();
    $target = user_find_by_id($targetId);
    if ($target) {
        $bday = user_birthday_status($target);
        if ($bday['has_dob'] && $bday['age']) {
            user_birthday_mark_fulfilled($targetId, (int)$bday['year'], (int)$bday['age'], (int)$user['id']);
            flash('ok', "Birthday throws tradition marked fulfilled ({$bday['age']} throws) for {$target['name']}!");
        }
    }
    $ret = trim($_POST['return_to'] ?? '/');
    redirect($ret !== '' ? $ret : '/');
}

// Injury & Interventions Log
if ($path === '/injuries') {
    $targetUserId = (int)$user['id'];
    if (isset($_GET['user_id']) && user_is_sensei($user)) {
        $targetUserId = (int)$_GET['user_id'];
    }
    $targetUser = user_find_by_id($targetUserId) ?? $user;
    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add') {
            injury_add($targetUserId, $_POST, (int)$user['id']);
            flash('ok', 'Injury / intervention logged.');
        } elseif ($act === 'edit') {
            injury_update((int)($_POST['injury_id'] ?? 0), $targetUserId, $_POST);
            flash('ok', 'Injury record updated.');
        } elseif ($act === 'delete') {
            injury_delete((int)($_POST['injury_id'] ?? 0), $targetUserId);
            flash('info', 'Injury record removed.');
        }
        $q = ($targetUserId !== (int)$user['id']) ? '?user_id=' . $targetUserId : '';
        redirect('/injuries' . $q);
    }
    render('injuries', [
        'title' => 'Injury & Interventions',
        'user' => $user,
        'targetUser' => $targetUser,
        'injuries' => injuries_list($targetUserId),
    ]);
    exit;
}

// Video / Photo Gallery with Sharing & Commentary
if ($path === '/gallery') {
    $targetUserId = (int)$user['id'];
    if (isset($_GET['user_id'])) {
        $targetUserId = (int)$_GET['user_id'];
    }
    $targetUser = user_find_by_id($targetUserId) ?? $user;
    $isOther = ($targetUserId !== (int)$user['id']);

    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add' && !$isOther) {
            $data = $_POST;
            $data['media_type'] = !empty($data['youtube_url']) ? 'youtube' : 'photo';
            if (!empty($_FILES['media_file']['tmp_name']) && is_uploaded_file($_FILES['media_file']['tmp_name'])) {
                $ext = strtolower(pathinfo($_FILES['media_file']['name'], PATHINFO_EXTENSION));
                $isVid = in_array($ext, ['mp4', 'mov', 'webm'], true);
                if ($isVid) {
                    $finfoVid = new finfo(FILEINFO_MIME_TYPE);
                    $vidMime = $finfoVid->file($_FILES['media_file']['tmp_name']);
                    $allowedVidMimes = ['video/mp4', 'video/quicktime', 'video/webm'];
                    if (!in_array($vidMime, $allowedVidMimes, true)) {
                        flash('error', 'Upload error: Video file must be a valid MP4, MOV, or WEBM.');
                    } else {
                        $destDir = APP_ROOT . '/assets/img/uploads';
                        if (!is_dir($destDir)) @mkdir($destDir, 0775, true);
                        $fname = 'gallery_' . $user['id'] . '_' . time() . '.' . $ext;
                        if (move_uploaded_file($_FILES['media_file']['tmp_name'], $destDir . '/' . $fname)) {
                            $data['file_path'] = 'img/uploads/' . $fname;
                            $data['media_type'] = 'video_file';
                        }
                    }
                } else {
                    $uploaded = handle_seal_upload($_FILES['media_file'], 'gallery_' . $user['id'] . '_' . time());
                    if ($uploaded['ok']) {
                        $data['file_path'] = $uploaded['path'];
                        $data['media_type'] = 'photo';
                    } else {
                        flash('error', 'Upload error: ' . $uploaded['error']);
                    }
                }
            }
            gallery_item_add($targetUserId, $data);
            flash('ok', 'Added to gallery.');
        } elseif ($act === 'add_comment') {
            $itemId = (int)($_POST['item_id'] ?? 0);
            $comment = trim($_POST['comment'] ?? '');
            if ($itemId > 0 && $comment !== '') {
                gallery_comment_add($itemId, (int)$user['id'], $comment, $_POST['timestamp_label'] ?? null);
                flash('ok', 'Comment posted.');
            }
        } elseif ($act === 'delete' && (!$isOther || user_is_sensei($user))) {
            gallery_item_delete((int)($_POST['item_id'] ?? 0), $targetUserId);
            flash('info', 'Gallery item removed.');
        }
        $q = $isOther ? '?user_id=' . $targetUserId : '';
        redirect('/gallery' . $q);
    }

    render('gallery', [
        'title' => 'Video & Photo Gallery',
        'user' => $user,
        'targetUser' => $targetUser,
        'items' => gallery_items_for_user($targetUserId, (int)$user['id'], user_is_sensei($user)),
        'clubItems' => !$isOther ? gallery_club_shared_items(20) : [],
    ]);
    exit;
}

// Session Plans & Templates (6 Core Templates, Group & Individual, Plan vs Actual)
if ($path === '/session-plans') {
    $isSensei = user_is_sensei($user);
    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add') {
            session_plan_add($_POST, (int)$user['id']);
            flash('ok', 'Session plan saved.');
        } elseif ($act === 'update_actual') {
            $pid = (int)($_POST['plan_id'] ?? 0);
            if ($pid > 0) {
                session_plan_update_actual($pid, $_POST);
                flash('ok', 'Session plan actuals updated.');
            }
        } elseif ($act === 'delete') {
            session_plan_delete((int)($_POST['plan_id'] ?? 0));
            flash('info', 'Session plan deleted.');
        }
        redirect('/session-plans');
    }
    render('session_plans', [
        'title' => 'Session Plans & Templates',
        'user' => $user,
        'templates' => session_plan_templates_list(),
        'plans' => session_plans_list($isSensei ? null : (int)$user['id'], $isSensei),
        'members' => $isSensei ? users_list() : [$user],
    ]);
    exit;
}

// Periodic Reviews (Group & Individual, Self-Serve + Sensei, Compare Last Review)
if ($path === '/reviews') {
    $isSensei = user_is_sensei($user);
    $targetUserId = $isSensei && isset($_GET['user_id']) ? (int)$_GET['user_id'] : ($isSensei ? null : (int)$user['id']);
    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? 'add';
        if ($act === 'add') {
            periodic_review_add($_POST, (int)$user['id']);
            flash('ok', 'Periodic review saved.');
        } elseif ($act === 'delete') {
            periodic_review_delete((int)($_POST['review_id'] ?? 0));
            flash('info', 'Periodic review deleted.');
        }
        redirect('/reviews');
    }
    render('reviews', [
        'title' => 'Periodic Reviews',
        'user' => $user,
        'reviews' => periodic_reviews_list($targetUserId, $isSensei && $targetUserId === null),
        'members' => $isSensei ? users_list() : [$user],
    ]);
    exit;
}

// Events Manager
if ($path === '/events') {
    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? '';
        if ($act === 'add_event' && user_is_sensei($user)) {
            dojo_event_add($_POST, (int)$user['id']);
            flash('ok', 'Event created.');
        } elseif ($act === 'delete_event' && user_is_sensei($user)) {
            dojo_event_delete((int)($_POST['event_id'] ?? 0));
            flash('info', 'Event deleted.');
        } elseif ($act === 'register') {
            $eid = (int)($_POST['event_id'] ?? 0);
            if ($eid > 0) {
                event_register_user($eid, (int)$user['id'], $_POST['division_notes'] ?? null);
                flash('ok', 'Registered for event!');
            }
        }
        redirect('/events');
    }
    render('events', [
        'title' => 'Events Manager',
        'user' => $user,
        'events' => dojo_events_list(),
        'myRegs' => user_event_registrations_map((int)$user['id']),
    ]);
    exit;
}

// Training & Events Calendar
if ($path === '/calendar') {
    if ($post && user_is_sensei($user)) {
        csrf_check();
        $act = $_POST['action'] ?? '';
        if ($act === 'add_class') {
            recurring_class_add($_POST);
            flash('ok', 'Recurring class added to timetable.');
        } elseif ($act === 'delete_class') {
            recurring_class_delete((int)($_POST['class_id'] ?? 0));
            flash('info', 'Class removed from timetable.');
        }
        redirect('/calendar');
    }
    render('calendar', [
        'title' => 'Training & Events Calendar',
        'user' => $user,
        'classes' => recurring_classes_list(),
        'events' => dojo_events_list(),
    ]);
    exit;
}

// Kibon (Stances, Blocks, Strikes & Kicks)
if ($path === '/kibon' || $path === '/gokyo') {
    $kibon = tkd_kibon_library();
    render('kibon', ['title' => 'Kibon — Stances, Blocks, Strikes & Kicks', 'user' => $user, 'kibon' => $kibon]);
    exit;
}

// Adaptive Taekwondo (Para-TKD) Hub
if ($path === '/adaptive') {
    $adaptiveDescs = adaptive_descriptions_library();
    render('adaptive', [
        'title' => 'Adaptive Taekwondo (Para-TKD) Guidelines',
        'user' => $user,
        'adaptiveDescs' => $adaptiveDescs,
    ]);
    exit;
}

// Kyorugi Scoring, Breaking & Coaching
if ($path === '/officiating' || $path === '/refereeing' || $path === '/coaching' || $path === '/kyorugi') {
    $kyorugi = tkd_kyorugi_and_breaking();
    render('officiating', ['title' => 'Kyorugi Scoring, Kyokpa & Coaching', 'user' => $user, 'kyorugi' => $kyorugi]);
    exit;
}

// Poomsae Reference
if ($path === '/kata' || $path === '/poomsae') {
    $poomsae = tkd_poomsae_library();
    render('kata', ['title' => 'Taegeuk & Yudanja Poomsae Library', 'user' => $user, 'poomsae' => $poomsae]);
    exit;
}

// Korean Terminology Glossary
if ($path === '/terminology') {
    $terms = judo_terminology();
    render('terminology', ['title' => 'Taekwondo Korean Terminology Glossary', 'user' => $user, 'terms' => $terms]);
    exit;
}

// Video Vault
if ($path === '/videos') {
    render('video', ['title' => 'Video Demonstration Vault', 'user' => $user]);
    exit;
}

// Stream Local Video (HTTP Range Support)
if (preg_match('#^/video/stream/([a-zA-Z0-9_\-\.]+)$#', $path, $m)) {
    $fileName = basename($m[1]);
    $filePath = APP_ROOT . '/videos/' . $fileName;
    if (!is_file($filePath)) {
        http_response_code(404);
        echo 'Video not found.';
        exit;
    }
    stream_video_file($filePath, 'video/mp4', $fileName);
    exit;
}

// Documents Library
if ($path === '/documents') {
    $docs = documents();
    $officiating = [];
    render('documents', ['title' => 'Syllabus & Governance Documents', 'user' => $user, 'docs' => $docs, 'officiating' => $officiating]);
    exit;
}

// Download / View PDF Document
if (preg_match('#^/doc/download/([a-zA-Z0-9_\-]+)$#', $path, $m)) {
    $key = $m[1];
    $docs = documents();
    if (!isset($docs[$key])) {
        http_response_code(404);
        render('error', ['title' => 'Document Not Found', 'message' => 'The requested document does not exist.']);
        exit;
    }
    $d = $docs[$key];
    $filePath = APP_ROOT . '/docs/' . $d['pdf'];
    if (!is_file($filePath)) {
        http_response_code(404);
        render('error', ['title' => 'File Not Available', 'message' => 'The PDF document has not yet been synced to docs/.']);
        exit;
    }
    stream_video_file($filePath, 'application/pdf', $d['pdf'], true);
    exit;
}

// Belt Grading Certificate / Slip (Viewable by Student OR by Sensei/Admin for any Student)
if ($path === '/certificate' || preg_match('#^/admin/student/(\d+)/certificate$#', $path, $m)) {
    if (!empty($m[1])) {
        require_sensei();
        $certUser = user_find_by_id((int)$m[1]);
        if (!$certUser) {
            render('error', ['title' => 'Member Not Found', 'message' => 'The requested member profile could not be found.']);
            exit;
        }
    } elseif (isset($_GET['user_id']) && user_is_sensei($user)) {
        $certUser = user_find_by_id((int)$_GET['user_id']) ?? $user;
    } else {
        $certUser = $user;
    }

    $cid = (int)$certUser['id'];
    $fields = user_fields($cid);
    $stats = overall_progress_stats($cid);
    $gradeCtx = user_grade_context($certUser['belt_rank']);
    $currentGradeStats = grade_progress_stats($cid, $gradeCtx['current_slug']);
    $certs = user_certifications($cid);
    $fightStats = user_fight_stats($cid);
    $trainStats = user_training_stats($cid);

    // Determine signing Sensei for the slip (latest certifying examiner, or current logged-in sensei, or primary sensei)
    $examiner = null;
    if (!empty($certs[0]['certified_by'])) {
        $examiner = user_find_by_id((int)$certs[0]['certified_by']);
    }
    if (!$examiner && user_is_sensei($user)) {
        $examiner = $user;
    }
    if (!$examiner) {
        $examiner = user_find_by_id(1);
    }

    render('certificate', [
        'title' => 'Grading Assessment & Certificate Slip — ' . $certUser['name'],
        'user' => $user,
        'certUser' => $certUser,
        'examiner' => $examiner,
        'fields' => $fields,
        'stats' => $stats,
        'gradeCtx' => $gradeCtx,
        'currentGradeStats' => $currentGradeStats,
        'certs' => $certs,
        'fightStats' => $fightStats,
        'trainStats' => $trainStats,
    ]);
    exit;
}

// ---- Portable JSON Export (Multi-Martial Arts / MMA Gym Interoperability) ---
if ($path === '/export/profile.json' || preg_match('#^/admin/student/(\d+)/export\.json$#', $path, $m)) {
    $targetId = !empty($m[1]) ? (int)$m[1] : (int)$user['id'];
    if ($targetId !== (int)$user['id']) require_sensei();
    $target = user_find_by_id($targetId);
    if (!$target) {
        http_response_code(404);
        echo json_encode(['error' => 'User not found']);
        exit;
    }
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: inline; filename="budoka-record-' . $targetId . '.json"');
    echo json_encode([
        'schema' => 'xten.martial-arts.passport.v1',
        'exported_at' => now(),
        'portal' => club_setting('club_name'),
        'discipline' => $target['discipline'] ?? 'taekwondo',
        'member' => [
            'external_id' => $target['external_id'] ?? ('JTR-' . $target['id']),
            'name' => $target['name'],
            'email' => $target['email'],
            'role' => $target['role'],
            'is_sensei' => (bool)$target['is_sensei'],
            'sensei_type' => $target['sensei_type'],
            'teaching_groups' => $target['teaching_groups'],
            'rank_credentials' => $target['rank_credentials'],
            'credentials' => user_credentials($target),
            'dob' => $target['dob'] ?? null,
            'age_division' => user_age_and_division($target['dob'] ?? null),
            'age_group' => $target['age_group'],
            'belt_rank' => $target['belt_rank'],
            'mon_rank' => $target['mon_rank'] ?? null,
            'discipline_ranks' => user_discipline_ranks($target),
            'advanced_track' => (bool)$target['advanced_track'],
            'current_weight_kg' => user_latest_weight_kg($targetId),
            'target_weight_class' => $target['target_weight_class'] ?? null,
            'tora_ryu_start_date' => $target['tora_ryu_start_date'] ?? null,
            'judo_start_date' => $target['judo_start_date'] ?? null,
            'previous_senseis' => $target['previous_senseis'] ?? null,
        ],
        'fields' => user_fields($targetId),
        'progression' => [
            'shodan_overall' => overall_progress_stats($targetId),
            'items' => user_progress_all($targetId),
        ],
        'assessments_and_certifications' => user_certifications($targetId),
        'fight_record' => [
            'summary' => user_fight_stats($targetId),
            'bouts' => user_fights_list($targetId),
        ],
        'training_log' => [
            'summary' => user_training_stats($targetId),
            'sessions' => user_training_list($targetId, 500),
        ],
        'performance_characteristics' => [
            'summary' => user_performance_summary($targetId),
            'metrics' => user_performance_metrics_list($targetId, 200),
        ],
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

// ---- Admin / Sensei Portal Routes ------------------------------------------

// Sensei / Admin Member & Instructor List + Bulk Class Roll-Call
if ($path === '/admin') {
    require_sensei();

    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? '';
        if ($act === 'copy_user_records' && user_is_admin($user)) {
            $srcId = (int)($_POST['source_user_id'] ?? 0);
            $dstId = (int)($_POST['target_user_id'] ?? 0);
            $res = admin_copy_user_records($srcId, $dstId);
            if (!empty($res['error'])) {
                flash('error', $res['error']);
            } else {
                log_event('admin_copy_records', $dstId, "Copied records from #$srcId to #$dstId", (int)$user['id']);
                flash('ok', "Copied records to account #$dstId: {$res['training_logs']} training logs, {$res['fight_records']} fights, {$res['performance_metrics']} metrics, {$res['progress']} progress items (plus focus techniques, journal & injuries).");
            }
            redirect('/admin');
        }
        if ($act === 'update_global_kiosk_pin') {
            $newPin = trim($_POST['global_kiosk_pin'] ?? '');
            if (strlen($newPin) < 4) {
                flash('error', 'Global Kiosk PIN must be at least 4 characters.');
            } else {
                portal_setting_set('kiosk_global_pin', $newPin);
                log_event('kiosk_global_pin_updated', (int)$user['id'], 'Updated Global Dojo Kiosk PIN');
                flash('ok', 'Global Dojo Kiosk PIN updated.');
            }
            redirect('/admin');
        }
        if ($act === 'mark_kiosk_fb_handled') {
            $fbId = (int)($_POST['feedback_id'] ?? 0);
            if ($fbId > 0) {
                kiosk_feedback_mark_handled($fbId, (int)$user['id']);
                flash('ok', 'Marked feedback as reviewed.');
            }
            redirect('/admin');
        }
        if ($act === 'bulk_rollcall') {
            $memberIds = $_POST['member_ids'] ?? [];
            $logDate = $_POST['log_date'] ?: date('Y-m-d');
            $actType = $_POST['activity_type'] ?? 'Dojo Mat Session';
            $title = trim($_POST['title'] ?? 'Dojo Class Session');
            $location = trim($_POST['location'] ?? club_setting('club_location', club_setting('club_name')));
            $dur = max(15, (int)($_POST['duration_mins'] ?? 90));
            $count = 0;
            if (is_array($memberIds)) {
                foreach ($memberIds as $mid) {
                    $mid = (int)$mid;
                    if ($mid > 0) {
                        training_log_add($mid, [
                            'log_date' => $logDate,
                            'activity_type' => $actType,
                            'title' => $title,
                            'location' => $location,
                            'duration_mins' => $dur,
                            'intensity' => 'Moderate',
                            'notes' => 'Verified class roll-call by ' . $user['name'],
                            'verified_by' => (int)$user['id'],
                        ]);
                        $count++;
                    }
                }
            }
            flash('ok', "Class roll-call logged! Added $dur mins ($title) to $count members' training logs.");
            redirect('/admin');
        }
    }

    $allUsers = users_list();
    $memberData = [];
    foreach ($allUsers as $st) {
        $sid = (int)$st['id'];
        $overallStats = overall_progress_stats($sid);
        $gCtx = user_grade_context($st['belt_rank']);
        $curStats = grade_progress_stats($sid, $gCtx['current_slug']);
        $nextStats = grade_progress_stats($sid, $gCtx['next_slug']);
        $fields = user_fields($sid);
        $fStats = user_fight_stats($sid);
        $tStats = user_training_stats($sid);
        $pSum = user_performance_summary($sid);
        $readiness = user_grading_readiness($st, $fields);
        $wwcc = wwcc_status($st);
        $memberData[] = [
            'user' => $st,
            'stats' => $overallStats,
            'gradeCtx' => $gCtx,
            'curStats' => $curStats,
            'nextStats' => $nextStats,
            'fields' => $fields,
            'fightStats' => $fStats,
            'trainStats' => $tStats,
            'perfSummary' => $pSum,
            'readiness' => $readiness,
            'wwcc' => $wwcc,
        ];
    }
    $pendingRoleRequests = user_is_admin($user) ? role_requests_pending() : [];
    render('admin', [
        'title' => 'Sensei & Admin Portal — Dojo Roster',
        'user' => $user,
        'students' => $memberData,
        'pendingRoleRequests' => $pendingRoleRequests,
        'kioskFeedback' => kiosk_feedback_recent(25),
        'globalKioskPin' => global_kiosk_pin(),
    ]);
    exit;
}

// Administrator Whitelabel Settings, Backups & Updates
if ($path === '/admin/settings') {
    $admin = require_admin();
    $repoRoot = dirname(APP_ROOT);

    if ($post) {
        csrf_check();
        $act = $_POST['action'] ?? '';

        if ($act === 'save_settings') {
            $textKeys = [
                'club_name', 'club_kanji', 'club_wordmark_main', 'club_wordmark_sub',
                'club_badge', 'portal_title', 'club_location', 'club_affiliation',
                'cert_prefix', 'accent_color', 'kakuin_label', 'hero_eyebrow',
                'hero_headline', 'hero_lede', 'exam_card_title', 'exam_card_body',
                'footer_note', 'contact_email',
                'portal_locale', 'term_venue', 'term_instructor', 'term_instructors', 'term_floor', 'term_member', 'term_members', 'nav_curriculum', 'nav_club_menu', 'nav_store', 'nav_kiosk', 'nav_instructor_portal',
            ];
            foreach ($textKeys as $k) {
                if (isset($_POST[$k])) {
                    $val = trim((string)$_POST[$k]);
                    if ($k === 'cert_prefix') {
                        $val = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $val));
                        if ($val === '') $val = 'JCM';
                    }
                    if ($k === 'accent_color' && !preg_match('/^#[0-9A-Fa-f]{6}$/', $val)) {
                        $val = '#1B2A4A';
                    }
                    portal_setting_set($k, $val);
                }
            }

            $imageFields = [
                ['kakuin_file', 'kakuin_image_path', 'reset_kakuin', 'club_kakuin'],
                ['sensei_hanko_file', 'sensei_hanko_default_path', 'reset_sensei_hanko', 'club_sensei_hanko'],
                ['club_emblem_file', 'club_emblem_path', 'reset_emblem', 'club_emblem'],
                ['landing_poster_file', 'landing_poster_path', 'reset_poster', 'club_poster'],
            ];
            foreach ($imageFields as [$fileInput, $settingKey, $resetKey, $prefix]) {
                if (!empty($_POST[$resetKey])) {
                    portal_setting_set($settingKey, '');
                } elseif (!empty($_FILES[$fileInput]['tmp_name']) && is_uploaded_file($_FILES[$fileInput]['tmp_name'])) {
                    $up = handle_seal_upload($_FILES[$fileInput], $prefix);
                    if ($up['ok']) {
                        portal_setting_set($settingKey, $up['path']);
                    } else {
                        flash('error', "Image upload ($fileInput) error: " . $up['error']);
                    }
                }
            }

            log_event('admin_settings_updated', (int)$admin['id'], 'Updated whitelabel club settings');
            flash('ok', 'Club settings and branding saved.');
            redirect('/admin/settings');
        }

        if ($act === 'download_backup') {
            $dbPath = APP_ROOT . '/data/taekwondo.sqlite';
            if (!is_file($dbPath)) {
                flash('error', 'Database file not found.');
                redirect('/admin/settings');
            }
            $tmpBackup = sys_get_temp_dir() . '/judo_backup_' . date('Ymd_His') . '_' . bin2hex(random_bytes(3)) . '.sqlite';
            try {
                $escaped = str_replace("'", "''", $tmpBackup);
                db()->exec("VACUUM INTO '$escaped'");
            } catch (Throwable $e) {
                copy($dbPath, $tmpBackup);
            }
            $dlName = strtolower(club_cert_prefix()) . '-backup-' . date('Ymd-His') . '.sqlite';
            header('Content-Type: application/x-sqlite3');
            header('Content-Disposition: attachment; filename="' . $dlName . '"');
            header('Content-Length: ' . filesize($tmpBackup));
            readfile($tmpBackup);
            @unlink($tmpBackup);
            exit;
        }

        if ($act === 'upload_update_zip') {
            if (!class_exists('ZipArchive')) {
                flash('error', 'ZipArchive extension is not available on this server.');
                redirect('/admin/settings');
            }
            $file = $_FILES['update_zip'] ?? null;
            if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
                flash('error', 'Please select a valid .zip update package.');
                redirect('/admin/settings');
            }
            // Pre-update backup
            $backupDir = $repoRoot . '/backups';
            if (!is_dir($backupDir)) @mkdir($backupDir, 0755, true);
            $backupFile = $backupDir . '/pre-update-' . date('Ymd-His') . '.sqlite';
            try {
                $escaped = str_replace("'", "''", $backupFile);
                db()->exec("VACUUM INTO '$escaped'");
            } catch (Throwable $e) {
                @copy(APP_ROOT . '/data/taekwondo.sqlite', $backupFile);
            }

            $zip = new ZipArchive();
            if ($zip->open($file['tmp_name']) !== true) {
                flash('error', 'Could not open the uploaded ZIP archive.');
                redirect('/admin/settings');
            }

            // Detect common single top-level directory prefix
            $entries = [];
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = str_replace('\\', '/', $zip->getNameIndex($i));
                if ($name === '' || str_contains($name, '../') || str_starts_with($name, '/')) {
                    $zip->close();
                    flash('error', 'Update archive rejected: unsafe path detected.');
                    redirect('/admin/settings');
                }
                $entries[] = $name;
            }
            $stripPrefix = '';
            if (!empty($entries)) {
                $firstSlash = strpos($entries[0], '/');
                if ($firstSlash !== false) {
                    $cand = substr($entries[0], 0, $firstSlash + 1);
                    $allMatch = true;
                    foreach ($entries as $en) {
                        if (!str_starts_with($en, $cand)) { $allMatch = false; break; }
                    }
                    if ($allMatch && !in_array($cand, ['portal/', 'backups/'], true)) {
                        $stripPrefix = $cand;
                    }
                }
            }

            $protectedPrefixes = [
                'portal/data/', 'portal/.env', '.env', 'portal/assets/img/uploads/',
                'portal/assets/uploads/', 'portal/videos/', 'portal/posters/',
                'backups/', '.git/',
            ];
            $updatedCount = 0;
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $rawName = str_replace('\\', '/', $zip->getNameIndex($i));
                $rel = ($stripPrefix !== '' && str_starts_with($rawName, $stripPrefix))
                    ? substr($rawName, strlen($stripPrefix))
                    : $rawName;
                if ($rel === '' || str_ends_with($rel, '/')) continue;
                $skip = false;
                foreach ($protectedPrefixes as $pp) {
                    if (str_starts_with($rel, $pp) || $rel === $pp) { $skip = true; break; }
                }
                if ($skip) continue;

                $destPath = $repoRoot . '/' . $rel;
                $destDir = dirname($destPath);
                if (!is_dir($destDir)) @mkdir($destDir, 0755, true);
                $stream = $zip->getStream($zip->getNameIndex($i));
                if ($stream) {
                    $out = @fopen($destPath, 'wb');
                    if ($out) {
                        stream_copy_to_stream($stream, $out);
                        fclose($out);
                        $updatedCount++;
                    }
                    fclose($stream);
                }
            }
            $zip->close();

            $newVerFile = $repoRoot . '/VERSION';
            $newVer = is_readable($newVerFile) ? trim((string)file_get_contents($newVerFile)) : APP_VERSION;
            log_event('system_updated', (int)$admin['id'], "Applied ZIP update ($updatedCount files, version $newVer)");
            flash('ok', "Update applied ($updatedCount files updated; pre-update backup saved). Current version: v$newVer.");
            redirect('/admin/settings');
        }
    }

    $dbPath = APP_ROOT . '/data/judo.sqlite';
    $dbBytes = is_file($dbPath) ? filesize($dbPath) : 0;
    $sysInfo = [
        'php_version' => PHP_VERSION,
        'zip_enabled' => class_exists('ZipArchive'),
        'db_size' => $dbBytes > 1048576 ? round($dbBytes / 1048576, 2) . ' MB' : round($dbBytes / 1024, 1) . ' KB',
        'has_git' => is_dir($repoRoot . '/.git'),
    ];
    render('admin_settings', [
        'title' => 'Club & Whitelabel Settings',
        'user' => $admin,
        'settings' => club_settings(),
        'sysInfo' => $sysInfo,
    ]);
    exit;
}

// Sensei Inspect & Evaluate Member Checklist
if (preg_match('#^/admin/student/(\d+)$#', $path, $m)) {
    require_sensei();
    $studentId = (int)$m[1];
    $student = user_find_by_id($studentId);
    if (!$student) {
        render('error', ['title' => 'Member Not Found', 'message' => 'The member profile could not be found.']);
        exit;
    }

    if ($post && ($_POST['action'] ?? '') === 'import_passport') {
        csrf_check();
        if (!empty($_FILES['passport_file']['tmp_name']) && is_uploaded_file($_FILES['passport_file']['tmp_name'])) {
            $rawJson = file_get_contents($_FILES['passport_file']['tmp_name']);
            $decoded = json_decode((string)$rawJson, true);
            if (is_array($decoded)) {
                $res = passport_import_json($studentId, $decoded, (int)$user['id']);
                flash('ok', "Passport imported for {$student['name']}: {$res['progress']} items, {$res['fights']} fights, {$res['logs']} training logs, {$res['metrics']} performance metrics.");
            } else {
                flash('error', 'Invalid JSON passport file.');
            }
        }
        redirect('/admin/student/' . $studentId);
    }

    $progress = user_progress_all($studentId);
    $fields = user_fields($studentId);
    $allGrades = grades();
    $certs = user_certifications($studentId);
    $overallStats = overall_progress_stats($studentId);
    $gradeCtx = user_grade_context($student['belt_rank']);
    $currentGradeStats = grade_progress_stats($studentId, $gradeCtx['current_slug']);
    $nextGradeStats = grade_progress_stats($studentId, $gradeCtx['next_slug']);
    $fightStats = user_fight_stats($studentId);
    $trainStats = user_training_stats($studentId);
    $perfSummary = user_performance_summary($studentId);
    $readiness = user_grading_readiness($student, $fields);
    $wwcc = wwcc_status($student);

    render('admin_student', [
        'title' => 'Evaluate: ' . $student['name'],
        'user' => $user,
        'student' => $student,
        'progress' => $progress,
        'fields' => $fields,
        'grades' => $allGrades,
        'certs' => $certs,
        'overallStats' => $overallStats,
        'gradeCtx' => $gradeCtx,
        'currentGradeStats' => $currentGradeStats,
        'nextGradeStats' => $nextGradeStats,
        'fightStats' => $fightStats,
        'trainStats' => $trainStats,
        'perfSummary' => $perfSummary,
        'readiness' => $readiness,
        'wwcc' => $wwcc,
    ]);
    exit;
}

// Sensei Official Check-off or Requirement Fail Feedback
if (preg_match('#^/admin/student/(\d+)/toggle$#', $path, $m)) {
    require_sensei();
    if (!$post) redirect('/admin/student/' . $m[1]);
    csrf_check();
    $studentId = (int)$m[1];
    $itemKey = trim($_POST['item_key'] ?? '');
    $done = !empty($_POST['done']);
    $status = $_POST['status'] ?? ($done ? 'passed' : 'clear');
    $notes = trim($_POST['notes'] ?? '');

    if ($itemKey !== '') {
        if ($status === 'failed') {
            progress_toggle($studentId, $itemKey, false, 'sensei', (int)$user['id'], $notes ?: 'Requires revision before resit.', 'failed');
            log_event('sensei_item_failed', $studentId, "Item failed: $itemKey ($notes) by Sensei #" . $user['id'], (int)$user['id']);
        } elseif ($status === 'passed' || $done) {
            progress_toggle($studentId, $itemKey, true, 'sensei', (int)$user['id'], $notes ?: null, 'passed');
            log_event('sensei_signoff', $studentId, "Item verified: $itemKey by Sensei #" . $user['id'], (int)$user['id']);
        } else {
            progress_toggle($studentId, $itemKey, false, 'sensei', (int)$user['id'], null, 'passed');
            log_event('sensei_clear', $studentId, "Item cleared: $itemKey by Sensei #" . $user['id'], (int)$user['id']);
        }
    }

    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) || (isset($_SERVER['CONTENT_TYPE']) && str_contains($_SERVER['CONTENT_TYPE'], 'json'))) {
        header('Content-Type: application/json');
        echo json_encode(['ok' => true, 'done' => $done, 'status' => $status]);
        exit;
    }

    redirect('/admin/student/' . $studentId);
    exit;
}

// Sensei Bulk Verify Entire Grade
if (preg_match('#^/admin/student/(\d+)/verify-grade$#', $path, $m)) {
    require_sensei();
    if (!$post) redirect('/admin/student/' . $m[1]);
    csrf_check();
    $studentId = (int)$m[1];
    $gradeSlug = trim($_POST['grade_slug'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $allGrades = grades();
    if ($gradeSlug !== '' && isset($allGrades[$gradeSlug])) {
        $count = grade_sensei_verify_all($studentId, $gradeSlug, (int)$user['id'], $notes ?: null);
        log_event('sensei_grade_verify_all', $studentId, "Bulk verified {$allGrades[$gradeSlug]['name']} ($count items) by Sensei #" . $user['id'], (int)$user['id']);
        flash('ok', "Sensei verified all $count requirements in {$allGrades[$gradeSlug]['name']}. You can now adjust individual item notes if needed.");
    }
    redirect('/admin/student/' . $studentId . '#grade-' . urlencode($gradeSlug));
    exit;
}

// Admin Sensei Role Approval (/admin/sensei-approval)
if ($path === '/admin/sensei-approval' && $post) {
    $admin = require_admin();
    csrf_check();
    $reqId = (int)($_POST['request_id'] ?? 0);
    $decision = ($_POST['decision'] ?? '') === 'approve';
    $resolved = role_request_resolve($reqId, (int)$admin['id'], $decision);
    if ($resolved) {
        log_event($decision ? 'sensei_role_approved' : 'sensei_role_declined', (int)$resolved['user_id'], 'By Admin #' . $admin['id'], (int)$admin['id']);
        flash('ok', $decision ? 'Sensei/Instructor promotion approved.' : 'Sensei/Instructor promotion request declined.');
    }
    redirect('/admin');
}

// Sensei / Admin Update Member Profile, Role, Sensei Classification, Medical & Contest Pathway Points
if (preg_match('#^/admin/student/(\d+)/fields$#', $path, $m)) {
    require_sensei();
    if (!$post) redirect('/admin/student/' . $m[1]);
    csrf_check();
    $studentId = (int)$m[1];

    user_field_set($studentId, 'pathway', $_POST['pathway'] ?? 'competition');
    user_field_set($studentId, 'points', trim($_POST['points'] ?? '0'));
    user_field_set($studentId, 'dojo', trim($_POST['dojo'] ?? club_setting('club_name')));
    user_field_set($studentId, 'notes', trim($_POST['notes'] ?? ''));

    $discRanks = [];
    foreach (supported_disciplines() as $dk => $dl) {
        $val = trim($_POST['disc_rank_' . $dk] ?? '');
        if ($val !== '') $discRanks[$dk] = $val;
    }

    $weightVal = parse_positive_float($_POST['current_weight_kg'] ?? null);
    $targetWeightClass = trim((string)($_POST['target_weight_class'] ?? ''));
    $credParsed = parse_credentials_post($studentId);
    foreach ($credParsed['errors'] as $credErr) {
        flash('error', $credErr);
    }

    $profileUpdates = [
        'dob' => trim($_POST['dob'] ?? '') ?: null,
        'age_group' => $_POST['age_group'] ?? 'Adults (Senior)',
        'belt_rank' => trim($_POST['belt_rank'] ?? ($student['belt_rank'] ?? 'white')) ?: 'white',
        'mon_rank' => trim($_POST['mon_rank'] ?? ''),
        'rank_credentials' => $credParsed['summary'],
        'credentials_json' => $credParsed['json'],
        'discipline' => trim($_POST['discipline'] ?? 'judo'),
        'discipline_ranks' => !empty($discRanks) ? json_encode($discRanks, JSON_UNESCAPED_UNICODE) : null,
        'current_weight_kg' => $weightVal,
        'target_weight_class' => $targetWeightClass !== '' ? $targetWeightClass : null,
        'emergency_contact_name' => trim($_POST['emergency_contact_name'] ?? ''),
        'emergency_contact_phone' => trim($_POST['emergency_contact_phone'] ?? ''),
        'medical_notes' => trim($_POST['medical_notes'] ?? ''),
        'tora_ryu_start_date' => trim($_POST['tora_ryu_start_date'] ?? '') ?: null,
        'judo_start_date' => trim($_POST['judo_start_date'] ?? '') ?: null,
        'previous_senseis' => trim($_POST['previous_senseis'] ?? '') ?: null,
        'profile_notes' => trim($_POST['profile_notes'] ?? '') ?: null,
    ];

    $newPinVal = trim($_POST['kiosk_pin'] ?? '');
    if (!empty($_POST['clear_kiosk_pin'])) {
        $profileUpdates['kiosk_pin'] = '';
        $effectivePinPresent = false;
    } elseif ($newPinVal !== '') {
        $profileUpdates['kiosk_pin'] = kiosk_pin_hash($newPinVal);
        $effectivePinPresent = true;
    } else {
        $effectivePinPresent = !empty($student['kiosk_pin']);
    }

    if (user_is_admin($user) || user_is_sensei($user)) {
        if (isset($_POST['role']) && user_is_admin($user)) {
            $profileUpdates['role'] = $_POST['role'];
        }
        $isSenseiFlag = !empty($_POST['is_sensei']) || (($_POST['role'] ?? '') === 'sensei') ? 1 : 0;
        if (user_is_admin($user)) {
            $profileUpdates['is_sensei'] = $isSenseiFlag;
        } elseif ($isSenseiFlag === 1 && empty($student['is_sensei']) && ($student['role'] ?? '') !== 'sensei') {
            if (role_request_create($studentId, (int)$user['id'], 'is_sensei')) {
                log_event('sensei_role_requested', $studentId, 'Requested by Sensei #' . $user['id'], (int)$user['id']);
                flash('info', 'Sensei/Instructor promotion request submitted for Admin approval.');
            } else {
                flash('info', 'A Sensei/Instructor promotion request is already pending Admin approval for this member.');
            }
        }
        $profileUpdates['sensei_type'] = $_POST['sensei_type'] ?? null;
        $groups = $_POST['teaching_groups'] ?? [];
        $profileUpdates['teaching_groups'] = is_array($groups) ? implode(', ', $groups) : trim((string)$groups);
        $profileUpdates['wwcc_number'] = trim($_POST['wwcc_number'] ?? '');
        $profileUpdates['wwcc_expiry'] = trim($_POST['wwcc_expiry'] ?? '');
        $kioskLoginEnabled = !empty($_POST['kiosk_login_enabled']) ? 1 : 0;
        if ($kioskLoginEnabled && !$effectivePinPresent) {
            flash('error', 'Please enter a Kiosk PIN before enabling Kiosk Unlock & Auto-Login.');
            $kioskLoginEnabled = 0;
        } elseif ($kioskLoginEnabled && $newPinVal !== '' && ($dupErr = kiosk_pin_is_duplicate($newPinVal, $studentId)) !== null) {
            flash('error', $dupErr);
            $kioskLoginEnabled = 0;
        }
        $profileUpdates['kiosk_login_enabled'] = $kioskLoginEnabled;
    }

    if (!empty($_POST['remove_photo'])) {
        $profileUpdates['photo_path'] = null;
    }
    if (!empty($_FILES['photo_file']['tmp_name']) && is_uploaded_file($_FILES['photo_file']['tmp_name'])) {
        $uploaded = handle_seal_upload($_FILES['photo_file'], 'avatar_' . $studentId);
        if ($uploaded['ok']) {
            $profileUpdates['photo_path'] = $uploaded['path'];
        } else {
            flash('error', 'Profile photo upload error: ' . $uploaded['error']);
        }
    }

    $prevWeight = user_latest_weight_kg($studentId);
    user_update_profile($studentId, $profileUpdates);
    if ($weightVal !== null && ($prevWeight === null || abs($weightVal - $prevWeight) >= 0.01)) {
        performance_metric_add($studentId, [
            'recorded_date' => date('Y-m-d'),
            'category' => 'Body Composition',
            'metric_name' => 'Body Weight',
            'value' => $weightVal,
            'unit' => 'kg',
            'notes' => 'Updated by Sensei/Trainer',
        ], (int)$user['id']);
    }

    flash('ok', 'Member profile, emergency/medical details, Mon rank, and Contest Pathway points updated.');
    redirect('/admin/student/' . $studentId);
    exit;
}

// Sensei Bulk Verify Entire Grade
if (preg_match('#^/admin/student/(\d+)/verify-grade$#', $path, $m)) {
    require_sensei();
    if (!$post) redirect('/admin/student/' . $m[1]);
    csrf_check();
    $studentId = (int)$m[1];
    $gradeSlug = trim($_POST['grade_slug'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $allGrades = grades();
    if ($gradeSlug !== '' && isset($allGrades[$gradeSlug])) {
        $count = grade_sensei_verify_all($studentId, $gradeSlug, (int)$user['id'], $notes ?: null);
        log_event('sensei_grade_verify_all', $studentId, "Bulk verified {$allGrades[$gradeSlug]['name']} ($count items) by Sensei #" . $user['id'], (int)$user['id']);
        flash('ok', "Sensei verified all $count requirements in {$allGrades[$gradeSlug]['name']}. You can now adjust individual item notes if needed.");
    }
    redirect('/admin/student/' . $studentId . '#grade-' . urlencode($gradeSlug));
    exit;
}

// Sensei Record Grading Assessment (Pass Standard, Pass Advanced, Mon Rank, or Fail / Resit Required)
if (preg_match('#^/admin/student/(\d+)/promote$#', $path, $m)) {
    require_sensei();
    if (!$post) redirect('/admin/student/' . $m[1]);
    csrf_check();
    $studentId = (int)$m[1];
    $gradeSlug = trim($_POST['grade_slug'] ?? '');
    $grade = grade_get($gradeSlug);

    if (!$grade) {
        flash('error', 'Invalid grade selected for assessment.');
        redirect('/admin/student/' . $studentId);
    }

    $outcome = $_POST['outcome'] ?? 'passed';
    $isAdvanced = !empty($_POST['is_advanced']) && ($outcome === 'passed');
    $monRank = trim($_POST['mon_rank'] ?? '');
    $kataPerformed = trim($_POST['kata_performed'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $failureDetails = trim($_POST['failure_details'] ?? '');
    $assessmentDate = trim($_POST['assessment_date'] ?? '');

    if ($outcome === 'failed' && $failureDetails === '') {
        flash('error', 'When recording a failed grading attempt, please provide a detailed explanation so the student knows what to work on for their resit.');
        redirect('/admin/student/' . $studentId);
    }

    $beltLabel = $grade['belt'] . ($monRank !== '' ? " · $monRank" : '') . ($isAdvanced ? ' (Advanced)' : '');
    $code = grade_assess(
        $studentId,
        $gradeSlug,
        $beltLabel,
        (int)$user['id'],
        $user['name'],
        $outcome,
        $isAdvanced,
        $kataPerformed ?: null,
        $notes ?: null,
        $failureDetails ?: null,
        $assessmentDate ?: null,
        $monRank ?: null
    );

    if ($outcome === 'failed') {
        flash('info', "Grading assessment recorded as Not Yet Competent / Resit Required ($code). Detailed examiner feedback has been saved to the student's record.");
    } elseif ($outcome === 'standard_pass') {
        flash('ok', "Standard Grade Promotion confirmed ($code)! Feedback on the Advanced Kata component has been recorded for future development.");
    } else {
        flash('ok', "Promotion confirmed! Certificate code $code (" . ($isAdvanced ? 'Advanced Grade' : 'Standard Grade') . ") issued and sealed.");
    }
    redirect('/admin/student/' . $studentId);
    exit;
}

// Sensei Bulk Verify Entire Grade
if (preg_match('#^/admin/student/(\d+)/verify-grade$#', $path, $m)) {
    require_sensei();
    if (!$post) redirect('/admin/student/' . $m[1]);
    csrf_check();
    $studentId = (int)$m[1];
    $gradeSlug = trim($_POST['grade_slug'] ?? '');
    $notes = trim($_POST['notes'] ?? '');
    $allGrades = grades();
    if ($gradeSlug !== '' && isset($allGrades[$gradeSlug])) {
        $count = grade_sensei_verify_all($studentId, $gradeSlug, (int)$user['id'], $notes ?: null);
        log_event('sensei_grade_verify_all', $studentId, "Bulk verified {$allGrades[$gradeSlug]['name']} ($count items) by Sensei #" . $user['id'], (int)$user['id']);
        flash('ok', "Sensei verified all $count requirements in {$allGrades[$gradeSlug]['name']}. You can now adjust individual item notes if needed.");
    }
    redirect('/admin/student/' . $studentId . '#grade-' . urlencode($gradeSlug));
    exit;
}

// Sensei / Admin Invite Member or Instructor
if ($path === '/admin/invite') {
    require_sensei();
    $error = null;
    $inviteLink = null;
    if ($post) {
        csrf_check();
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = trim($_POST['role'] ?? 'member');
        if (!in_array($role, ['member', 'sensei', 'admin'], true)) $role = 'member';
        if ($role === 'admin' && !user_is_admin($user)) $role = 'sensei';

        $isSenseiFlag = ($role === 'sensei' || !empty($_POST['is_sensei'])) ? 1 : 0;
        $senseiType = $isSenseiFlag ? ($_POST['sensei_type'] ?? 'coach') : null;
        $groups = $_POST['teaching_groups'] ?? [];
        $teachingGroups = $isSenseiFlag ? (is_array($groups) ? implode(', ', $groups) : trim((string)$groups)) : null;
        $belt = trim($_POST['belt_rank'] ?? 'white');

        $existingUser = user_find_by_email($email);
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please provide a valid name and email address.';
        } elseif ($existingUser && !in_array($existingUser['role'], ['store', 'event_guest'], true)) {
            $error = 'A grading portal user with that email already exists in the dojo database.';
        } else {
            if ($existingUser) {
                // Upgrade existing store/event_guest account into grading portal while keeping their orders/registrations
                $token = bin2hex(random_bytes(20));
                $expires = (new DateTimeImmutable('+14 days', new DateTimeZone('UTC')))->format('Y-m-d H:i:s');
                db()->prepare("UPDATE users SET name = ?, role = ?, is_sensei = ?, sensei_type = ?, teaching_groups = ?, belt_rank = ?, invite_token = ?, invite_expires = ? WHERE id = ?")
                    ->execute([$name, $role, $isSenseiFlag, $senseiType, $teachingGroups, $belt, $token, $expires, (int)$existingUser['id']]);
                $invited = user_find_by_id((int)$existingUser['id']);
            } else {
                $invited = user_create_invite($name, $email, $role, $belt, $isSenseiFlag, $senseiType, $teachingGroups);
            }
            $credParsed = parse_credentials_post((int)$invited['id']);
            foreach ($credParsed['errors'] as $credErr) {
                flash('error', $credErr);
            }
            user_update_profile((int)$invited['id'], [
                'dob' => trim($_POST['dob'] ?? '') ?: null,
                'age_group' => $_POST['age_group'] ?? 'Adults (Senior)',
                'mon_rank' => trim($_POST['mon_rank'] ?? ''),
                'rank_credentials' => $credParsed['summary'],
                'credentials_json' => $credParsed['json'],
                'wwcc_number' => trim($_POST['wwcc_number'] ?? ''),
            ]);
            $inviteLink = url('/invite/' . $invited['invite_token']);
            log_event('user_invited', (int)$invited['id'], "Invited as $role by #" . $user['id'], (int)$user['id']);
            flash('ok', $existingUser ? 'Upgrade invitation generated for existing Store/Event account!' : 'Invitation generated! Copy the link below to send to the member or sensei.');
        }
    }
    render('admin_invite', ['title' => 'Invite Member or Sensei', 'user' => $user, 'error' => $error, 'inviteLink' => $inviteLink]);
    exit;
}

// 404 Fallback
http_response_code(404);
render('error', ['title' => 'Page Not Found', 'message' => 'The requested page does not exist.']);
exit;

// ---- Helpers ---------------------------------------------------------------

function handle_credential_upload(array $file, string $prefix): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Credential upload failed with code ' . ($file['error'] ?? -1)];
    }
    if (($file['size'] ?? 0) > 10 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Credential file must be under 10 MB.'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
        'application/pdf' => 'pdf',
    ];
    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Credential attachments must be PNG, JPG, WEBP, or PDF files.'];
    }
    $ext = $allowed[$mime];
    $dir = APP_ROOT . '/data/uploads';
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $filename = $prefix . '_' . substr(bin2hex(random_bytes(8)), 0, 16) . '.' . $ext;
    $dest = $dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Could not save uploaded credential file.'];
    }
    @chmod($dest, 0644);
    return ['ok' => true, 'path' => 'private/uploads/' . $filename];
}

function parse_credentials_post(int $userId): array {
    $descriptions = is_array($_POST['cred_description'] ?? null) ? $_POST['cred_description'] : [];
    $awardedDates = is_array($_POST['cred_awarded_date'] ?? null) ? $_POST['cred_awarded_date'] : [];
    $refreshDates = is_array($_POST['cred_refresh_date'] ?? null) ? $_POST['cred_refresh_date'] : [];
    $jaIjfFlags = is_array($_POST['cred_ja_ijf_required'] ?? null) ? $_POST['cred_ja_ijf_required'] : [];
    $existingFiles = is_array($_POST['cred_existing_file'] ?? null) ? $_POST['cred_existing_file'] : [];
    $removeFiles = is_array($_POST['cred_remove_file'] ?? null) ? $_POST['cred_remove_file'] : [];
    $uploadedNames = is_array($_FILES['cred_file']['name'] ?? null) ? $_FILES['cred_file']['name'] : [];

    $keys = array_unique(array_merge(
        array_keys($descriptions),
        array_keys($existingFiles),
        array_keys($uploadedNames)
    ));

    $items = [];
    $errors = [];
    foreach ($keys as $idx) {
        $desc = trim((string)($descriptions[$idx] ?? ''));
        $awarded = trim((string)($awardedDates[$idx] ?? ''));
        $refresh = trim((string)($refreshDates[$idx] ?? ''));
        $jaIjf = !empty($jaIjfFlags[$idx]);
        $removeFile = !empty($removeFiles[$idx]);

        $filePath = '';
        if (!$removeFile) {
            $cand = trim((string)($existingFiles[$idx] ?? ''));
            if ($cand !== '' && (str_starts_with($cand, 'img/uploads/') || str_starts_with($cand, 'private/uploads/')) && !str_contains($cand, '..')) {
                $filePath = $cand;
            }
        }

        if (!empty($_FILES['cred_file']['tmp_name'][$idx]) && is_uploaded_file($_FILES['cred_file']['tmp_name'][$idx])) {
            $singleFile = [
                'name' => $_FILES['cred_file']['name'][$idx] ?? '',
                'type' => $_FILES['cred_file']['type'][$idx] ?? '',
                'tmp_name' => $_FILES['cred_file']['tmp_name'][$idx] ?? '',
                'error' => $_FILES['cred_file']['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
                'size' => $_FILES['cred_file']['size'][$idx] ?? 0,
            ];
            $up = handle_credential_upload($singleFile, 'cred_' . $userId);
            if ($up['ok']) {
                $filePath = $up['path'];
            } else {
                $errors[] = $up['error'];
            }
        }

        if ($desc === '' && $filePath === '') {
            continue;
        }
        $items[] = [
            'description' => $desc,
            'awarded_date' => $awarded,
            'refresh_date' => $refresh,
            'ja_ijf_required' => $jaIjf,
            'file_path' => $filePath,
        ];
    }

    return [
        'items' => $items,
        'summary' => user_credentials_summary($items),
        'json' => !empty($items) ? json_encode($items, JSON_UNESCAPED_UNICODE) : null,
        'errors' => $errors,
    ];
}

function handle_seal_upload(array $file, string $prefix): array {
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Upload failed with code ' . ($file['error'] ?? -1)];
    }
    if (($file['size'] ?? 0) > 2 * 1024 * 1024) {
        return ['ok' => false, 'error' => 'Image file must be under 2 MB.'];
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $allowed = [
        'image/png' => 'png',
        'image/jpeg' => 'jpg',
        'image/webp' => 'webp',
    ];
    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Only PNG, JPG, or WEBP images are allowed.'];
    }
    $ext = $allowed[$mime];
    $isPrivate = str_starts_with($prefix, 'hanko_') || str_starts_with($prefix, 'sig_');
    $dir = $isPrivate ? (APP_ROOT . '/data/uploads') : (APP_ROOT . '/assets/img/uploads');
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $filename = $prefix . '_' . substr(bin2hex(random_bytes(8)), 0, 16) . '.' . $ext;
    $dest = $dir . '/' . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        return ['ok' => false, 'error' => 'Could not save uploaded file.'];
    }
    @chmod($dest, 0644);
    return ['ok' => true, 'path' => ($isPrivate ? 'private/uploads/' : 'img/uploads/') . $filename];
}

function stream_video_file(string $path, string $mime, string $downloadName, bool $inline = true): never {
    if (!is_file($path)) {
        http_response_code(404);
        echo 'Not found.';
        exit;
    }
    $size = filesize($path);
    $start = 0;
    $end = $size - 1;

    header('Content-Type: ' . $mime);
    header('Accept-Ranges: bytes');
    header('Cache-Control: private, max-age=3600');
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . rawurlencode($downloadName) . '"');
    header('X-Content-Type-Options: nosniff');

    if (isset($_SERVER['HTTP_RANGE']) && preg_match('/bytes=(\d*)-(\d*)/', $_SERVER['HTTP_RANGE'], $m)) {
        if ($m[1] !== '') {
            $start = (int)$m[1];
            $end = $m[2] !== '' ? min((int)$m[2], $size - 1) : $size - 1;
        } elseif ($m[2] !== '') {
            $start = max(0, $size - (int)$m[2]);
        }
        if ($start > $end || $start >= $size) {
            http_response_code(416);
            header("Content-Range: bytes */$size");
            exit;
        }
        http_response_code(206);
        header("Content-Range: bytes $start-$end/$size");
    }

    header('Content-Length: ' . ($end - $start + 1));
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'HEAD') exit;

    @set_time_limit(0);
    while (ob_get_level()) ob_end_clean();
    $fh = fopen($path, 'rb');
    fseek($fh, $start);
    $left = $end - $start + 1;
    while ($left > 0 && !feof($fh) && !connection_aborted()) {
        $chunk = fread($fh, min(1048576, $left));
        if ($chunk === false) break;
        echo $chunk;
        flush();
        $left -= strlen($chunk);
    }
    fclose($fh);
    exit;
}
