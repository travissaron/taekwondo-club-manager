<?php
/**
 * Dolibarr REST API & Stripe Payment Link Client for Judo Tora Ryu Store
 */
declare(strict_types=1);

function dolibarr_config(): array {
    $mode = portal_setting_get('dolibarr_mode', env('DOLIBARR_MODE', 'test')) ?: 'test';
    if ($mode === 'prod') {
        $url = portal_setting_get('dolibarr_prod_url', env('DOLIBARR_PROD_URL', ''));
        $key = portal_setting_get('dolibarr_prod_key', env('DOLIBARR_PROD_KEY', ''));
    } else {
        $url = portal_setting_get('dolibarr_test_url', env('DOLIBARR_TEST_URL', ''));
        $key = portal_setting_get('dolibarr_test_key', env('DOLIBARR_TEST_KEY', ''));
    }
    return [
        'mode' => $mode,
        'url' => rtrim((string)$url, '/'),
        'key' => trim((string)$key),
        'configured' => ($url !== '' && $key !== ''),
    ];
}

function dolibarr_api_request(string $method, string $endpoint, ?array $payload = null): array {
    $cfg = dolibarr_config();
    if (!$cfg['configured']) {
        return ['ok' => false, 'status' => 0, 'error' => 'Dolibarr API credentials not configured.'];
    }
    $url = $cfg['url'] . '/api/index.php/' . ltrim($endpoint, '/');
    $ch = curl_init($url);
    $headers = [
        'DOLAPIKEY: ' . $cfg['key'],
        'Accept: application/json',
    ];
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 15,
        CURLOPT_CUSTOMREQUEST => strtoupper($method),
    ];
    if ($payload !== null) {
        $headers[] = 'Content-Type: application/json';
        $opts[CURLOPT_POSTFIELDS] = json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
    $opts[CURLOPT_HTTPHEADER] = $headers;
    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($raw === false) {
        return ['ok' => false, 'status' => 0, 'error' => 'cURL error: ' . $err];
    }
    $decoded = json_decode($raw, true);
    if ($httpCode >= 200 && $httpCode < 300) {
        return ['ok' => true, 'status' => $httpCode, 'data' => $decoded];
    }
    $msg = is_array($decoded) && isset($decoded['error']['message']) ? $decoded['error']['message'] : ("HTTP $httpCode");
    return ['ok' => false, 'status' => $httpCode, 'error' => $msg, 'raw' => $raw];
}

function dolibarr_product_id_col(?string $mode = null): string {
    $m = $mode ?? (dolibarr_config()['mode'] ?? 'test');
    return ($m === 'prod') ? 'dolibarr_prod_product_id' : 'dolibarr_test_product_id';
}

function dolibarr_disable_product(array $product): void {
    $cfg = dolibarr_config();
    if (!$cfg['configured']) return;
    $col = dolibarr_product_id_col($cfg['mode']);
    $doliId = (int)($product[$col] ?? $product['dolibarr_product_id'] ?? 0);
    if ($doliId > 0) {
        dolibarr_api_request('PUT', "products/$doliId", ['status' => 0, 'status_buy' => 0]);
    }
}

function dolibarr_push_products(): array {
    $cfg = dolibarr_config();
    $col = dolibarr_product_id_col($cfg['mode']);
    $db = db();
    $rows = $db->query("SELECT * FROM store_products WHERE active = 1 AND ($col IS NULL OR $col = 0)")->fetchAll();
    $pushed = 0;
    $errors = [];
    foreach ($rows as $p) {
        $isRec = ($p['billing_type'] === 'recurring');
        $ref = 'JTR-' . str_pad((string)$p['id'], 4, '0', STR_PAD_LEFT);
        $price = (float)$p['price_aud'];
        $res = dolibarr_api_request('POST', 'products', [
            'ref' => $ref,
            'label' => $p['name'],
            'type' => $isRec ? 1 : 0,
            'price' => $price,
            'price_ttc' => $price,
            'price_base_type' => 'TTC',
            'tva_tx' => 0,
            'status' => 1,
            'status_buy' => 0,
            'description' => (string)($p['description'] ?? ''),
        ]);
        if ($res['ok'] && is_numeric($res['data'])) {
            $db->prepare("UPDATE store_products SET $col = ?, updated_at = ? WHERE id = ?")
               ->execute([(int)$res['data'], now(), (int)$p['id']]);
            $pushed++;
        } else {
            $errors[] = $p['name'] . ': ' . ($res['error'] ?? 'failed');
        }
    }
    return ['ok' => true, 'pushed' => $pushed, 'errors' => $errors];
}

