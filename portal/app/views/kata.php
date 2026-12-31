<?php /** @var array $poomsae */ ?>
<section class="page-head">
  <div class="eyebrow">Poomsae · 품새 · Official Kukkiwon Curriculum</div>
  <h1>Taegeuk &amp; Yudanja Poomsae Library</h1>
  <p class="lede">
    The eight Taegeuk colour-belt forms (<em>Il Jang</em> to <em>Pal Jang</em>) and Black Belt Yudanja patterns, linked directly to official <strong>Kukkiwon World Taekwondo Headquarters</strong> instructional videos.
  </p>
</section>

<div class="panel highlight-panel" style="margin-bottom:24px;">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
    <div>
      <h2 style="margin:0;">🇰🇷 Official Kukkiwon Poomsae Reference Player</h2>
      <span class="muted small">KUKKIWON WORLD TAEKWONDO HEADQUARTERS (<code>@kukkiwonpr</code>) — Standardised Taegeuk &amp; Black Belt Poomsae series.</span>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="https://www.youtube.com/playlist?list=PLSFr5pEwo7gRNGXHlU-ZVxzha5A0c_M3i" target="_blank" rel="noopener" class="btn-sm">▶ Kukkiwon Taegeuk Playlist ↗</a>
      <a href="https://www.youtube.com/@kukkiwonpr" target="_blank" rel="noopener" class="btn-sm">Official Kukkiwon Channel ↗</a>
    </div>
  </div>
  <div class="player" style="max-width:820px; margin:0 auto;">
    <iframe id="kukkiwon-player" width="100%" height="100%"
            src="https://www.youtube.com/embed/WhkjRruCBTo?list=PLSFr5pEwo7gRNGXHlU-ZVxzha5A0c_M3i&rel=0"
            title="Official Kukkiwon Poomsae Reference"
            frameborder="0"
            referrerpolicy="strict-origin-when-cross-origin"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen>
    </iframe>
  </div>
</div>

<div class="card">
  <div class="table-wrap" style="overflow-x:auto;">
    <table class="data-table" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Poomsae</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Trigram / Meaning</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Grade</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border);">Key Focus</th>
          <th style="text-align:left; padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">Kukkiwon Video</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($poomsae as $p): ?>
          <tr>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); font-weight:600;"><?= e($p['name']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><em><?= e($p['meaning']) ?></em></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;"><span class="pill"><?= e($p['grade']) ?></span></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border);"><?= e($p['focus']) ?></td>
            <td style="padding:10px 12px; border-bottom:1px solid var(--border); white-space:nowrap;">
              <?php if (!empty($p['video_id'])): ?>
                <button type="button" class="btn-sm" onclick="document.getElementById('kukkiwon-player').src='https://www.youtube.com/embed/<?= e($p['video_id']) ?>?rel=0&autoplay=1'; document.getElementById('kukkiwon-player').scrollIntoView({behavior:'smooth', block:'center'});">▶ Play</button>
              <?php endif; ?>
              <?php if (!empty($p['youtube_url'])): ?>
                <a href="<?= e($p['youtube_url']) ?>" target="_blank" rel="noopener" class="btn-sm">YouTube ↗</a>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
