<?php
/**
 * Reusable dynamic list editor for Rank, Coaching & Professional Credentials.
 * Expects:
 *   @var array $credList (array of credential items from user_credentials())
 *   @var string|null $credHelpText (optional helper note)
 */
$credRows = !empty($credList) ? array_values($credList) : [[
    'description' => '',
    'awarded_date' => '',
    'refresh_date' => '',
    'ja_ijf_required' => false,
    'file_path' => '',
]];
$today = date('Y-m-d');
$soon = date('Y-m-d', strtotime('+60 days'));
?>
<div class="callout cred-editor-box" style="margin-top:4px;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:6px;">
    <h3 style="margin:0;">Rank, Coaching &amp; Professional Credentials</h3>
    <button type="button" class="btn-sm cred-add-btn">+ Add Credential</button>
  </div>
  <p class="small muted" style="margin:0 0 10px;">
    <?= e($credHelpText ?? 'Record ranks, coaching accreditations, first aid, or professional credentials with awarded/refresh dates, JA/IJF requirement flag, and supporting image or PDF.') ?>
  </p>

  <div class="cred-list-rows stack" style="gap:10px;" data-next-index="<?= count($credRows) ?>">
    <?php foreach ($credRows as $idx => $item):
      $fp = trim((string)($item['file_path'] ?? ''));
      $isPdf = $fp !== '' && str_ends_with(strtolower($fp), '.pdf');
      $refDate = trim((string)($item['refresh_date'] ?? ''));
      $refBadge = '';
      $refStyle = '';
      if ($refDate !== '') {
          if ($refDate < $today) {
              $refBadge = 'Expired';
              $refStyle = 'background:var(--err); color:#fff;';
          } elseif ($refDate <= $soon) {
              $refBadge = 'Refresh Due';
              $refStyle = 'background:#fef3c7; color:#92400e;';
          }
      }
    ?>
      <div class="cred-row" style="padding:12px; background:var(--surface); border:1px solid var(--border); border-radius:8px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px; margin-bottom:8px;">
          <label style="flex:1; margin:0;">
            Description (Rank, Coaching Level, or Credential)
            <input type="text" name="cred_description[<?= $idx ?>]" value="<?= e($item['description'] ?? '') ?>" placeholder="e.g. Shodan (1st Dan), JA Coach Level 1, Cert IV Fitness" class="input-text">
          </label>
          <button type="button" class="btn-sm cred-remove-btn" title="Remove credential" style="margin-top:22px; color:var(--err);">✕</button>
        </div>

        <div class="cert-field-row" style="margin-bottom:8px;">
          <label>
            Awarded Date
            <input type="date" name="cred_awarded_date[<?= $idx ?>]" value="<?= e($item['awarded_date'] ?? '') ?>" class="input-text">
          </label>
          <label>
            <span>
              Refresh / Renewal Date
              <?php if ($refBadge !== ''): ?>
                <span class="badge" style="font-size:10.5px; margin-left:4px; <?= $refStyle ?>"><?= e($refBadge) ?></span>
              <?php endif; ?>
            </span>
            <input type="date" name="cred_refresh_date[<?= $idx ?>]" value="<?= e($refDate) ?>" class="input-text">
          </label>
        </div>

        <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
          <label style="flex-direction:row; align-items:center; gap:6px; font-weight:600; cursor:pointer; margin:0;">
            <input type="checkbox" name="cred_ja_ijf_required[<?= $idx ?>]" value="1" <?= !empty($item['ja_ijf_required']) ? 'checked' : '' ?>>
            JA / IJF Required
          </label>

          <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px; flex:1; justify-content:flex-end;">
            <input type="hidden" name="cred_existing_file[<?= $idx ?>]" value="<?= e($fp) ?>">
            <?php if ($fp !== ''): ?>
              <a href="<?= e(asset($fp)) ?>" target="_blank" rel="noopener" class="btn-sm" style="white-space:nowrap;">
                <?= $isPdf ? '📄 View PDF' : '🖼️ View Image' ?>
              </a>
              <label style="flex-direction:row; align-items:center; gap:4px; font-size:12px; color:var(--err); cursor:pointer; margin:0;">
                <input type="checkbox" name="cred_remove_file[<?= $idx ?>]" value="1">
                Remove file
              </label>
            <?php endif; ?>
            <label style="margin:0; font-size:12px; max-width:260px;">
              <span class="muted">Attach Image / PDF (max 10 MB)</span>
              <input type="file" name="cred_file[<?= $idx ?>]" accept=".pdf,image/png,image/jpeg,image/webp,application/pdf" class="input-text" style="font-size:12px; padding:4px 6px;">
            </label>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <template class="cred-row-template">
    <div class="cred-row" style="padding:12px; background:var(--surface); border:1px solid var(--border); border-radius:8px;">
      <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px; margin-bottom:8px;">
        <label style="flex:1; margin:0;">
          Description (Rank, Coaching Level, or Credential)
          <input type="text" name="cred_description[__IDX__]" value="" placeholder="e.g. Shodan (1st Dan), JA Coach Level 1, Cert IV Fitness" class="input-text">
        </label>
        <button type="button" class="btn-sm cred-remove-btn" title="Remove credential" style="margin-top:22px; color:var(--err);">✕</button>
      </div>

      <div class="cert-field-row" style="margin-bottom:8px;">
        <label>
          Awarded Date
          <input type="date" name="cred_awarded_date[__IDX__]" value="" class="input-text">
        </label>
        <label>
          Refresh / Renewal Date
          <input type="date" name="cred_refresh_date[__IDX__]" value="" class="input-text">
        </label>
      </div>

      <div style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px;">
        <label style="flex-direction:row; align-items:center; gap:6px; font-weight:600; cursor:pointer; margin:0;">
          <input type="checkbox" name="cred_ja_ijf_required[__IDX__]" value="1">
          JA / IJF Required
        </label>

        <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px; flex:1; justify-content:flex-end;">
          <input type="hidden" name="cred_existing_file[__IDX__]" value="">
          <label style="margin:0; font-size:12px; max-width:260px;">
            <span class="muted">Attach Image / PDF (max 10 MB)</span>
            <input type="file" name="cred_file[__IDX__]" accept=".pdf,image/png,image/jpeg,image/webp,application/pdf" class="input-text" style="font-size:12px; padding:4px 6px;">
          </label>
        </div>
      </div>
    </div>
  </template>
</div>

<script>
(function() {
  if (window.__credEditorInit) return;
  window.__credEditorInit = true;
  document.addEventListener('click', function(e) {
    var addBtn = e.target.closest('.cred-add-btn');
    if (addBtn) {
      var box = addBtn.closest('.cred-editor-box');
      var list = box.querySelector('.cred-list-rows');
      var tpl = box.querySelector('.cred-row-template');
      if (!list || !tpl) return;
      var idx = parseInt(list.getAttribute('data-next-index') || '0', 10);
      list.setAttribute('data-next-index', String(idx + 1));
      var html = tpl.innerHTML.replace(/__IDX__/g, String(idx));
      var wrap = document.createElement('div');
      wrap.innerHTML = html.trim();
      if (wrap.firstElementChild) {
        list.appendChild(wrap.firstElementChild);
      }
      return;
    }
    var remBtn = e.target.closest('.cred-remove-btn');
    if (remBtn) {
      var row = remBtn.closest('.cred-row');
      if (row) row.remove();
    }
  });
})();
</script>