function dolibarr_sync_products(): array {
    $cfg = dolibarr_config();
    $col = dolibarr_product_id_col($cfg['mode']);
    $pushRes = dolibarr_push_products();
    $res = dolibarr_api_request('GET', 'products?limit=200&sqlfilters=' . urlencode("(t.ref:like:'JTR-%')"));
    if (!$res['ok'] || !is_array($res['data'])) {
        return ['ok' => false, 'error' => $res['error'] ?? 'Could not fetch Dolibarr products.'];
    }
    $db = db();
    $now = now();
    $count = 0;
    foreach ($res['data'] as $p) {
        $doliId = (int)($p['id'] ?? 0);
        $ref = trim((string)($p['ref'] ?? ''));
        $status = (int)($p['status'] ?? 1);
        if ($doliId <= 0 || !str_starts_with($ref, 'JTR-') || $status === 0) continue;
        $label = trim((string)($p['label'] ?? $ref ?: 'Product'));
        $price = (float)($p['price_ttc'] ?? $p['price'] ?? 0);
        if ($price <= 0 && isset($p['price'])) $price = (float)$p['price'];
        $desc = trim(strip_tags((string)($p['description'] ?? '')));
        $isService = ((int)($p['type'] ?? 0) === 1);
        $cat = $isService ? 'Membership' : 'Merch';
        $billType = $isService ? 'recurring' : 'one_off';

        $chk = $db->prepare("SELECT id, price_aud FROM store_products WHERE $col = ? LIMIT 1");
        $chk->execute([$doliId]);
        $existing = $chk->fetch();
        if ($existing) {
            $localPrice = (float)$existing['price_aud'];
            if ($price <= 0 && $localPrice > 0) {
                dolibarr_api_request('PUT', "products/$doliId", [
                    'price' => $localPrice,
                    'price_ttc' => $localPrice,
                    'price_base_type' => 'TTC',
                    'tva_tx' => 0,
                ]);
                $price = $localPrice;
            }
            $db->prepare("UPDATE store_products SET name = ?, price_aud = ?, description = ?, updated_at = ? WHERE id = ?")
               ->execute([$label, $price, $desc ?: null, $now, (int)$existing['id']]);
        } else {
            $db->prepare("INSERT INTO store_products (name, category, billing_type, billing_interval, price_aud, $col, description, active, created_at, updated_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 1, ?, ?)")
               ->execute([$label, $cat, $billType, $billType === 'recurring' ? 'monthly' : null, $price, $doliId, $desc ?: null, $now, $now]);
        }
        $count++;
    }
    return ['ok' => true, 'count' => $count, 'pushed' => $pushRes['pushed'], 'errors' => $pushRes['errors']];
}

function dolibarr_find_or_create_thirdparty(array $user): array {
    $email = trim((string)$user['email']);
    $q = urlencode("(t.email:=:'" . str_replace("'", "", $email) . "')");
    $res = dolibarr_api_request('GET', "thirdparties?limit=1&sqlfilters=$q");
    if ($res['ok'] && !empty($res['data'][0]['id'])) {
        return ['ok' => true, 'socid' => (int)$res['data'][0]['id']];
    }
    $create = dolibarr_api_request('POST', 'thirdparties', [
        'name' => $user['name'],
        'email' => $email,
        'client' => 1,
        'code_client' => -1,
    ]);
    if ($create['ok'] && is_numeric($create['data'])) {
        return ['ok' => true, 'socid' => (int)$create['data']];
    }
    return ['ok' => false, 'error' => $create['error'] ?? 'Failed to create Dolibarr customer.'];
}

