<?php
/** @var array $user */
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Video Vault
</div>

<div class="mod-head">
  <div class="eyebrow">Technical Video Vault · 動画</div>
  <h1>Video Demonstrations &amp; Analysis</h1>
  <p class="lede">
    Official instructional videos from the Kodokan and the International Judo Federation (IJF).
    Local MP4 videos placed in <code>videos/</code> are also streamed here with byte-range seek support.
  </p>
</div>

<div class="video-grid">
  <!-- Video 0: Gokyo-no-Waza 80 Throws in 4 Minutes (Spoken Japanese) -->
  <div class="panel video-card-panel">
    <h3>Gokyo-no-Waza — 40 Throws Spoken in Japanese (5 mins)</h3>
    <div class="player">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/uJ-4pOtwFMg?rel=0"
              title="Gokyo-no-Waza Spoken in Japanese"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="intro small">
      All 40 Gokyo throws demonstrated left &amp; right in canonical Dai-Ikkyo to Dai-Gokyo order with Japanese names spoken aloud. Use the <a href="<?= e(url('/gokyo')) ?>">Gokyo Auto-Player</a> for official Kodokan belt-by-belt reels.
    </p>
  </div>

  <!-- Video 1: Kodokan 67 Throws -->
  <div class="panel video-card-panel">
    <h3>Kodokan 67 Throwing Techniques (Nage-Waza)</h3>
    <div class="player">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/RTPxyhdy4qs?rel=0"
              title="Kodokan 67 Throws"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="intro small">
      The complete 67 Kodokan throws demonstrated by senior instructors. See the <a href="<?= e(url('/gokyo')) ?>">Gokyo page</a> for clickable timestamps.
    </p>
  </div>

  <!-- Video 2: Nage-no-Kata -->
  <div class="panel video-card-panel">
    <h3>Nage-no-Kata (投の形 — Forms of Throwing)</h3>
    <div class="player">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/6HpFXUKxcDw?rel=0"
              title="Kodokan Nage-no-Kata"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="intro small">
      Formal Kodokan demonstration covering all 5 sets (Te, Koshi, Ashi, Ma-sutemi, Yoko-sutemi waza).
    </p>
  </div>

  <!-- Video 3: Katame-Waza -->
  <div class="panel video-card-panel">
    <h3>Katame-Waza (固め技 — Pins &amp; Escapes)</h3>
    <div class="player">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/-wWofHkMC7M?rel=0"
              title="Kodokan Katame-Waza"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="intro small">
      Osaekomi-waza pinning demonstrations, bridge &amp; shrimp escapes, and weight distribution principles.
    </p>
  </div>

  <!-- Video 4: Shime-Waza -->
  <div class="panel video-card-panel">
    <h3>Shime-Waza (絞技 — Strangles &amp; Chokes)</h3>
    <div class="player">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/yvOMQl1Qmow?rel=0"
              title="Kodokan Shime-Waza"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="intro small">
      Cross strangles, sliding lapel chokes, naked chokes, and tap-out safety protocols.
    </p>
  </div>
</div>
