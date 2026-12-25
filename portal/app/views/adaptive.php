<?php
/** @var array $user @var array $adaptiveDescs */
$braillePdf = APP_ROOT . '/docs/Judo-Braille-Companion.pdf';
$brailleBrf = APP_ROOT . '/docs/Judo-Braille-Companion.brf';
$hasBraillePdf = is_file($braillePdf);
$hasBrailleBrf = is_file($brailleBrf);
$descMeta = $adaptiveDescs['metadata'] ?? [];
$gokyoDescs = $adaptiveDescs['gokyo'] ?? [];
$additionalThrowDescs = $adaptiveDescs['additional_throws'] ?? [];
$standingDescGroups = array_merge($gokyoDescs, $additionalThrowDescs);
$katameDescs = $adaptiveDescs['katame'] ?? [];
$newazaDescs = $adaptiveDescs['newaza'] ?? [];
$renrakuDescs = $adaptiveDescs['renraku_kaeshi'] ?? [];
$kataDescs = $adaptiveDescs['kata'] ?? [];
$totalGokyoDescs = 0;
foreach ($gokyoDescs as $gd) $totalGokyoDescs += count($gd['techniques'] ?? []);
$totalExtraThrowDescs = 0;
foreach ($additionalThrowDescs as $ed) $totalExtraThrowDescs += count($ed['techniques'] ?? []);
$totalStandingDescs = $totalGokyoDescs + $totalExtraThrowDescs;
$totalKatameDescs = 0;
foreach ($katameDescs as $kd) $totalKatameDescs += count($kd['techniques'] ?? []);
$totalNewazaDescs = 0;
foreach ($newazaDescs as $nd) $totalNewazaDescs += count($nd['techniques'] ?? []);
$totalRenrakuDescs = 0;
foreach ($renrakuDescs as $rd) $totalRenrakuDescs += count($rd['techniques'] ?? []);
$totalKataDescs = 0;
foreach ($kataDescs as $ktd) $totalKataDescs += count($ktd['techniques'] ?? []);
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Adaptive Judo &amp; Accessibility
</div>

<div class="mod-head">
  <div class="eyebrow">Inclusive &amp; Adaptive Judo · アダプティブ柔道・バリアフリー</div>
  <h1>Adaptive Judo — Visually Impaired, Deaf &amp; Hard of Hearing &amp; Braille Resources</h1>
  <p class="lede">
    In the spirit of <strong>Jita Kyōei (自他共栄 — Mutual Welfare &amp; Benefit)</strong>, <?= e(club_setting('club_name')) ?> is built to be
    accessible to all judoka. This hub provides site-wide accessibility controls alongside dedicated spaces for
    <strong>extended visual descriptions</strong>, <strong>full video subtitles &amp; visual cues</strong>, and our
    <strong>bilingual Braille companion booklet</strong>.
  </p>
  <div class="tab-pills">
    <a href="#site-accessibility" class="tab-pill active">Site Accessibility Controls</a>
    <a href="#visually-impaired" class="tab-pill">Visually Impaired · Extended Descriptions</a>
    <a href="#auditory-challenged" class="tab-pill">Deaf &amp; Hard of Hearing · Full Subtitles</a>
    <a href="#braille-booklet" class="tab-pill">Braille Companion Booklet (EN ↔ JP)</a>
  </div>
</div>

<!-- 1. Site-Wide Accessibility Controls -->
<div class="panel highlight-panel" id="site-accessibility">
  <div class="eyebrow" style="margin-bottom:4px;">WCAG 2.1 AA · Portal Accessibility Preferences</div>
  <h2>Portal Display &amp; Assistive Settings</h2>
  <p class="intro small">
    These settings persist across every page of the <?= e(club_setting('club_name')) ?> portal in your browser (and are also accessible anytime via the <strong>♿ A11y</strong> button in the top bar).
    Keyboard users can press <kbd>Tab</kbd> at the top of any page to use the <em>Skip to main content</em> link.
  </p>

  <div class="a11y-controls" style="margin-top:12px;">
    <button type="button" class="a11y-chip" data-a11y-toggle="contrast" aria-pressed="false">High Contrast Mode</button>
    <button type="button" class="a11y-chip" data-a11y-toggle="textSize" data-a11y-val="normal" aria-pressed="true">Text Size: Standard (100%)</button>
    <button type="button" class="a11y-chip" data-a11y-toggle="textSize" data-a11y-val="large" aria-pressed="false">Text Size: Large (115%)</button>
    <button type="button" class="a11y-chip" data-a11y-toggle="textSize" data-a11y-val="xlarge" aria-pressed="false">Text Size: Extra Large (125%)</button>
    <button type="button" class="a11y-chip" data-a11y-toggle="spacing" aria-pressed="false">Wide Letter &amp; Line Spacing</button>
    <button type="button" class="a11y-chip" data-a11y-toggle="motion" aria-pressed="false">Reduce Motion</button>
    <button type="button" class="a11y-chip" data-a11y-toggle="reset">Reset to Default</button>
  </div>
