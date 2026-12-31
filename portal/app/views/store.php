<?php
/**
 * @var ?array $user
 * @var array $products
 * @var array $cartItems
 * @var float $cartTotal
 * @var array $myOrders
 * @var array $allOrders
 * @var array $doliConfig
 */
$isAdmin = $user && user_is_admin($user);
$isSensei = $user && user_is_sensei($user);
$cats = ['Gi / Uniform', 'Belts', 'Patches', 'Books', 'Merch', 'Membership', 'Event Ticket'];
?>

<div class="crumbs">
  <?php if ($user && !in_array($user['role'], ['store', 'event_guest'], true)): ?>
    <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; <?= e(term('venue')) ?> Store &amp; Memberships
  <?php else: ?>
    <?= e(term('venue')) ?> Store &amp; Memberships
  <?php endif; ?>
</div>

<div class="mod-head">
  <div class="eyebrow"><?= e(club_setting('club_name')) ?> Equipment, Uniforms &amp; Memberships</div>
  <h1><?= e(term('venue')) ?> Store &amp; Subscriptions</h1>
  <p class="lede">
    Order club uniforms, belts, patches, study books, and recurring training memberships. Invoices and Stripe online payments are processed via <strong>Dolibarr</strong>.
  </p>
  <?php if (!$user): ?>
    <div style="display:flex; gap:10px; flex-wrap:wrap;">
      <a href="<?= e(url('/login')) ?>" class="btn">Sign In</a>
      <a href="<?= e(url('/store/register')) ?>" class="btn primary">Create Store Account</a>
    </div>
  <?php endif; ?>
</div>

