<?php
/** @var array $user @var array $gokyo @var array $progress */

// Build JSON playlist manifest for the YouTube IFrame Sequential Auto-Player
$playlistData = [];
foreach ($gokyo as $gKey => $group) {
    $items = [];
    foreach ($group['throws'] as $t) {
        $parts = explode(':', $t['vid_time']);
        $fullStart = 0;
        if (count($parts) === 3) {
            $fullStart = ((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2];
        } elseif (count($parts) === 2) {
            $fullStart = ((int)$parts[0] * 60) + (int)$parts[1];
        }
        $items[] = [
            'group' => $gKey,
            'groupName' => $group['name'],
            'order' => $t['order'],
            'name' => $t['name'],
            'kanji' => $t['kanji'],
            'trans' => $t['trans'],
            'kodokanId' => $t['kodokan_id'],
            'clipStart' => (int)$t['clip_start'],
            'clipEnd' => (int)$t['clip_end'],
            'fullStart' => $fullStart,
            'fullEnd' => $fullStart + 28,
            'vidTime' => $t['vid_time'],
        ];
    }
    $playlistData[$gKey] = $items;
}
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>"><?= e(term('nav_curriculum')) ?></a> &nbsp;/&nbsp; Gokyo-no-Waza (40 Throws)
</div>

<div class="mod-head">
  <div class="eyebrow">Kodokan Technical Curriculum · 五教の技 · Canonical 1–8 Order</div>
  <h1>Gokyo-no-Waza — Sequential Grading Study Player</h1>
  <p class="lede">
    Formulated in 1895 and revised in 1920 by the Kodokan, the Gokyo comprises 40 throwing techniques in five groups of eight.
    Study the <strong>5-minute JudoWayOfLife spoken Japanese recitation reel</strong>, or use our <strong>Sequential Kodokan Auto-Player</strong> below to watch any belt group's 8 throws stitched automatically in canonical 1–8 grading order.
  </p>
</div>

<!-- Featured 5-Minute Spoken Japanese Recitation Reference (JudoWayOfLife) -->
<div class="panel highlight-panel" style="margin-bottom:28px;">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:14px;">
    <div>
      <h2 style="margin:0;">🇯🇵 Quick Recitation Study: All 40 Gokyo Throws Spoken in Japanese (5 mins)</h2>
      <span class="muted small">JudoWayOfLife — Left &amp; right demonstrations with each Japanese throw name spoken twice in exact Dai-Ikkyo to Dai-Gokyo order.</span>
    </div>
    <a href="https://www.youtube.com/watch?v=uJ-4pOtwFMg" target="_blank" rel="noopener" class="btn-sm">Open on YouTube &rarr;</a>
  </div>
  <div class="player" style="max-width: 820px; margin: 0 auto;">
    <iframe width="100%" height="100%"
            src="https://www.youtube.com/embed/uJ-4pOtwFMg?rel=0"
            title="Gokyo-no-Waza 80 Throws in 4 Minutes with Japanese Names"
            frameborder="0"
            referrerpolicy="strict-origin-when-cross-origin"
            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
            allowfullscreen>
    </iframe>
  </div>
</div>

<!-- Interactive Sequential Kodokan Auto-Player -->
<div class="panel" id="gokyo-studio">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:14px; margin-bottom:14px;">
    <div>
      <h2 style="margin:0;">🎬 Kodokan Sequential Belt Reel Auto-Player</h2>
      <p class="muted small" style="margin:4px 0 0;">
        Automatically chains the official <strong>KODOKAN × IJF Academy</strong> demonstrations in exact <strong>1 → 8 Gokyo order</strong> (approx. 1–2 throws/angles per technique).
        You can review the live second counter below to suggest exact custom end times for any throw.
      </p>
    </div>
    <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
      <label style="flex-direction:row; align-items:center; gap:6px; font-size:13px; margin:0; cursor:pointer;">
        <input type="checkbox" id="gokyo-sub-toggle" checked>
        Show Kanji / Romaji Subtitles
      </label>
      <label style="flex-direction:row; align-items:center; gap:6px; font-size:13px; margin:0;">
        Source:
        <select id="gokyo-source-mode" class="select-box" style="padding:6px 10px; font-size:13px;">
          <option value="kodokan_clips" selected>Official Kodokan Individual Clips (0:05 → 0:15, Crisp HD)</option>
          <option value="kodokan_full">Full Kodokan 67 Video RTPxyhdy4qs (Start → +28s)</option>
        </select>
      </label>
    </div>
  </div>

  <!-- One-Click Belt Group Play Buttons -->
  <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px;">
    <button type="button" class="btn primary gokyo-play-group" data-group="ikkyo" aria-pressed="true">▶ Play Dai-Ikkyo (5th Kyu · 1–8)</button>
    <button type="button" class="btn gokyo-play-group" data-group="nikyo" aria-pressed="false">▶ Play Dai-Nikyo (4th Kyu · 1–8)</button>
    <button type="button" class="btn gokyo-play-group" data-group="sankyo" aria-pressed="false">▶ Play Dai-Sankyo (3rd Kyu · 1–8)</button>
    <button type="button" class="btn gokyo-play-group" data-group="yonkyo" aria-pressed="false">▶ Play Dai-Yonkyo (2nd Kyu · 1–8)</button>
    <button type="button" class="btn gokyo-play-group" data-group="gokyo" aria-pressed="false">▶ Play Dai-Gokyo (1st Kyu · 1–8)</button>
    <button type="button" class="btn gokyo-play-group" data-group="all" aria-pressed="false">▶ Play All 40 in Order</button>
  </div>

  <!-- Now Playing Status Banner + Controls -->
  <div id="gokyo-now-playing" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; padding:12px 16px; background:var(--accent-ghost); border:1px solid var(--accent-border); border-radius:10px; margin-bottom:14px;">
    <div>
      <div class="small muted" id="np-group-label">Ready — Select a belt group above or click any throw below</div>
      <div style="font-size:18px; font-weight:700; color:var(--accent);" id="np-throw-title">
        1. De Ashi Harai · 出足払 (Advanced Foot Sweep)
      </div>
    </div>
    <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
      <span class="mono badge" id="np-timer" style="font-size:12.5px;">Clip: 5s → 13s (Now: 0s)</span>
      <button type="button" class="btn-sm" id="np-prev">&larr; Prev</button>
      <button type="button" class="btn-sm" id="np-next">Next &rarr;</button>
      <button type="button" class="btn-sm" id="np-stop">■ Stop Auto-Chain</button>
    </div>
  </div>

  <!-- YouTube IFrame API Target with Live Kanji / Romaji Subtitle Overlay -->
  <div class="video-container" style="margin-bottom:8px;">
    <div class="player" style="position:relative;">
      <div id="kodokan-yt-player" style="width:100%; height:100%;"></div>
      <div id="gokyo-subtitle-overlay" style="position:absolute; left:14px; top:14px; background:rgba(15,23,42,0.40); color:#fff; padding:6px 14px; border-radius:9px; border:1px solid rgba(212,175,55,0.45); text-align:left; pointer-events:none; max-width:85%; backdrop-filter:blur(2px); text-shadow:0 1px 4px rgba(0,0,0,0.85); z-index:5;">
        <div id="sub-kanji" style="font-family:'Noto Serif JP', serif; font-size:20px; font-weight:700; color:#FDE68A; line-height:1.15;">1. 出足払</div>
        <div id="sub-romaji" style="font-size:14px; font-weight:700; letter-spacing:0.03em; margin-top:1px;">De Ashi Harai</div>
        <div id="sub-en" style="font-size:11.5px; color:#E2E8F0;">Advanced Foot Sweep · Dai-Ikkyo</div>
      </div>
    </div>
    <p class="video-caption">
      <strong>Chained / Sequential Playback Tip:</strong> If the player pauses between chained video excerpts (due to browser autoplay restrictions), simply <strong>click directly on the video</strong> and playback will resume automatically.
      Uncheck <strong>Show Kanji / Romaji Subtitles</strong> above to test yourself reciting the throw names without hints, or watch the <code>Now: Xs</code> timer to note exact custom start/end seconds for any throw.
    </p>
  </div>
</div>

<!-- Gokyo Groups Tables -->
<div class="gokyo-groups">
  <?php foreach ($gokyo as $key => $group): ?>
  <div class="panel gokyo-panel" id="group-<?= e($key) ?>">
    <div class="gokyo-head" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:10px;">
      <div>
        <h2 style="margin:0;"><?= e($group['name']) ?></h2>
        <span class="badge"><?= e($group['grade']) ?></span>
      </div>
      <div style="display:flex; gap:8px; align-items:center;">
        <button type="button" class="btn-sm gokyo-play-group" data-group="<?= e($key) ?>">▶ Auto-Play All 8 in Order</button>
        <?php if (!empty($group['grade_slug'])): ?>
          <a href="<?= e(url('/grade/' . $group['grade_slug'])) ?>" class="btn-sm">Open Checklist &rarr;</a>
        <?php endif; ?>
      </div>
    </div>

    <div class="throw-table-wrap">
      <table class="throw-table">
        <thead>
          <tr>
            <th>#</th>
            <th>Technique (Romaji)</th>
            <th>Kanji</th>
            <th>Classification</th>
            <th>English Translation</th>
            <th>Kodokan Clip (Approx Window)</th>
            <th>Full 67 Video Marker</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($group['throws'] as $idx => $t):
            $parts = explode(':', $t['vid_time']);
            $seconds = (count($parts) === 3)
                ? (((int)$parts[0] * 3600) + ((int)$parts[1] * 60) + (int)$parts[2])
                : (((int)$parts[0] * 60) + (int)$parts[1]);
          ?>
          <tr class="gokyo-throw-row" id="throw-row-<?= e($key) ?>-<?= $idx ?>">
            <td class="bold muted"><?= (int)$t['order'] ?></td>
            <td class="bold"><?= e($t['name']) ?></td>
            <td class="kanji-col"><?= e($t['kanji']) ?></td>
            <td><span class="type-tag"><?= e($t['type']) ?></span></td>
            <td class="muted"><?= e($t['trans']) ?></td>
            <td>
              <button type="button"
                      class="time-jump-link gokyo-play-single"
                      style="border:0; cursor:pointer;"
                      data-group="<?= e($key) ?>"
                      data-index="<?= $idx ?>"
                      data-mode="kodokan_clips">
                ▶ <?= (int)$t['clip_start'] ?>s–<?= (int)$t['clip_end'] ?>s (Kodokan)
              </button>
            </td>
            <td>
              <button type="button"
                      class="time-jump-link gokyo-play-single"
                      style="border:0; cursor:pointer;"
                      data-group="<?= e($key) ?>"
                      data-index="<?= $idx ?>"
                      data-mode="kodokan_full">
                ⏱️ <?= e($t['vid_time']) ?>
              </button>
              <a href="https://youtu.be/RTPxyhdy4qs?t=<?= $seconds ?>" target="_blank" rel="noopener" class="small muted" title="Open on YouTube" style="margin-left:4px;">↗</a>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
  <?php endforeach; ?>
</div>

<script>
window.GOKYO_PLAYLISTS = <?= json_encode($playlistData, JSON_UNESCAPED_UNICODE) ?>;
</script>
<script>
(function () {
  var ytPlayer = null;
  var playerReady = false;
  var activeQueue = [];
  var queueIdx = 0;
  var autoChain = false;
  var sourceMode = 'kodokan_clips';
  var pollTimer = null;
  var clipHasPlayed = false;
  var advancing = false;
  var lastLoadTs = 0;

  var modeSelect = document.getElementById('gokyo-source-mode');
  var subToggle = document.getElementById('gokyo-sub-toggle');
  var subOverlay = document.getElementById('gokyo-subtitle-overlay');
  var subKanji = document.getElementById('sub-kanji');
  var subRomaji = document.getElementById('sub-romaji');
  var subEn = document.getElementById('sub-en');
  var npGroup = document.getElementById('np-group-label');
  var npTitle = document.getElementById('np-throw-title');
  var npTimer = document.getElementById('np-timer');

  if (subToggle && subOverlay) {
    subToggle.addEventListener('change', function () {
      subOverlay.style.display = subToggle.checked ? '' : 'none';
    });
  }

  function getClipSpec(item) {
    if (sourceMode === 'kodokan_full') {
      return { videoId: 'RTPxyhdy4qs', start: item.fullStart, end: item.fullEnd, label: item.vidTime + ' → +28s' };
    }
    return { videoId: item.kodokanId, start: item.clipStart, end: item.clipEnd, label: item.clipStart + 's → ' + item.clipEnd + 's' };
  }

  function getLoadedVideoId() {
    if (!ytPlayer || typeof ytPlayer.getVideoData !== 'function') return '';
    var data = ytPlayer.getVideoData();
    return (data && data.video_id) ? data.video_id : '';
  }

  function highlightRow(item) {
    document.querySelectorAll('.gokyo-throw-row').forEach(function (r) {
      r.style.background = '';
    });
    if (!item) return;
    var row = document.getElementById('throw-row-' + item.group + '-' + (item.order - 1));
    if (row) row.style.background = 'var(--ok-bg)';
  }

  function playCurrent() {
    if (!activeQueue.length || queueIdx < 0 || queueIdx >= activeQueue.length) {
      autoChain = false;
      advancing = false;
      return;
    }
    clipHasPlayed = false;
    advancing = false;
    lastLoadTs = Date.now();

    var item = activeQueue[queueIdx];
    var spec = getClipSpec(item);
    highlightRow(item);

    if (npGroup) {
      npGroup.textContent = item.groupName + ' · Throw ' + (queueIdx + 1) + ' of ' + activeQueue.length + (autoChain ? ' (Auto-Chaining)' : ' (Single Clip)');
    }
    if (npTitle) {
      npTitle.textContent = item.order + '. ' + item.name + ' · ' + item.kanji + ' (' + item.trans + ')';
    }
    if (subKanji) subKanji.textContent = item.order + '. ' + item.kanji;
    if (subRomaji) subRomaji.textContent = item.name;
    if (subEn) subEn.textContent = item.trans + ' · ' + item.groupName;
    if (npTimer) {
      npTimer.textContent = 'Window: ' + spec.label + ' (Now: ' + spec.start + 's)';
    }

    if (playerReady && ytPlayer && typeof ytPlayer.loadVideoById === 'function') {
      ytPlayer.loadVideoById({
        videoId: spec.videoId,
        startSeconds: spec.start,
        endSeconds: spec.end
      });
    }
  }

  function advanceQueue() {
    if (!autoChain || advancing || !clipHasPlayed) return;
    if (Date.now() - lastLoadTs < 1200) return;
    advancing = true;
    clipHasPlayed = false;

    if (queueIdx < activeQueue.length - 1) {
      queueIdx++;
      playCurrent();
    } else {
      autoChain = false;
      advancing = false;
      if (ytPlayer && typeof ytPlayer.pauseVideo === 'function') {
        ytPlayer.pauseVideo();
      }
      if (npGroup) npGroup.textContent = '✓ Finished playing sequence!';
    }
  }

  function setActiveGroupButton(groupKey) {
    document.querySelectorAll('.gokyo-play-group').forEach(function (btn) {
      var isMatch = btn.getAttribute('data-group') === groupKey;
      btn.classList.toggle('primary', isMatch);
      btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
    });
  }

  function startGroup(groupKey, startIdx, shouldChain, overrideMode) {
    setActiveGroupButton(groupKey);
    if (overrideMode && modeSelect) {
      modeSelect.value = overrideMode;
      sourceMode = overrideMode;
    } else if (modeSelect) {
      sourceMode = modeSelect.value;
    }

    if (groupKey === 'all') {
      activeQueue = []
        .concat(window.GOKYO_PLAYLISTS.ikkyo || [])
        .concat(window.GOKYO_PLAYLISTS.nikyo || [])
        .concat(window.GOKYO_PLAYLISTS.sankyo || [])
        .concat(window.GOKYO_PLAYLISTS.yonkyo || [])
        .concat(window.GOKYO_PLAYLISTS.gokyo || []);
    } else {
      activeQueue = (window.GOKYO_PLAYLISTS[groupKey] || []).slice();
    }

    queueIdx = startIdx || 0;
    autoChain = !!shouldChain;
    playCurrent();

    var studio = document.getElementById('gokyo-studio');
    if (studio) studio.scrollIntoView({ behavior: 'smooth', block: 'start' });
  }

  // Load YouTube IFrame API asynchronously
  var tag = document.createElement('script');
  tag.src = 'https://www.youtube.com/iframe_api';
  document.head.appendChild(tag);

  window.onYouTubeIframeAPIReady = function () {
    ytPlayer = new YT.Player('kodokan-yt-player', {
      videoId: '4BUUvqxi_Kk',
      host: 'https://www.youtube.com',
      playerVars: { rel: 0, modestbranding: 1, start: 5, end: 13, origin: window.location.origin },
      events: {
        onReady: function () {
          playerReady = true;
          if (pollTimer) clearInterval(pollTimer);
          pollTimer = setInterval(function () {
            if (!ytPlayer || typeof ytPlayer.getCurrentTime !== 'function') return;
            var item = activeQueue[queueIdx];
            if (!item) return;
            var spec = getClipSpec(item);
            var loadedId = getLoadedVideoId();
            var curRaw = ytPlayer.getCurrentTime() || 0;
            var cur = Math.floor(curRaw);

            if (loadedId === spec.videoId) {
              if (npTimer) {
                npTimer.textContent = 'Window: ' + spec.label + ' (Now: ' + cur + 's)';
              }
              if (ytPlayer.getPlayerState && ytPlayer.getPlayerState() === YT.PlayerState.PLAYING) {
                // Mark clip active once playback is genuinely inside the clip window
                if (!clipHasPlayed && curRaw >= Math.max(0, spec.start - 2) && curRaw < spec.end) {
                  clipHasPlayed = true;
                }
                // Safety fallback: advance once clip reaches endSeconds
                if (autoChain && clipHasPlayed && curRaw >= spec.end) {
                  advanceQueue();
                }
              }
            }
          }, 400);
        },
        onStateChange: function (ev) {
          var item = activeQueue[queueIdx];
          if (!item) return;
          var spec = getClipSpec(item);
          var loadedId = getLoadedVideoId();

          if (ev.data === YT.PlayerState.PLAYING) {
            var curRaw = (ytPlayer && typeof ytPlayer.getCurrentTime === 'function') ? (ytPlayer.getCurrentTime() || 0) : 0;
            if (loadedId === spec.videoId && curRaw < spec.end) {
              clipHasPlayed = true;
            }
          } else if (ev.data === YT.PlayerState.ENDED) {
            if (loadedId === spec.videoId) {
              advanceQueue();
            }
          }
        }
      }
    });
  };

  document.addEventListener('DOMContentLoaded', function () {
    if (modeSelect) {
      modeSelect.addEventListener('change', function () {
        sourceMode = modeSelect.value;
        if (activeQueue.length) playCurrent();
      });
    }

    document.querySelectorAll('.gokyo-play-group').forEach(function (btn) {
      btn.addEventListener('click', function () {
        startGroup(btn.getAttribute('data-group'), 0, true, null);
      });
    });

    document.querySelectorAll('.gokyo-play-single').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var g = btn.getAttribute('data-group');
        var i = parseInt(btn.getAttribute('data-index') || '0', 10);
        var m = btn.getAttribute('data-mode');
        startGroup(g, i, false, m);
      });
    });

    var prevBtn = document.getElementById('np-prev');
    var nextBtn = document.getElementById('np-next');
    var stopBtn = document.getElementById('np-stop');
    if (prevBtn) prevBtn.addEventListener('click', function () {
      if (queueIdx > 0) { queueIdx--; playCurrent(); }
    });
    if (nextBtn) nextBtn.addEventListener('click', function () {
      if (queueIdx < activeQueue.length - 1) { queueIdx++; playCurrent(); }
    });
    if (stopBtn) stopBtn.addEventListener('click', function () {
      autoChain = false;
      if (ytPlayer && ytPlayer.pauseVideo) ytPlayer.pauseVideo();
      if (npGroup) npGroup.textContent = 'Paused (Auto-Chain stopped)';
    });

    // Auto-start if URL hash specifies a group e.g. #play-ikkyo
    if (location.hash && location.hash.startsWith('#play-')) {
      var targetGrp = location.hash.replace('#play-', '');
      setTimeout(function () {
        if (window.GOKYO_PLAYLISTS[targetGrp]) startGroup(targetGrp, 0, true, null);
      }, 900);
    }
  });
})();
</script>