</div>

<!-- 2. Visually Impaired Judo — Extended Descriptions -->
<div class="panel" id="visually-impaired">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">視覚障がい者柔道 · Blind &amp; Low-Vision Support (IBSA J1 / J2)</div>
      <h2 style="margin:0;">Extended Descriptions for Visually Impaired Judoka</h2>
    </div>
    <span class="badge">Space Ready for Extended Audio &amp; Text Descriptions</span>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Detailed verbal and tactile descriptions of Kuzushi (balance-breaking), Tsukuri (foot &amp; hip placement), and Kake (execution)
    designed for screen readers (VoiceOver, NVDA, JAWS) and audio-guided learning without requiring visual video playback.
  </p>

  <div class="kata-sets-grid">
    <div class="kata-set-card">
      <div class="set-num">Adaptive Mat Protocol · IBSA J1 &amp; J2</div>
      <h3>Grip-Start (Kumi-Kata · 組手) &amp; Tactile Zones</h3>
      <ul class="kata-tech-list">
        <li><strong>Sport Classes:</strong> <strong>J1</strong> (totally/near-totally blind, marked with red circle patches &amp; guided to center by referee) and <strong>J2</strong> (partial sight / low vision).</li>
        <li><strong>Kumi-Kata Before Hajime:</strong> Referee calls <em>"Kumi-kata"</em> strictly to establish a fair lapel-and-sleeve grip (lapel between collarbone &amp; sternum; sleeve not at extreme cuff; White grips first if disputed) before calling <em>"Hajime"</em>.</li>
        <li><strong>Contact &amp; Boundaries:</strong> If contact breaks completely in standing play, the referee calls <em>"Matte"</em> and resets the grip in the center. Referees call <em>"Jogai"</em> loudly at mat edges; J1 athletes are not penalized for unintentional step-outs.</li>
      </ul>
    </div>

    <div class="kata-set-card">
      <div class="set-num">Extended Descriptions Library · Gokyo &amp; Katame</div>
      <h3>Step-by-Step Tactile Technique Guides</h3>
      <p class="small muted" style="margin:0 0 8px;">
        Non-visual tactile descriptions (<em>Grip / Kuzushi / Tsukuri / Kake</em>) covering footwork, palm placement, belt/hip height, chest contact, and circular pull direction — screen-reader ready for VoiceOver, NVDA, and JAWS.
      </p>
      <div class="callout" style="margin-top:8px; font-size:13px;">
        <strong>Populated Now:</strong> <strong><?= $totalGokyoDescs ?> Gokyo throws</strong> (Dai-Ikkyo to Dai-Gokyo)<?= $totalExtraThrowDescs > 0 ? ' + <strong>' . $totalExtraThrowDescs . ' Habukareta, Shimmeisho &amp; 2017 throws</strong>' : '' ?> + <strong><?= $totalKatameDescs ?> Katame-Waza</strong><?= $totalNewazaDescs > 0 ? ' + <strong>' . $totalNewazaDescs . ' Ne-Waza</strong>' : '' ?><?= $totalRenrakuDescs > 0 ? ' + <strong>' . $totalRenrakuDescs . ' Renraku/Kaeshi</strong>' : '' ?><?= $totalKataDescs > 0 ? ' + <strong>' . $totalKataDescs . ' Katas</strong>' : '' ?> live below, loaded from <code>portal/app/data/adaptive-descriptions.json</code>.
      </div>
    </div>
  </div>

  <!-- Searchable Extended Tactile Descriptions (Screen-Reader Optimized) -->
  <?php if (!empty($standingDescGroups) || !empty($katameDescs)): ?>
  <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--border);" id="tactile-library">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px; margin-bottom:12px;">
      <div>
        <h3 style="margin:0; color:var(--accent);">Extended Tactile Technique Descriptions (<?= $totalStandingDescs ?> Throws · <?= $totalKatameDescs ?> Katame · <?= $totalNewazaDescs ?> Ne-Waza · <?= $totalRenrakuDescs ?> Transitions · <?= $totalKataDescs ?> Katas)</h3>
        <?php if (!empty($descMeta['orientation_note'])): ?>
          <p class="small muted" style="margin:4px 0 0;"><?= e($descMeta['orientation_note']) ?></p>
        <?php endif; ?>
      </div>
      <div style="min-width:260px; flex:0 1 340px;">
        <label style="margin:0; font-size:13px;">
          Filter tactile descriptions by technique name:
          <input type="text" id="adaptive-desc-search" placeholder="e.g. O Goshi, Seoi Nage, Kesa Gatame..." class="input-text" style="padding:8px 12px; font-size:14px;">
        </label>
      </div>
    </div>

    <?php foreach ($standingDescGroups as $gIdx => $grp): ?>
      <details class="adaptive-group-details" <?= $gIdx === 0 ? 'open' : '' ?> style="margin-bottom:12px; border:1px solid var(--border); border-radius:10px; background:var(--surface); padding:12px 16px;">
        <summary style="cursor:pointer; font-weight:700; font-size:16px; color:var(--accent);">
          <?= e($grp['group']) ?> (<?= count($grp['techniques'] ?? []) ?> Throws)
        </summary>
        <div style="margin-top:12px; display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($grp['techniques'] ?? [] as $t): ?>
          <article class="adaptive-tech-item" style="background:var(--surface-2); border:1px solid var(--border); border-radius:9px; padding:14px 16px;">
            <div style="display:flex; justify-content:space-between; align-items:baseline; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
              <h4 style="margin:0; font-size:16px; color:var(--text-1);">
                <?= (int)$t['order'] ?>. <?= e($t['name']) ?> <span class="kanji-col" style="font-size:15px; color:var(--accent); margin-left:4px;"><?= e($t['kanji']) ?></span>
              </h4>
              <span class="type-tag"><?= e($t['type']) ?></span>
            </div>
            <dl style="margin:0; font-size:14.5px; line-height:1.6;">
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Grip (Kumi-kata):</dt>
              <dd style="margin:0 0 6px 0; color:var(--text-2);"><?= e($t['grip']) ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Kuzushi (Balance Breaking):</dt>
              <dd style="margin:0 0 6px 0; color:var(--text-2);"><?= e($t['kuzushi']) ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Tsukuri (Entry &amp; Body Positioning):</dt>
              <dd style="margin:0 0 6px 0; color:var(--text-2);"><?= e($t['tsukuri']) ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Kake (Execution &amp; Finish):</dt>
              <dd style="margin:0; color:var(--text-2);"><?= e($t['kake']) ?></dd>
            </dl>
          </article>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endforeach; ?>

    <?php foreach ($katameDescs as $kGrp): ?>
      <details class="adaptive-group-details" style="margin-bottom:12px; border:1px solid var(--border); border-radius:10px; background:var(--surface); padding:12px 16px;">
        <summary style="cursor:pointer; font-weight:700; font-size:16px; color:var(--accent);">
          <?= e($kGrp['category']) ?> (<?= count($kGrp['techniques'] ?? []) ?> Techniques)
        </summary>
        <div style="margin-top:12px; display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($kGrp['techniques'] ?? [] as $t): ?>
          <article class="adaptive-tech-item" style="background:var(--surface-2); border:1px solid var(--border); border-radius:9px; padding:14px 16px;">
            <h4 style="margin:0 0 8px; font-size:16px; color:var(--text-1);">
              <?= e($t['name']) ?> <span class="kanji-col" style="font-size:15px; color:var(--accent); margin-left:4px;"><?= e($t['kanji']) ?></span>
            </h4>
            <dl style="margin:0; font-size:14.5px; line-height:1.6;">
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Starting Position &amp; Contact:</dt>
              <dd style="margin:0 0 6px 0; color:var(--text-2);"><?= e($t['start']) ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Grips &amp; Limb Placement:</dt>
              <dd style="margin:0 0 6px 0; color:var(--text-2);"><?= e($t['grips']) ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Control, Weight &amp; Finish:</dt>
              <dd style="margin:0 0 6px 0; color:var(--text-2);"><?= e($t['control']) ?></dd>
              <dt style="font-weight:700; color:var(--err); margin-top:4px;">Safety &amp; Escape Cues:</dt>
              <dd style="margin:0; color:var(--text-2);"><?= e($t['safety']) ?></dd>
            </dl>
          </article>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endforeach; ?>

    <?php foreach ($newazaDescs as $nGrp): ?>
      <details class="adaptive-group-details" style="margin-bottom:12px; border:1px solid var(--border); border-radius:10px; background:var(--surface); padding:12px 16px;">
        <summary style="cursor:pointer; font-weight:700; font-size:16px; color:var(--accent);">
          Ne-Waza: <?= e($nGrp['group']) ?> (<?= count($nGrp['techniques'] ?? []) ?> Techniques)
        </summary>
        <?php if (!empty($nGrp['note'])): ?>
          <p class="small muted" style="margin:8px 0 0;"><?= e($nGrp['note']) ?></p>
        <?php endif; ?>
        <div style="margin-top:12px; display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($nGrp['techniques'] ?? [] as $t): ?>
          <article class="adaptive-tech-item" style="background:var(--surface-2); border:1px solid var(--border); border-radius:9px; padding:14px 16px;">
            <div style="display:flex; justify-content:space-between; align-items:baseline; flex-wrap:wrap; gap:8px; margin-bottom:8px;">
              <h4 style="margin:0; font-size:16px; color:var(--text-1);">
                <?= (int)($t['order'] ?? 0) ?>. <?= e($t['name']) ?> <span class="kanji-col" style="font-size:15px; color:var(--accent); margin-left:4px;"><?= e($t['kanji'] ?? '') ?></span>
              </h4>
              <span class="type-tag"><?= e($t['english'] ?? '') ?></span>
            </div>
            <dl style="margin:0; font-size:14.5px; line-height:1.6;">
              <dt style="font-weight:700; color:var(--accent-mid); margin-top:4px;">Tactile Summary:</dt>
              <dd style="margin:0 0 6px 0; color:var(--text-2);"><?= e($t['tactile_summary'] ?? '') ?></dd>
              <?php if (!empty($t['tactile_detail'])): ?>
                <dt style="font-weight:700; color:var(--muted); margin-top:4px;">Extended Tactile Breakdown:</dt>
                <dd style="margin:0; color:var(--muted); font-style:italic;"><?= e($t['tactile_detail']) ?></dd>
              <?php endif; ?>
            </dl>
          </article>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endforeach; ?>

    <?php foreach ($renrakuDescs as $rGrp): ?>
      <details class="adaptive-group-details" style="margin-bottom:12px; border:1px solid var(--border); border-radius:10px; background:var(--surface); padding:12px 16px;">
        <summary style="cursor:pointer; font-weight:700; font-size:16px; color:var(--accent);">
          Renraku &amp; Kaeshi: <?= e($rGrp['group']) ?> (<?= count($rGrp['techniques'] ?? []) ?> Throws)
        </summary>
        <div style="margin-top:12px; display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($rGrp['techniques'] ?? [] as $t): ?>
          <article class="adaptive-tech-item" style="background:var(--surface-2); border:1px solid var(--border); border-radius:9px; padding:14px 16px;">
            <h4 style="margin:0 0 8px; font-size:16px; color:var(--text-1);">
              <?= (int)($t['order'] ?? 0) ?>. <?= e($t['name']) ?> <span class="kanji-col" style="font-size:15px; color:var(--accent); margin-left:4px;"><?= e($t['kanji'] ?? '') ?></span>
            </h4>
            <dl style="margin:0; font-size:14px; line-height:1.55;">
              <dt style="font-weight:700; color:var(--accent-mid);">Into:</dt><dd style="margin:0 0 4px 0; color:var(--text-2);"><?= e($t['into'] ?? '') ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid);">Out:</dt><dd style="margin:0 0 4px 0; color:var(--text-2);"><?= e($t['out'] ?? '') ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid);">Countered By:</dt><dd style="margin:0 0 4px 0; color:var(--text-2);"><?= e($t['against'] ?? '') ?></dd>
              <dt style="font-weight:700; color:var(--accent-mid);">Resulting From:</dt><dd style="margin:0 0 4px 0; color:var(--text-2);"><?= e($t['resulting'] ?? '') ?></dd>
              <?php if (!empty($t['tactile_note'])): ?>
                <dt style="font-weight:700; color:var(--muted);">Tactile Timing Note:</dt><dd style="margin:0; color:var(--muted); font-style:italic;"><?= e($t['tactile_note']) ?></dd>
              <?php endif; ?>
            </dl>
          </article>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endforeach; ?>

    <?php foreach ($kataDescs as $ktGrp): ?>
      <details class="adaptive-group-details" style="margin-bottom:12px; border:1px solid var(--border); border-radius:10px; background:var(--surface); padding:12px 16px;">
        <summary style="cursor:pointer; font-weight:700; font-size:16px; color:var(--accent);">
          <?= e($ktGrp['group']) ?>
        </summary>
        <div style="margin-top:12px; display:flex; flex-direction:column; gap:12px;">
          <?php foreach ($ktGrp['techniques'] ?? [] as $t): ?>
          <article class="adaptive-tech-item" style="background:var(--surface-2); border:1px solid var(--border); border-radius:9px; padding:14px 16px;">
            <h4 style="margin:0 0 6px; font-size:16px; color:var(--text-1);">
              <?= (int)($t['order'] ?? 0) ?>. <?= e($t['name']) ?> <span class="kanji-col" style="font-size:15px; color:var(--accent); margin-left:4px;"><?= e($t['kanji'] ?? '') ?></span>
            </h4>
            <p class="small" style="margin:0 0 6px; color:var(--text-2);"><?= e($t['summary'] ?? '') ?></p>
            <?php if (!empty($t['tactile_detail'])): ?>
              <?php if (empty($t['placeholder'])): ?>
                <details style="margin-top:6px;">
                  <summary class="small bold" style="cursor:pointer; color:var(--accent);">Read Full Step-by-Step Kodokan Description (Formalities &amp; Photo Refs Removed)</summary>
                  <div class="small" style="margin-top:8px; line-height:1.65; color:var(--text-2); white-space:pre-wrap;"><?= e($t['tactile_detail']) ?></div>
                </details>
              <?php else: ?>
                <p class="small muted" style="margin:0; font-style:italic;"><?= e($t['tactile_detail']) ?></p>
              <?php endif; ?>
            <?php endif; ?>
          </article>
          <?php endforeach; ?>
        </div>
      </details>
    <?php endforeach; ?>
  </div>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    var search = document.getElementById('adaptive-desc-search');
    if (!search) return;
    search.addEventListener('input', function () {
      var q = search.value.toLowerCase().trim();
      document.querySelectorAll('.adaptive-group-details').forEach(function (det) {
        var visibleCount = 0;
        det.querySelectorAll('.adaptive-tech-item').forEach(function (item) {
          var match = (q === '' || item.textContent.toLowerCase().indexOf(q) !== -1);
          item.style.display = match ? '' : 'none';
          if (match) visibleCount++;
        });
        if (q !== '') {
          det.open = visibleCount > 0;
          det.style.display = visibleCount > 0 ? '' : 'none';
        } else {
          det.style.display = '';
        }
      });
    });
  });
  </script>
  <?php endif; ?>

  <h3 style="margin-top:22px; color:var(--accent);">Standard IBSA J1/J2, Paralympic &amp; Visually Impaired Judo Documents</h3>
  <div class="docs-grid" style="margin-top:12px;">
    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge">IBSA Judo</span>
        <span class="muted small">Official Rulebooks</span>
      </div>
      <h3>IBSA Judo Rules &amp; Downloads (J1/J2)</h3>
      <p>Official International Blind Sports Federation (IBSA) Judo competition rules, J1/J2 grip-start (<em>Kumi-kata</em>) protocols, judogi patches, and IJF rule adaptations.</p>
      <div class="doc-actions">
        <a href="https://ibsasport.org/sports/judo/about/rules-and-downloads/" target="_blank" rel="noopener" class="btn primary btn-sm">🔗 Open IBSA Rules &rarr;</a>
      </div>
    </article>

    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge">IBSA Classification</span>
        <span class="muted small">Manuals &amp; Forms</span>
      </div>
      <h3>IBSA Classification Rules, Forms &amp; Manuals</h3>
      <p>Official medical and visual acuity/field classification thresholds defining J1 and J2 sport classes, evaluation guidelines, and athlete forms.</p>
      <div class="doc-actions">
        <a href="https://ibsasport.org/anti-doping-and-classification/classification/rules-forms-and-manuals/" target="_blank" rel="noopener" class="btn primary btn-sm">🔗 Open Classification Docs &rarr;</a>
      </div>
    </article>

    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge">British Judo (2025)</span>
        <span class="muted small">Coaching PDF</span>
      </div>
      <h3>Visually Impaired (VI) Coaching Best Practice</h3>
      <p>Practical coaching guide covering descriptive tactile coaching, spatial awareness on the tatami, safe breakfalls, and inclusive dojo setup for visually impaired judoka.</p>
      <div class="doc-actions">
        <a href="https://www.britishjudo.org.uk/wp-content/uploads/2025/02/VI-Coaching-Best-Practice.pdf" target="_blank" rel="noopener" class="btn primary btn-sm">📥 Open Coaching PDF &rarr;</a>
      </div>
    </article>

    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge">Judo Australia</span>
        <span class="muted small">National Pathway</span>
      </div>
      <h3>Judo Australia — Para Judo (Vision Impaired)</h3>
      <p>Australian national Para Judo pathway, training camps, club inclusion guidance, and links with Blind Sports Australia and Paralympics Australia.</p>
      <div class="doc-actions">
        <a href="https://www.ausjudo.com.au/para-judo/" target="_blank" rel="noopener" class="btn primary btn-sm">🔗 Open JA Para Judo &rarr;</a>
      </div>
    </article>

    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge">Judo Australia</span>
        <span class="muted small">Guidelines &amp; Rules</span>
      </div>
      <h3>Judo Australia — Adaptive Judo Guidelines</h3>
      <p>National Adaptive Judo guidelines, inclusive sporting rules, and resources supporting local Australian clubs delivering adaptive programs.</p>
      <div class="doc-actions">
        <a href="https://www.ausjudo.com.au/adaptive-judo/" target="_blank" rel="noopener" class="btn primary btn-sm">🔗 Open JA Adaptive Judo &rarr;</a>
      </div>
    </article>

    <article class="doc-card">
      <div class="doc-meta">
        <span class="badge">Blind Sports Australia</span>
        <span class="muted small">National Partner</span>
      </div>
      <h3>Blind Sports Australia — Judo</h3>
      <p>Community sport resources, S.T.E.P.S. inclusion framework, and Australian vision-impaired judo support network.</p>
      <div class="doc-actions">
        <a href="https://blindsportsaustralia.com.au/judo/" target="_blank" rel="noopener" class="btn primary btn-sm">🔗 Open Blind Sports AU &rarr;</a>
      </div>
    </article>
  </div>