<div class="two-col">
  <div>
    <!-- Product Catalog -->
    <div class="panel">
      <h2>Products &amp; Memberships (<?= count($products) ?>)</h2>
      <div class="kata-sets-grid">
        <?php foreach ($products as $p):
          $isRec = ($p['billing_type'] === 'recurring');
        ?>
        <article class="kata-set-card" style="display:flex; flex-direction:column; justify-content:space-between; gap:10px;">
          <div>
            <div style="display:flex; justify-content:space-between; align-items:center; gap:6px; flex-wrap:wrap; margin-bottom:4px;">
              <span class="badge"><?= e($p['category']) ?></span>
              <div style="display:flex; align-items:center; gap:6px;">
                <span class="badge" style="background:<?= $isRec ? '#dcfce7; color:#166534;' : '#eef2f6; color:#334155;' ?>">
                  <?= $isRec ? 'Recurring (' . e(ucfirst($p['billing_interval'] ?? 'monthly')) . ')' : 'One-Off' ?>
                </span>
                <?php if ($isSensei): ?>
                <form method="post" action="<?= e(url('/store')) ?>" class="inline">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete_product">
                  <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                  <button type="submit" class="link small" title="Delete product" onclick="return confirm('Delete this product from Store and disable it in Dolibarr?');">&times;</button>
                </form>
                <?php endif; ?>
              </div>
            </div>
            <h3 style="margin:4px 0;"><?= e($p['name']) ?></h3>
            <?php if (!empty($p['description'])): ?>
              <p class="small muted" style="margin:0 0 8px;"><?= e($p['description']) ?></p>
            <?php endif; ?>
          </div>
          <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; padding-top:8px; border-top:1px solid var(--border);">
            <strong style="font-size:18px;">$<?= number_format((float)$p['price_aud'], 2) ?> <small class="muted" style="font-size:12px;">AUD</small></strong>
            <form method="post" action="<?= e(url('/store')) ?>" style="display:flex; gap:6px; align-items:center;">
              <?= csrf_field() ?>
              <input type="hidden" name="action" value="add_to_cart">
              <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
              <?php if (!$isRec): ?>
                <input type="number" name="qty" value="1" min="1" max="20" style="width:54px; padding:4px 6px; font-size:13px;" class="input-text">
              <?php else: ?>
                <input type="hidden" name="qty" value="1">
              <?php endif; ?>
              <button type="submit" class="btn-sm primary"><?= $isRec ? 'Select Plan' : '+ Add' ?></button>
            </form>
          </div>
        </article>
        <?php endforeach; ?>
      </div>
    </div>

    <?php if ($user && !empty($myOrders)): ?>
    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
        <h2 style="margin:0;">My Orders &amp; Subscriptions (<?= count($myOrders) ?>)</h2>
        <form method="post" action="<?= e(url('/store')) ?>" class="inline">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="refresh_payments">
          <button type="submit" class="btn-sm">🔄 Refresh Payment Status</button>
        </form>
      </div>
      <div class="throw-table-wrap">
        <table class="throw-table">
          <thead>
            <tr>
              <th>Order Ref</th>
              <th>Date</th>
              <th>Items</th>
              <th>Total</th>
              <th>Status / Invoice</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($myOrders as $ord):
              $oItems = json_decode((string)$ord['items_json'], true) ?: [];
            ?>
            <tr>
              <td class="bold"><code><?= e($ord['order_ref']) ?></code></td>
              <td class="small"><?= e(fmt_dt($ord['created_at'], 'j M Y')) ?></td>
              <td class="small">
                <?php foreach ($oItems as $oi): ?>
                  <div><?= (int)$oi['qty'] ?>&times; <?= e($oi['name']) ?></div>
                <?php endforeach; ?>
              </td>
              <td class="bold">$<?= number_format((float)$ord['total_aud'], 2) ?></td>
              <td class="small">
                <span class="badge"><?= e($ord['status']) ?></span>
                <?php if (!empty($ord['dolibarr_invoice_ref'])): ?>
                  <div class="muted" style="margin-top:2px;">Inv: <?= e($ord['dolibarr_invoice_ref']) ?></div>
                <?php endif; ?>
                <?php if (!empty($ord['dolibarr_payment_url'])): ?>
                  <div style="margin-top:4px;">
                    <a href="<?= e($ord['dolibarr_payment_url']) ?>" target="_blank" rel="noopener" class="btn-sm primary">💳 Pay via Stripe (Dolibarr) ↗</a>
                  </div>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>

    <?php if ($isAdmin && !empty($allOrders)): ?>
    <div class="panel">
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:10px;">
        <h2 style="margin:0;">All Customer Orders &amp; Invoices (<?= count($allOrders) ?>)</h2>
        <a href="<?= e(url('/store/orders.csv')) ?>" class="btn-sm">📥 Export Orders CSV</a>
      </div>
      <div class="throw-table-wrap">
        <table class="throw-table">
          <thead>
            <tr>
              <th>Ref</th>
              <th>Customer</th>
              <th>Items</th>
              <th>Date</th>
              <th>Total</th>
              <th>Status / Dolibarr</th>
              <th>Manual Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($allOrders as $ao):
              $aoStatus = (string)($ao['status'] ?? '');
              $aoItems = store_order_items_summary($ao['items_json'] ?? '');
            ?>
            <tr>
              <td class="bold"><code><?= e($ao['order_ref']) ?></code></td>
              <td class="small"><strong><?= e($ao['customer_name']) ?></strong><br><span class="muted"><?= e($ao['customer_email']) ?></span></td>
              <td class="small"><?= e($aoItems ?: '—') ?></td>
              <td class="small"><?= e(fmt_dt($ao['created_at'], 'j M Y')) ?></td>
              <td class="bold">$<?= number_format((float)$ao['total_aud'], 2) ?></td>
              <td class="small">
                <span class="badge"><?= e($aoStatus) ?></span>
                <?php if (!empty($ao['dolibarr_invoice_ref'])): ?>
                  <div class="muted">Inv: <?= e($ao['dolibarr_invoice_ref']) ?></div>
                <?php endif; ?>
              </td>
              <td class="small">
                <form method="post" action="<?= e(url('/store')) ?>" style="display:flex; gap:4px; flex-wrap:wrap;">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="update_order_status">
                  <input type="hidden" name="order_id" value="<?= (int)$ao['id'] ?>">
                  <?php if ($aoStatus !== 'Paid' && $aoStatus !== 'Fulfilled'): ?>
                    <button type="submit" name="new_status" value="Paid" class="btn-sm primary" style="padding:2px 7px; font-size:11.5px;">✓ Paid</button>
                  <?php endif; ?>
                  <?php if ($aoStatus !== 'Fulfilled'): ?>
                    <button type="submit" name="new_status" value="Fulfilled" class="btn-sm" style="padding:2px 7px; font-size:11.5px;">📦 Fulfill</button>
                  <?php endif; ?>
                  <?php if ($aoStatus !== 'Cancelled'): ?>
                    <button type="submit" name="new_status" value="Cancelled" class="btn-sm" style="padding:2px 7px; font-size:11.5px; color:var(--err);">✕ Cancel</button>
                  <?php else: ?>
                    <button type="submit" name="new_status" value="Pending Payment" class="btn-sm" style="padding:2px 7px; font-size:11.5px;">↺ Reopen</button>
                  <?php endif; ?>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
    <?php endif; ?>
  </div>

  <aside>
    <!-- Cart / Checkout -->
    <div class="panel highlight-panel">
      <h2>Your Cart (<?= count($cartItems) ?>)</h2>
      <?php if (empty($cartItems)): ?>
        <p class="small muted">Your cart is empty. Add uniforms, gear, or a training membership from the catalog.</p>
      <?php else: ?>
        <div style="display:flex; flex-direction:column; gap:8px; margin-bottom:12px;">
          <?php foreach ($cartItems as $ci): ?>
            <div style="display:flex; justify-content:space-between; align-items:center; gap:8px; padding:8px; background:var(--surface); border-radius:8px; border:1px solid var(--border); font-size:13.5px;">
              <div>
                <strong><?= e($ci['name']) ?></strong>
                <div class="small muted"><?= (int)$ci['qty'] ?> &times; $<?= number_format((float)$ci['price_aud'], 2) ?></div>
              </div>
              <form method="post" action="<?= e(url('/store')) ?>" class="inline">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="remove_from_cart">
                <input type="hidden" name="product_id" value="<?= (int)$ci['id'] ?>">
                <button type="submit" class="link small" title="Remove">&times;</button>
              </form>
            </div>
          <?php endforeach; ?>
        </div>
        <div style="display:flex; justify-content:space-between; align-items:center; padding-top:8px; border-top:1px solid var(--border); margin-bottom:12px;">
          <strong>Total (AUD):</strong>
          <strong style="font-size:18px;">$<?= number_format($cartTotal, 2) ?></strong>
        </div>

        <?php if ($user): ?>
          <form method="post" action="<?= e(url('/store')) ?>">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="checkout">
            <button type="submit" class="btn primary" style="width:100%;">Generate Invoice &amp; Pay via Stripe &rarr;</button>
          </form>
        <?php else: ?>
          <p class="small muted">Please sign in or create a Store account to generate your invoice and complete checkout.</p>
          <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a href="<?= e(url('/login')) ?>" class="btn">Sign In</a>
            <a href="<?= e(url('/store/register')) ?>" class="btn primary">Create Store Account</a>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>

    <?php if ($isAdmin || $isSensei): ?>
    <div class="panel">
      <h3>⚙ Store &amp; Dolibarr Admin</h3>
      <p class="small muted" style="margin-top:0;">
        Mode: <strong><?= e(strtoupper($doliConfig['mode'])) ?></strong> ·
        Status: <?= $doliConfig['configured'] ? '<span style="color:var(--ok); font-weight:700;">Connected (' . e($doliConfig['url']) . ')</span>' : '<span style="color:var(--err);">Not Configured</span>' ?>
      </p>

      <?php if ($isAdmin): ?>
      <form method="post" action="<?= e(url('/store')) ?>" class="stack" style="margin-bottom:14px; padding-bottom:12px; border-bottom:1px solid var(--border);">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="save_dolibarr_settings">
        <label>Dolibarr Mode
          <select name="dolibarr_mode" class="select-box">
            <option value="test" <?= ($doliConfig['mode'] === 'test') ? 'selected' : '' ?>>Test (dolibarr-test)</option>
            <option value="prod" <?= ($doliConfig['mode'] === 'prod') ? 'selected' : '' ?>>Production (dolibarr)</option>
          </select>
        </label>
        <label>Test URL <input type="url" name="dolibarr_test_url" value="<?= e(portal_setting_get('dolibarr_test_url', env('DOLIBARR_TEST_URL', ''))) ?>" placeholder="https://yourclub.org/dolibarr-test" class="input-text"></label>
        <label>Test API Key <input type="password" name="dolibarr_test_key" placeholder="Leave blank to keep existing" class="input-text"></label>
        <label>Prod URL <input type="url" name="dolibarr_prod_url" value="<?= e(portal_setting_get('dolibarr_prod_url', env('DOLIBARR_PROD_URL', ''))) ?>" placeholder="https://yourclub.org/dolibarr" class="input-text"></label>
        <label>Prod API Key <input type="password" name="dolibarr_prod_key" placeholder="Leave blank to keep existing" class="input-text"></label>
        <button type="submit" class="btn-sm primary">Save Dolibarr Settings</button>
      </form>

      <div style="display:flex; gap:8px; margin-bottom:14px;">
        <form method="post" action="<?= e(url('/store')) ?>" style="flex:1;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="test_dolibarr">
          <button type="submit" class="btn-sm" style="width:100%;">🔌 Test Connection</button>
        </form>
        <form method="post" action="<?= e(url('/store')) ?>" style="flex:1;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="sync_dolibarr_products">
          <button type="submit" class="btn-sm" style="width:100%;">🔄 Sync Products</button>
        </form>
      </div>
      <?php endif; ?>

      <details>
        <summary class="small bold" style="cursor:pointer;">+ Add Store Product / Membership</summary>
        <form method="post" action="<?= e(url('/store')) ?>" class="stack" style="margin-top:8px;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_product">
          <label>Name <input type="text" name="name" required class="input-text"></label>
          <div class="cert-field-row" style="margin-bottom:0;">
            <label>Category
              <select name="category" class="select-box">
                <?php foreach ($cats as $ct): ?>
                  <option value="<?= e($ct) ?>"><?= e($ct) ?></option>
                <?php endforeach; ?>
              </select>
            </label>
            <label>Price (AUD) <input type="number" step="0.01" name="price_aud" required class="input-text"></label>
          </div>
          <div class="cert-field-row" style="margin-bottom:0;">
            <label>Billing Type
              <select name="billing_type" class="select-box">
                <option value="one_off">One-Off</option>
                <option value="recurring">Recurring</option>
              </select>
            </label>
            <label>Interval (if recurring)
              <select name="billing_interval" class="select-box">
                <option value="monthly">Monthly</option>
                <option value="quarterly">Quarterly</option>
                <option value="annual">Annual</option>
                <option value="weekly">Weekly</option>
              </select>
            </label>
          </div>
          <label>Description <input type="text" name="description" class="input-text"></label>
          <button type="submit" class="btn-sm primary">+ Add Product</button>
        </form>
      </details>
    </div>
    <?php endif; ?>
  </aside>
</div>