function dolibarr_create_invoice_for_order(array $user, array $items): array {
    $cfg = dolibarr_config();
    if (!$cfg['configured']) {
        return ['ok' => false, 'error' => 'Dolibarr not configured'];
    }
    $tp = dolibarr_find_or_create_thirdparty($user);
    if (!$tp['ok']) return $tp;
    $socid = (int)$tp['socid'];

    $lines = [];
    foreach ($items as $it) {
        $line = [
            'desc' => $it['name'] . (!empty($it['billing_interval']) ? ' (' . ucfirst($it['billing_interval']) . ')' : ''),
            'subprice' => (float)$it['price_aud'],
            'qty' => (int)$it['qty'],
            'tva_tx' => 0,
            'product_type' => ($it['billing_type'] === 'recurring') ? 1 : 0,
        ];
        if (!empty($it['dolibarr_product_id'])) {
            $line['fk_product'] = (int)$it['dolibarr_product_id'];
        }
        $lines[] = $line;
    }

    $invRes = dolibarr_api_request('POST', 'invoices', [
        'socid' => $socid,
        'date' => time(),
        'type' => 0,
        'note_public' => club_setting('club_name') . ' Portal Store Order',
        'lines' => $lines,
    ]);
    if (!$invRes['ok'] || !is_numeric($invRes['data'])) {
        return ['ok' => false, 'error' => $invRes['error'] ?? 'Failed to create Dolibarr invoice.'];
    }
    $invId = (int)$invRes['data'];

    // Validate invoice so it gets an official ref and becomes payable via Stripe module
    dolibarr_api_request('POST', "invoices/$invId/validate", ['notrigger' => 0]);
    $getInv = dolibarr_api_request('GET', "invoices/$invId");
    $invRef = $getInv['data']['ref'] ?? ("INV-$invId");
    $payUrl = $cfg['url'] . '/public/payment/newpayment.php?source=invoice&ref=' . urlencode((string)$invRef);

    // If any item is recurring, also create a recurring invoice template via custom dolirecurringapi module
    $recItem = null;
    foreach ($items as $it) {
        if (($it['billing_type'] ?? 'one_off') === 'recurring') {
            $recItem = $it;
            break;
        }
    }
    $recCreated = false;
    if ($recItem) {
        $interval = strtolower((string)($recItem['billing_interval'] ?? 'monthly'));
        $freq = 1;
        $unit = 'm';
        if ($interval === 'quarterly') { $freq = 3; $unit = 'm'; }
        elseif ($interval === 'annual' || $interval === 'yearly') { $freq = 1; $unit = 'y'; }
        elseif ($interval === 'weekly') { $freq = 1; $unit = 'w'; }
        $recRes = dolibarr_api_request('POST', 'dolirecurringapi/from-invoice', [
            'invoice_id' => $invId,
            'title' => $recItem['name'] . ' — ' . $user['name'],
            'frequency' => $freq,
            'unit' => $unit,
            'auto_validate' => 1,
        ]);
        $recCreated = !empty($recRes['ok']);
    }

    return [
        'ok' => true,
        'socid' => $socid,
        'invoice_id' => $invId,
        'invoice_ref' => $invRef,
        'payment_url' => $payUrl,
        'recurring_created' => $recCreated,
    ];
}

function dolibarr_refresh_pending_orders(?int $userId = null): int {
    $cfg = dolibarr_config();
    if (!$cfg['configured']) return 0;
    $db = db();
    $sql = "SELECT id, dolibarr_invoice_id FROM store_orders WHERE dolibarr_invoice_id > 0 AND status = 'Invoiced (Dolibarr)'";
    $params = [];
    if ($userId !== null) {
        $sql .= " AND user_id = ?";
        $params[] = $userId;
    }
    $sql .= " ORDER BY id DESC LIMIT 20";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    $updated = 0;
    foreach ($stmt->fetchAll() as $row) {
        $invId = (int)$row['dolibarr_invoice_id'];
        $res = dolibarr_api_request('GET', "invoices/$invId");
        if ($res['ok'] && is_array($res['data'])) {
            $paye = (int)($res['data']['paye'] ?? 0);
            $statut = (int)($res['data']['statut'] ?? 0);
            if ($paye === 1 || $statut === 2) {
                $db->prepare("UPDATE store_orders SET status = 'Paid' WHERE id = ?")->execute([(int)$row['id']]);
                $updated++;
            }
        }
    }
    return $updated;
}