</div>

<!-- 3. Deaf & Hard of Hearing Judo — Full Subtitles -->
<div class="panel" id="auditory-challenged">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">聴覚障がい者柔道 · Deaf &amp; Hard-of-Hearing Support</div>
      <h2 style="margin:0;">Full Subtitles, Transcripts &amp; Visual Cue Guides</h2>
    </div>
    <span class="badge">Space Ready for Full Closed-Caption Transcripts</span>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Full captioned guidance, visual command references, and synchronized on-screen Kanji/Rōmaji/English subtitle overlays
    (already active on the <a href="<?= e(url('/gokyo')) ?>">Gokyo Sequential Player</a>) so no spoken instruction is ever missed.
  </p>

  <div class="kata-sets-grid">
    <div class="kata-set-card">
      <div class="set-num">Tatami Visual &amp; Tactile Commands</div>
      <h3>Referee &amp; Coach Signals</h3>
      <ul class="kata-tech-list">
        <li><strong>Hajime (始め):</strong> Clear visual arm sweep in line of sight (or gentle shoulder tap when positioned in ne-waza).</li>
        <li><strong>Matte (待て) / Sore-made (それまで):</strong> Unmistakable open-palm stop signal paired with tactile tap on the back/shoulder during close groundwork.</li>
        <li><strong>Osaekomi (抑え込み) / Toketa (解けた):</strong> Clear downward point and sweeping break gestures combined with visible mat clock indicators.</li>
      </ul>
    </div>

    <div class="kata-set-card">
      <div class="set-num">Full Subtitles &amp; Transcripts Space</div>
      <h3>Video Caption &amp; Transcript Library</h3>
      <p class="small muted" style="margin:0 0 8px;">
        Dedicated space for full verbatim English + Japanese subtitles (WebVTT / SRT) and written transcripts covering the Gokyo 40 throws, Kodomo-no-Kata, Nage-no-Kata, and dojo theory lessons.
      </p>
      <div class="callout" style="margin-top:8px; font-size:13px;">
        <strong>Tip:</strong> All embedded Kodokan YouTube players support YouTube Closed Captions (<code>CC</code>), and the <a href="<?= e(url('/gokyo')) ?>">Gokyo Study Player</a> includes a persistent on-screen Kanji, Rōmaji &amp; English subtitle overlay.
      </div>
    </div>
  </div>
</div>

<!-- 4. Braille Companion Booklet (Front-to-Middle English, Back-to-Middle Japanese) -->
<div class="panel" id="braille-booklet">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">点字ガイドブック · Bilingual Dos-à-Dos Companion Edition</div>
      <h2 style="margin:0;">Braille Companion Booklet (English ↔ Japanese Tenji)</h2>
    </div>
    <span class="badge">Front → Middle: English · Back → Middle: Japanese</span>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Designed as a reversible bilingual Braille reference booklet (<em>tête-bêche / dos-à-dos</em> format):
    reading from the <strong>front cover to the center</strong> in <strong>English Braille (UEB)</strong>, and flipping the booklet to read from the
    <strong>back cover to the center</strong> in <strong>Japanese Braille (Tenji · 点字)</strong>.
  </p>

  <div class="two-col" style="margin-top:14px;">
    <div class="kata-set-card">
      <div class="set-num">Front Cover &rarr; Middle · English (UEB Braille)</div>
      <h3>English Side Structure</h3>
      <ol class="kata-tech-list">
        <li><strong>The Three Core Mottos</strong> — Seiryoku Zen'yō, Jita Kyōei, and Keiko Fukuda's maxim.</li>
        <li><strong>Foundations &amp; Ukemi</strong> — Posture, balance-breaking (Happō-no-Kuzushi), and breakfall cues.</li>
        <li><strong>Gokyo-no-Waza (Groups 1–5)</strong> — All 40 throws in canonical 1–8 recitation order with brief tactile mechanics.</li>
        <li><strong>Katame-Waza &amp; Kata Summaries</strong> — Core pins, escapes, strangles, armlocks, and Nage-no-Kata sets.</li>
        <li><strong>Adaptive Mat &amp; Refereeing Cues</strong> — IBSA grip-start and tactile referee signals.</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-num">Back Cover &rarr; Middle · 日本語 (点字 · Japanese Tenji)</div>
      <h3>Japanese Side Structure (日本語点字)</h3>
      <ol class="kata-tech-list">
        <li><strong>柔道三訓 (Three Mottos)</strong> — せいりょくぜんよう・じたきょうえい・つよく やさしく うつくしく。</li>
        <li><strong>礼法・受身・基本動作</strong> — 姿勢・八方の崩し・受身。</li>
        <li><strong>五教の技（第一教〜第五教）</strong> — 講道館40本の正式名称（かな点字表記）と順番。</li>
        <li><strong>固め技・形一覧</strong> — 抑込技・絞技・関節技・投の形。</li>
        <li><strong>審判用語・道場用語集</strong> — 始め・待て・一本・技あり・抑え込み・解けた。</li>
      </ol>
    </div>
  </div>

  <div class="callout" style="margin-top:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div>
      <strong>Companion Booklet Files (BRF / Print-Ready PDF):</strong>
      <?php if ($hasBraillePdf || $hasBrailleBrf): ?>
        Files synced and ready for download or embossing.
      <?php else: ?>
        Space reserved — drop <code>Judo-Braille-Companion.pdf</code> or <code>.brf</code> into <code>portal/docs/</code> to activate direct downloads automatically.
      <?php endif; ?>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <?php if ($hasBraillePdf): ?>
        <a href="<?= e(url('/docs/Judo-Braille-Companion.pdf')) ?>" target="_blank" rel="noopener" class="btn primary btn-sm">📥 Download Braille PDF</a>
      <?php else: ?>
        <span class="btn-sm muted" style="opacity:0.75;">Braille PDF Slot Ready</span>
      <?php endif; ?>
      <?php if ($hasBrailleBrf): ?>
        <a href="<?= e(url('/docs/Judo-Braille-Companion.brf')) ?>" target="_blank" rel="noopener" class="btn primary btn-sm">📥 Download Embosser .BRF</a>
      <?php else: ?>
        <span class="btn-sm muted" style="opacity:0.75;">Embosser .BRF Slot Ready</span>
      <?php endif; ?>
    </div>
  </div>
</div>
