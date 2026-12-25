<?php
/** @var array $user */
$biraki2026 = [
    ['key' => 'nage', 'title' => 'Nage-no-Kata (投の形)', 'yt' => 'slJn4tN9sTw', 'performers' => 'Genta Iteaya (5th Dan) & Kento Iwanaga (5th Dan) · Official KODOKAN'],
    ['key' => 'katame', 'title' => 'Katame-no-Kata (固の形)', 'yt' => 'oKaCgO0FdPk', 'performers' => 'Shinichi Harada (8th Dan) & Tokuso Nambo (7th Dan) · Official KODOKAN'],
    ['key' => 'kime', 'title' => 'Kime-no-Kata (極の形)', 'yt' => 'o_Xd_kteMzc', 'performers' => 'Koji Kawase (5th Dan) & Tomoya Ono (5th Dan) · Official KODOKAN'],
    ['key' => 'goshin', 'title' => 'Kodokan Goshin-jutsu (講道館護身術)', 'yt' => 'Y3eydFDVhw0', 'performers' => 'Mikihiro Mukai (8th Dan) & Shusaku Kiryu (6th Dan) · Official KODOKAN'],
    ['key' => 'itsutsu', 'title' => 'Itsutsu-no-Kata (五の形)', 'yt' => 'loxViHaUECw', 'performers' => 'Shuji Oshima (8th Dan) & Kenshiro Fukuchi (7th Dan) · Official KODOKAN'],
    ['key' => 'koshiki', 'title' => 'Koshiki-no-Kata (古式の形)', 'yt' => '0ogInJoj9Bs', 'performers' => 'Yoshihisa Doba (8th Dan) & Yoshiharu Makishi (8th Dan) · 2026 Kagami Biraki'],
];
?>

<div class="crumbs">
  <a href="<?= e(url('/')) ?>">Syllabus</a> &nbsp;/&nbsp; Kata (Formal Forms)
</div>

<div class="mod-head">
  <div class="eyebrow">The Classical Forms of Kodokan Judo · 形</div>
  <h1>Kata (Formal Forms &amp; 2026 Kodokan Kagami Biraki)</h1>
  <p class="lede">
    Kata preserves the theoretical and martial principles of Judo in pure form. Explore demonstrations from the
    <strong>2026 Kodokan Kagami Biraki Festival (令和8年講道館鏡開式)</strong> alongside complete breakdowns of
    <em>Kodomo-no-Kata</em>, <em>Nage-no-Kata</em>, <em>Katame-no-Kata</em>, <em>Jū-no-Kata</em>, <em>Kime-no-Kata</em>,
    <em>Kodokan Goshin-jutsu</em>, <em>Gō-no-Kata</em>, <em>Seiryoku Zen'yō Kokumin Taiiku no Kata</em>,
    <em>Itsutsu-no-Kata</em>, and <em>Koshiki-no-Kata</em>.
  </p>
  <div class="tab-pills">
    <a href="#biraki-2026" class="tab-pill active">2026 Kagami Biraki Videos</a>
    <a href="#kodomo-no-kata" class="tab-pill">Kodomo-no-Kata</a>
    <a href="#nage-no-kata" class="tab-pill">Nage-no-Kata</a>
    <a href="#katame-no-kata" class="tab-pill">Katame-no-Kata</a>
    <a href="#dan-katas" class="tab-pill">Jū / Kime / Goshin</a>
    <a href="#go-no-kata" class="tab-pill">Gō-no-Kata</a>
    <a href="#go-no-sen-no-kata" class="tab-pill">Go-no-Sen-no-Kata (後の先の形)</a>
    <a href="#seiryoku-kata" class="tab-pill">Seiryoku Zen'yō Kokumin Taiiku</a>
    <a href="#itsutsu-no-kata" class="tab-pill">Itsutsu-no-Kata</a>
    <a href="#koshiki-no-kata" class="tab-pill">Koshiki-no-Kata</a>
    <a href="#kodokan-kata-ref" class="tab-pill">Kodokan Kata Links &amp; Texts</a>
  </div>
</div>

<!-- 2026 Kodokan Kagami Biraki Festival Video Player -->
<div class="panel highlight-panel" id="biraki-2026">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:12px; margin-bottom:12px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">令和8年講道館鏡開式 · New Year's Opening Ceremony</div>
      <h2 style="margin:0;">2026 Kodokan Kagami Biraki Festival — Kata Demonstrations</h2>
      <p class="muted small" style="margin:4px 0 0;">
        Select any available 2026 Kagami Biraki demonstration below to load the official Kodokan footage directly in the player.
      </p>
    </div>
    <a href="https://www.youtube.com/@KODOKANJUDO/search?query=Kagami%20Biraki%202026" target="_blank" rel="noopener" class="btn-sm">
      KODOKAN Official YouTube ↗
    </a>
  </div>

  <div class="tab-pills" style="margin-bottom:14px;">
    <?php foreach ($biraki2026 as $idx => $v): ?>
      <button type="button"
              class="tab-pill biraki-btn <?= $idx === 0 ? 'active' : '' ?>"
              data-yt="<?= e($v['yt']) ?>"
              data-title="<?= e($v['title']) ?>"
              data-performers="<?= e($v['performers']) ?>">
        ▶ <?= e($v['title']) ?>
      </button>
    <?php endforeach; ?>
    <a href="https://www.youtube.com/@KODOKANJUDO/search?query=Kagami%20Biraki%202026%20Ju-no-Kata" target="_blank" rel="noopener" class="tab-pill" title="Search 2026 Ju-no-Kata on KODOKAN YouTube">
      Jū-no-Kata (柔の形) on KODOKAN ↗
    </a>
  </div>

  <div class="video-container" style="margin-bottom:0;">
    <div class="player" style="max-width:860px; margin:0 auto;">
      <iframe id="biraki-iframe"
              width="100%" height="100%"
              src="https://www.youtube.com/embed/slJn4tN9sTw?rel=0"
              title="2026 Kodokan Kagami Biraki Ceremony — Nage-no-Kata"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption" id="biraki-caption">
      <strong>2026 Kodokan Kagami Biraki — Nage-no-Kata (投の形):</strong> Genta Iteaya (5th Dan) &amp; Kento Iwanaga (5th Dan) · Official KODOKAN
    </p>
  </div>
</div>

<!-- Kodomo No Kata Section (Kids & Youth Advanced Track) -->
<div class="panel" id="kodomo-no-kata">
  <div class="panel-head-flex" style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <h2>Kodomo-no-Kata (子どもの形 — Forms for Children &amp; Youth)</h2>
      <p class="intro" style="margin-bottom:0;">
        Developed jointly by the Kodokan and IJF to teach safe falling, movement, throwing, and holding in progressive sets.
        Kids and juniors who demonstrate the prescribed sets during grading are awarded an <strong>Advanced Grade</strong> certificate.
        (If a student does not pass the Kata component, they still receive their Standard Grade with constructive guidance.)
      </p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="https://www.youtube.com/watch?v=FhwV1BjPYJQ" target="_blank" rel="noopener" class="btn-sm">▶ Full Kodomo-no-Kata Video ↗</a>
      <a href="https://www.youtube.com/watch?v=DuIyaYqNszU&list=PLtz539PTepc30cdknyAOAJhdVR2ZoWiC3" target="_blank" rel="noopener" class="btn-sm">▶ Kodomo-no-Kata Playlist ↗</a>
    </div>
  </div>

  <div class="two-col" style="margin-top:16px; gap:16px;">
    <div class="video-container" style="margin-bottom:0;">
      <div class="player">
        <iframe width="100%" height="100%"
                src="https://www.youtube.com/embed/FhwV1BjPYJQ?rel=0"
                title="Kodomo-no-Kata Demonstration"
                frameborder="0"
                referrerpolicy="strict-origin-when-cross-origin"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
        </iframe>
      </div>
      <p class="video-caption">Kodomo-no-Kata — Full Demonstration Reference.</p>
    </div>

    <div class="video-container" style="margin-bottom:0;">
      <div class="player">
        <iframe width="100%" height="100%"
                src="https://www.youtube.com/embed/DuIyaYqNszU?list=PLtz539PTepc30cdknyAOAJhdVR2ZoWiC3&rel=0"
                title="Kodomo-no-Kata Instructional Playlist"
                frameborder="0"
                referrerpolicy="strict-origin-when-cross-origin"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                allowfullscreen>
        </iframe>
      </div>
      <p class="video-caption">Kodomo-no-Kata — Set-by-Set Playlist (use playlist menu in top-right of player).</p>
    </div>
  </div>

  <div class="kata-sets-grid" style="margin-top: 16px;">
    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">Prologue &amp; Set 1 · Foundations</span>
        <h3>Reiho, Ukemi &amp; Movement</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Ritsurei &amp; Zarei</strong> — Standing &amp; kneeling bows</li>
        <li><strong>Ushiro &amp; Yoko Ukemi</strong> — Back &amp; side breakfalls</li>
        <li><strong>Mae-mawari Ukemi</strong> — Forward rolling breakfall</li>
        <li><strong>Ayumi-ashi &amp; Tai-sabaki</strong> — Stepping &amp; body turns</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">Sets 2 &amp; 3 · 5th Kyu (Advanced)</span>
        <h3>First Throws &amp; Scarf Hold</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>O-Soto-Otoshi / O-Soto-Gari</strong> — Major outer drop/reap</li>
        <li><strong>De-Ashi-Harai</strong> — Advanced foot sweep</li>
        <li><strong>Kesa-Gatame</strong> — Scarf hold &amp; control</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">Sets 4 &amp; 5 · 4th Kyu (Advanced)</span>
        <h3>Hip Throws &amp; Four-Quarters Pin</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>O-Goshi &amp; Ippon-Seoi-Nage</strong> — Major hip &amp; shoulder throw</li>
        <li><strong>Ko-Uchi-Gari</strong> — Minor inner reap</li>
        <li><strong>Yoko-Shiho-Gatame &amp; Kami-Shiho-Gatame</strong> — Pins &amp; escapes</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">Sets 6 &amp; 7 · 3rd Kyu (Advanced)</span>
        <h3>Dynamic Throws &amp; Transitions</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Tai-Otoshi &amp; Harai-Goshi</strong> — Body drop &amp; sweeping hip</li>
        <li><strong>Uchi-Mata &amp; Tomoe-Nage</strong> — Inner thigh &amp; circle throw</li>
        <li><strong>Tate-Shiho-Gatame</strong> — Vertical mount transition</li>
      </ol>
    </div>
  </div>
</div>

<!-- Nage No Kata Section -->
<div class="panel" id="nage-no-kata">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <div>
      <h2 style="margin:0;">Nage-no-Kata (投の形 — Forms of Throwing)</h2>
      <p class="intro small" style="margin:4px 0 0;">15 techniques demonstrated right and left in five classical sets with formal Reiho.</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="https://www.youtube.com/watch?v=slJn4tN9sTw" target="_blank" rel="noopener" class="btn-sm">2026 Kagami Biraki ↗</a>
      <a href="https://youtu.be/6HpFXUKxcDw" target="_blank" rel="noopener" class="btn-sm">Classic Instructional ↗</a>
    </div>
  </div>

  <div class="video-container" style="margin-top:14px;">
    <div class="player" style="max-width:820px; margin:0 auto;">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/6HpFXUKxcDw?rel=0"
              title="Kodokan Nage-no-Kata Official Instructional Demonstration"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption">Official Kodokan Instructional Demonstration of Nage-no-Kata (see 2026 Kagami Biraki player above for this year's festival demonstration).</p>
  </div>

  <div class="kata-sets-grid">
    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">1st Set · 3rd Kyu (Adv: 4th Kyu)</span>
        <h3>Te-Waza (手技 · Hand)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Uki Otoshi</strong> (浮落) — Floating Drop</li>
        <li><strong>Seoi Nage</strong> (背負投) — Shoulder Throw</li>
        <li><strong>Kata Guruma</strong> (肩車) — Shoulder Wheel</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">2nd Set · 2nd Kyu (Adv: 3rd Kyu)</span>
        <h3>Koshi-Waza (腰技 · Hip)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Uki Goshi</strong> (浮腰) — Floating Hip</li>
        <li><strong>Harai Goshi</strong> (払腰) — Sweeping Hip</li>
        <li><strong>Tsurikomi Goshi</strong> (釣込腰) — Lifting Pulling Hip</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">3rd Set · 1st Kyu (Adv: 2nd Kyu)</span>
        <h3>Ashi-Waza (足技 · Foot/Leg)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Okuri Ashi Harai</strong> (送足払) — Sweeping Ankle</li>
        <li><strong>Sasae Tsurikomi Ashi</strong> (支釣込足) — Propping Drawing Ankle</li>
        <li><strong>Uchi Mata</strong> (内股) — Inner Thigh Throw</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">4th Set · 1st Dan (Adv: 1st Kyu)</span>
        <h3>Ma-Sutemi-Waza (真捨身技)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Tomoe Nage</strong> (巴投) — Stomach Throw</li>
        <li><strong>Ura Nage</strong> (裏投) — Rear Throw</li>
        <li><strong>Sumi Gaeshi</strong> (隅返) — Corner Throw</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">5th Set · 1st Dan (Adv: 1st Kyu)</span>
        <h3>Yoko-Sutemi-Waza (横捨身技)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Yoko Gake</strong> (横掛) — Side Hook</li>
        <li><strong>Yoko Guruma</strong> (横車) — Side Wheel</li>
        <li><strong>Uki Waza</strong> (浮技) — Floating Throw</li>
      </ol>
    </div>
  </div>
</div>

<!-- Katame-no-Kata Section -->
<div class="panel" id="katame-no-kata">
  <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
    <div>
      <h2 style="margin:0;">Katame-no-Kata (固の形 — Forms of Grappling)</h2>
      <p class="intro small" style="margin:4px 0 0;">15 classical groundwork techniques arranged in three sets of five: Osaekomi-waza (pins), Shime-waza (strangles), and Kansetsu-waza (joint locks).</p>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="https://www.youtube.com/watch?v=oKaCgO0FdPk" target="_blank" rel="noopener" class="btn-sm">▶ 2026 Kagami Biraki ↗</a>
    </div>
  </div>

  <div class="video-container" style="margin-top:14px;">
    <div class="player" style="max-width:820px; margin:0 auto;">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/oKaCgO0FdPk?rel=0"
              title="2026 Kodokan Kagami Biraki Ceremony — Katame-no-Kata"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption">2026 Kodokan Kagami Biraki (令和8年講道館鏡開式) — Katame-no-Kata by Shinichi Harada (8th Dan) &amp; Tokuso Nambo (7th Dan).</p>
  </div>

  <div class="kata-sets-grid">
    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">1st Set · 5 Techniques</span>
        <h3>Osaekomi-Waza (抑込技 · Holding)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Kuzure-Kesa-Gatame</strong> (崩袈裟固) — Broken Scarf Hold</li>
        <li><strong>Kata-Gatame</strong> (肩固) — Shoulder Hold</li>
        <li><strong>Kami-Shiho-Gatame</strong> (上四方固) — Upper Four-Quarter Hold</li>
        <li><strong>Yoko-Shiho-Gatame</strong> (横四方固) — Side Four-Quarter Hold</li>
        <li><strong>Kuzure-Kami-Shiho-Gatame</strong> (崩上四方固) — Broken Upper Four-Quarter Hold</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">2nd Set · 5 Techniques</span>
        <h3>Shime-Waza (絞技 · Strangles)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Kata-Juji-Jime</strong> (片十字絞) — Half Cross Strangle</li>
        <li><strong>Hadaka-Jime</strong> (裸絞) — Naked Strangle</li>
        <li><strong>Okuri-Eri-Jime</strong> (送襟絞) — Sliding Lapel Strangle</li>
        <li><strong>Kataha-Jime</strong> (片羽絞) — Single-Wing Strangle</li>
        <li><strong>Gyaku-Juji-Jime</strong> (逆十字絞) — Reverse Cross Strangle</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-header">
        <span class="set-num">3rd Set · 5 Techniques</span>
        <h3>Kansetsu-Waza (関節技 · Joint Locks)</h3>
      </div>
      <ol class="kata-tech-list">
        <li><strong>Ude-Garami</strong> (腕緘) — Entangled Armlock</li>
        <li><strong>Ude-Hishigi-Juji-Gatame</strong> (腕挫十字固) — Cross Armlock</li>
        <li><strong>Ude-Hishigi-Ude-Gatame</strong> (腕挫腕固) — Straight Armlock</li>
        <li><strong>Ude-Hishigi-Hiza-Gatame</strong> (腕挫膝固) — Knee Armlock</li>
        <li><strong>Ashi-Garami</strong> (足緘) — Leg Entanglement <em>(Historical Kata form; Kinshi-waza in randori/shiai)</em></li>
      </ol>
    </div>
  </div>
</div>

<!-- Ju-no-Kata, Kime-no-Kata, Kodokan Goshin-jutsu -->
<div class="panel" id="dan-katas">
  <h2>Principles &amp; Self-Defense Katas (Dan Progression)</h2>
  <div class="kata-sets-grid">

    <div class="kata-set-card">
      <div class="set-num">15 Techniques · 3 Sets (Ikkyo–Sankyo)</div>
      <h3>Jū-no-Kata (柔の形)</h3>
      <p class="small muted" style="margin:0 0 8px;">Forms of Gentleness &amp; Flexibility — slow, expressive control of balance and yielding without ukemi. Championed by Keiko Fukuda Sensei (10th Dan US / 9th Dan Kodokan).</p>
      <a href="https://www.youtube.com/@KODOKANJUDO/search?query=Kagami%20Biraki%202026%20Ju-no-Kata" target="_blank" rel="noopener" class="btn-sm">▶ 2026 KODOKAN ↗</a>
    </div>

    <div class="kata-set-card">
      <div class="set-num">20 Techniques · Idori (8) &amp; Tachiai (12)</div>
      <h3>Kime-no-Kata (極の形)</h3>
      <p class="small muted" style="margin:0 0 8px;">Forms of Decision — classical samurai-era self-defense including unarmed, tantō (dagger), and katana (sword) engagements with Atemi-waza.</p>
      <a href="https://www.youtube.com/watch?v=o_Xd_kteMzc" target="_blank" rel="noopener" class="btn-sm">▶ 2026 Kagami Biraki ↗</a>
    </div>

    <div class="kata-set-card">
      <div class="set-num">21 Techniques · Unarmed &amp; Weapons</div>
      <h3>Kodokan Goshin-jutsu (講道館護身術)</h3>
      <p class="small muted" style="margin:0 0 8px;">Modern Self-Defense (1956): 12 unarmed defenses (holds &amp; strikes) and 9 weapon defenses (knife, stick/jō, and pistol).</p>
      <a href="https://www.youtube.com/watch?v=Y3eydFDVhw0" target="_blank" rel="noopener" class="btn-sm">▶ 2026 Kagami Biraki ↗</a>
    </div>
  </div>
</div>

<!-- Gō-no-Kata -->
<div class="panel" id="go-no-kata">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">剛の形 · Forms of Force / Rigidity (c. 1887)</div>
      <h2 style="margin:0;">Gō-no-Kata (剛の形)</h2>
    </div>
    <a href="https://www.youtube.com/watch?v=tq-0aqHdNfA" target="_blank" rel="noopener" class="btn-sm">Watch on YouTube ↗</a>
  </div>
  <p class="intro small" style="margin-top:8px;">
    An early historical Kodokan kata devised by Jigoro Kano (~1887) demonstrating the direct clash of strength and how maximum efficiency (<em>Seiryoku Zen'yō</em>) overcomes rigid force after an initial forceful lock.
    <em>(Distinct from <strong>Gō-no-sen-no-kata · 後の先の形</strong>, the counter-throwing kata.)</em>
  </p>

  <div class="video-container">
    <div class="player" style="max-width:780px; margin:0 auto;">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/tq-0aqHdNfA?rel=0"
              title="Kodokan Go-no-Kata Demonstration"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption">Kodokan Reference Demonstration of Gō-no-Kata (10 classical forms).</p>
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Technique (Rōmaji)</th>
          <th>Kanji</th>
          <th>English / Essence</th>
        </tr>
      </thead>
      <tbody>
        <tr><td class="bold muted">1</td><td class="bold">Seoi-nage</td><td class="kanji-col">背負投</td><td class="muted">Shoulder Throw (from collar/sleeve lock of force)</td></tr>
        <tr><td class="bold muted">2</td><td class="bold">Ushiro-goshi</td><td class="kanji-col">後腰</td><td class="muted">Rear Hip Throw (lifting against braced front resistance)</td></tr>
        <tr><td class="bold muted">3</td><td class="bold">Sukui-nage</td><td class="kanji-col">掬投</td><td class="muted">Scooping Throw</td></tr>
        <tr><td class="bold muted">4</td><td class="bold">Hidari-seoi-nage</td><td class="kanji-col">左背負投</td><td class="muted">Left Shoulder Throw</td></tr>
        <tr><td class="bold muted">5</td><td class="bold">Uki-goshi</td><td class="kanji-col">浮腰</td><td class="muted">Floating Hip Throw</td></tr>
        <tr><td class="bold muted">6</td><td class="bold">Hadaka-jime</td><td class="kanji-col">裸絞</td><td class="muted">Naked Strangle (standing rear control)</td></tr>
        <tr><td class="bold muted">7</td><td class="bold">Ebi-garami</td><td class="kanji-col">海老緘</td><td class="muted">Lobster Entanglement / Neck-and-arm control</td></tr>
        <tr><td class="bold muted">8</td><td class="bold">Kami-shihō-gatame</td><td class="kanji-col">上四方固</td><td class="muted">Upper Four-Quarter Hold</td></tr>
        <tr><td class="bold muted">9</td><td class="bold">Ō-goshi</td><td class="kanji-col">大腰</td><td class="muted">Major Hip Throw</td></tr>
        <tr><td class="bold muted">10</td><td class="bold">Koshi-guruma</td><td class="kanji-col">腰車</td><td class="muted">Hip Wheel</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Go-no-Sen-no-Kata (Gosen-no-Kata) -->
<div class="panel" id="go-no-sen-no-kata">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">後の先の形 · Forms of Counter-Attack (Waseda University / Kawaishi Tradition)</div>
      <h2 style="margin:0;">Go-no-Sen-no-Kata / Gosen-no-Kata (後の先の形 — 12 Counter Forms)</h2>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="https://www.youtube.com/watch?v=bDJBkWcSY78" target="_blank" rel="noopener" class="btn-sm">Seishinkan Judo Australia ↗</a>
      <a href="https://www.youtube.com/watch?v=9nIbfoZosP4" target="_blank" rel="noopener" class="btn-sm">Patrick Légeron Demo ↗</a>
    </div>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Developed at Waseda University and popularized internationally via Mikinosuke Kawaishi, <strong>Go-no-Sen-no-Kata (後の先の形)</strong>
    systematizes the art of <em>Kaeshi-waza</em> (counter-throwing): absorbing Uke's committed throwing attack and turning their own momentum into 12 decisive counters.
  </p>

  <div class="video-container">
    <div class="player" style="max-width:780px; margin:0 auto;">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/bDJBkWcSY78?rel=0"
              title="Go-no-Sen-no-Kata Demonstration — Seishinkan Judo Australia"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption">Go-no-Sen-no-Kata (後の先の形) — Complete 12-Form Counter-Attack Demonstration (Seishinkan Judo Australia).</p>
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Uke's Attack (仕掛技)</th>
          <th>Tori's Counter (返し技)</th>
          <th>Kanji</th>
          <th>Key Timing Principle</th>
        </tr>
      </thead>
      <tbody>
        <tr><td class="bold muted">1</td><td>Ō-soto-gari</td><td class="bold">Ō-soto-gaeshi / Ō-soto-gari</td><td class="kanji-col">大外刈 → 大外返</td><td class="muted small">Shift weight onto planted leg and drive back over Uke's supporting heel.</td></tr>
        <tr><td class="bold muted">2</td><td>Hiza-guruma</td><td class="bold">Hiza-guruma</td><td class="kanji-col">膝車 → 膝車</td><td class="muted small">Absorb the knee block, pivot hip back, and wheel Uke over their own propping leg.</td></tr>
        <tr><td class="bold muted">3</td><td>Ō-uchi-gari</td><td class="bold">De-ashi-harai / Ō-uchi-gaeshi</td><td class="kanji-col">大内刈 → 出足払</td><td class="muted small">Step back off the reaping line and sweep Uke's supporting ankle.</td></tr>
        <tr><td class="bold muted">4</td><td>De-ashi-harai</td><td class="bold">Tsubame-gaeshi (De-ashi-harai)</td><td class="kanji-col">出足払 → 燕返</td><td class="muted small">Lift the attacked foot swiftly and re-sweep Uke's sweeping foot in mid-arc.</td></tr>
        <tr><td class="bold muted">5</td><td>Ko-soto-gake</td><td class="bold">Tai-otoshi</td><td class="kanji-col">小外掛 → 体落</td><td class="muted small">Slip the hooked leg free forward and drop across Uke's shins into Tai-otoshi.</td></tr>
        <tr><td class="bold muted">6</td><td>Ko-uchi-gari</td><td class="bold">Sasae-tsurikomi-ashi</td><td class="kanji-col">小内刈 → 支釣込足</td><td class="muted small">Evade the inner reap and prop Uke's advancing ankle as they over-commit forward.</td></tr>
        <tr><td class="bold muted">7</td><td>Kubi-nage / Koshi-guruma</td><td class="bold">Ushiro-goshi</td><td class="kanji-col">腰車 → 後腰</td><td class="muted small">Drop hips behind Uke's center, hoist vertically, and plant them straight onto their back.</td></tr>
        <tr><td class="bold muted">8</td><td>Koshi-guruma</td><td class="bold">Uki-goshi</td><td class="kanji-col">腰車 → 浮腰</td><td class="muted small">Slip hips around in front of Uke's wheel and execute a sharp half-hip counter.</td></tr>
        <tr><td class="bold muted">9</td><td>Hane-goshi</td><td class="bold">Sasae-tsurikomi-ashi</td><td class="kanji-col">跳腰 → 支釣込足</td><td class="muted small">Check Uke's springing hip, rotate out, and block the standing ankle.</td></tr>
        <tr><td class="bold muted">10</td><td>Harai-goshi</td><td class="bold">Utsuri-goshi</td><td class="kanji-col">払腰 → 移腰</td><td class="muted small">Drop behind the hip sweep, lift Uke clear of the mat, switch hips, and throw forward.</td></tr>
        <tr><td class="bold muted">11</td><td>Uchi-mata</td><td class="bold">Sukui-nage (Te-guruma)</td><td class="kanji-col">内股 → 掬投</td><td class="muted small">Evade the inner-thigh lift, drop low, and scoop Uke's hips/thighs upward (traditional rules).</td></tr>
        <tr><td class="bold muted">12</td><td>Seoi-nage</td><td class="bold">Sumi-gaeshi</td><td class="kanji-col">背負投 → 隅返</td><td class="muted small">Step around the shoulder entry, grip belt/collar over the back, and roll into Sumi-gaeshi.</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Seiryoku Zenyo Kokumin Taiiku no Kata -->
<div class="panel" id="seiryoku-kata">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">精力善用国民体育の形 · Maximum Efficiency National Physical Education (1924)</div>
      <h2 style="margin:0;">Seiryoku Zen'yō Kokumin Taiiku no Kata (精力善用国民体育の形)</h2>
    </div>
    <a href="https://www.youtube.com/watch?v=uvqxiXiA9eM" target="_blank" rel="noopener" class="btn-sm">Official KODOKAN Video ↗</a>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Created by Jigoro Kano in 1924 to promote physical conditioning, striking coordination (<em>Atemi-waza</em>), and mutual development for the general public.
    Composed of <strong>Tandoku-renshū (単独練習 · Solo Practice)</strong> and <strong>Sōtai-renshū (相対練習 · Partner Practice)</strong>.
  </p>

  <div class="video-container">
    <div class="player" style="max-width:780px; margin:0 auto;">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/uvqxiXiA9eM?rel=0"
              title="Official KODOKAN Seiryoku-Zenyo-Kokumin-Taiiku Demonstration"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption">Official KODOKAN Demonstration — Seiryoku-Zen'yō-Kokumin-Taiiku (精力善用国民体育).</p>
  </div>

  <div class="kata-sets-grid">
    <div class="kata-set-card">
      <div class="set-num">Part 1 · 単独練習</div>
      <h3>Tandoku-Renshū (Solo Practice)</h3>
      <ol class="kata-tech-list">
        <li><strong>Dai-ichi-rui (第一類 · Atemi Drills):</strong> Goho-ate (5-direction strikes), O-goho-ate, Goho-geri (5-direction kicks), Kagami-migaki (mirror polishing), Sayu-uchi, Zengo-tsuki, Ryote-ue-tsuki, O-ryote-ue-tsuki, Sayu-kogo-shita-tsuki, Ryote-shita-tsuki.</li>
        <li><strong>Dai-ni-rui (第二類 · Conditioning):</strong> Naname-ue-uchi, Naname-shita-uchi, O-naname-ue-uchi, Ushiro-sumi-tsuki, Ushiro-uchi, Ushiro-tsuki-mae-shita-tsuki.</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-num">Part 2A · 相対練習 · 極式</div>
      <h3>Sōtai-Renshū — Kime-Shiki (10 Forms)</h3>
      <ol class="kata-tech-list">
        <li><strong>Idori (居捕 · 5):</strong> Ryōte-dori, Furihanashi, Gyakute-dori, Tsukkake, Kirikake.</li>
        <li><strong>Tachiai (立合 · 5):</strong> Tsukiage, Yokouchi, Ushiro-dori, Naname-tsuki, Kiri-oroshi.</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-num">Part 2B · 相対練習 · 柔式</div>
      <h3>Sōtai-Renshū — Jū-Shiki (10 Forms)</h3>
      <ol class="kata-tech-list">
        <li><strong>Dai-Ikkyo (5):</strong> Tsukidashi, Kata-oshi, Kata-mawashi, Kiri-oroshi, Katate-dori.</li>
        <li><strong>Dai-Nikyo (5):</strong> Katate-age, Obi-tori, Mune-oshi, Tsukiage, Ryōgan-tsuki.</li>
      </ol>
    </div>
  </div>
</div>

<!-- Itsutsu-no-Kata -->
<div class="panel" id="itsutsu-no-kata">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">五の形 · Forms of Five (c. 1887) · 2026 Kagami Biraki</div>
      <h2 style="margin:0;">Itsutsu-no-Kata (五の形)</h2>
    </div>
    <a href="https://www.youtube.com/watch?v=loxViHaUECw" target="_blank" rel="noopener" class="btn-sm">2026 Kagami Biraki (KODOKAN) ↗</a>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Five unnamed, deeply philosophical forms left open by Jigoro Kano to represent the universal principles of energy in nature —
    rational continuous force, turning the opponent's energy, the whirlpool, the surging ocean wave, and yielding into the void.
  </p>

  <div class="video-container">
    <div class="player" style="max-width:780px; margin:0 auto;">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/loxViHaUECw?rel=0"
              title="2026 Kodokan Kagami Biraki Ceremony — Itsutsu-no-Kata"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption">2026 Kodokan Kagami Biraki (令和8年講道館鏡開式) — Itsutsu-no-Kata by Shuji Oshima (8th Dan) &amp; Kenshiro Fukuchi (7th Dan).</p>
  </div>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Form</th>
          <th>Kanji</th>
          <th>Classical Principle &amp; Imagery</th>
        </tr>
      </thead>
      <tbody>
        <tr><td class="bold">1. Ippon-me</td><td class="kanji-col">一本目</td><td><strong>Continuous Rational Force</strong> — A steady, unified forward advance that overwhelms resistance without wasted motion.</td></tr>
        <tr><td class="bold">2. Nihon-me</td><td class="kanji-col">二本目</td><td><strong>Utilizing the Opponent's Force</strong> — Yielding to an aggressive attack and redirecting Uke's momentum to defeat them.</td></tr>
        <tr><td class="bold">3. Sanbon-me</td><td class="kanji-col">三本目</td><td><strong>The Whirlpool (Uzumaki · 渦巻)</strong> — Circular centrifugal/centripetal movement drawing Uke into the center of rotation.</td></tr>
        <tr><td class="bold muted" style="color:var(--text-1);">4. Yonhon-me</td><td class="kanji-col">四本目</td><td><strong>The Surging Wave / Tide (Tsunami · 波)</strong> — Drawing back like a receding tide before crashing over and sweeping Uke off balance.</td></tr>
        <tr><td class="bold">5. Gohon-me</td><td class="kanji-col">五本目</td><td><strong>Void &amp; Self-Sacrifice (Kū · 空)</strong> — Yielding completely underneath an overwhelming colliding force so it passes harmlessly overhead.</td></tr>
      </tbody>
    </table>
  </div>
</div>

<!-- Koshiki-no-Kata -->
<div class="panel" id="koshiki-no-kata">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">古式の形 · Antique Forms (Kitō-ryū Yoroi-Kumiuchi) · 2026 Kagami Biraki</div>
      <h2 style="margin:0;">Koshiki-no-Kata (古式の形 — 21 Forms)</h2>
    </div>
    <a href="https://www.youtube.com/watch?v=0ogInJoj9Bs" target="_blank" rel="noopener" class="btn-sm">2026 Kagami Biraki Video ↗</a>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Preserved directly by Jigoro Kano from <strong>Kitō-ryū Jūjutsu (起倒流柔術)</strong>, representing armored battlefield grappling (<em>Yoroi-kumiuchi · 鎧組討</em>).
    Performed in two sets: <strong>Omote (表 · 14 slow, dignified forms)</strong> and <strong>Ura (裏 · 7 brisk, dynamic forms)</strong>.
  </p>

  <div class="video-container">
    <div class="player" style="max-width:780px; margin:0 auto;">
      <iframe width="100%" height="100%"
              src="https://www.youtube.com/embed/0ogInJoj9Bs?rel=0"
              title="2026 Kodokan Kagami Biraki Ceremony — Koshiki-no-Kata"
              frameborder="0"
              referrerpolicy="strict-origin-when-cross-origin"
              allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
              allowfullscreen>
      </iframe>
    </div>
    <p class="video-caption">2026 Kodokan Kagami Biraki (令和8年講道館鏡開式) — Koshiki-no-Kata by Yoshihisa Doba (8th Dan) &amp; Yoshiharu Makishi (8th Dan).</p>
  </div>

  <div class="kata-sets-grid">
    <div class="kata-set-card">
      <div class="set-num">Omote (表 · Front / Slow · 14 Forms)</div>
      <h3>Omote-no-Kata (表の形)</h3>
      <ol class="kata-tech-list">
        <li><strong>Tai</strong> (鯛 / 体) — Ready Posture</li>
        <li><strong>Yume-no-uchi</strong> (夢の内) — Dreaming</li>
        <li><strong>Ryokuhi</strong> (力避) — Avoiding Strength</li>
        <li><strong>Mizu-guruma</strong> (水車) — Water Wheel</li>
        <li><strong>Mizu-nagare</strong> (水流) — Water Flow</li>
        <li><strong>Hiki-otoshi</strong> (曳落) — Pulling Drop</li>
        <li><strong>Ko-daore</strong> (虚倒) — Forward Log Drop</li>
        <li><strong>Uchi-kudaki</strong> (打砕) — Smashing</li>
        <li><strong>Tani-otoshi</strong> (谷落) — Valley Drop</li>
        <li><strong>Kuruma-daore</strong> (車倒) — Wheel Throw</li>
        <li><strong>Shikoro-dori</strong> (錣取) — Holding the Helmet Neck-Guard</li>
        <li><strong>Shikoro-gaeshi</strong> (錣返) — Twisting the Helmet Neck-Guard</li>
        <li><strong>Yūdachi</strong> (夕立) — Evening Shower</li>
        <li><strong>Taki-otoshi</strong> (滝落) — Waterfall Drop</li>
      </ol>
    </div>

    <div class="kata-set-card">
      <div class="set-num">Ura (裏 · Back / Brisk · 7 Forms)</div>
      <h3>Ura-no-Kata (裏の形)</h3>
      <ol class="kata-tech-list">
        <li><strong>Mi-kudaki</strong> (身砕) — Body Crushing</li>
        <li><strong>Kuruma-gaeshi</strong> (車返) — Wheel Reversal</li>
        <li><strong>Mizu-iri</strong> (水入) — Plunging into Water</li>
        <li><strong>Ryū-setsu</strong> (柳雪) — Willow Under Snow</li>
        <li><strong>Saka-otoshi</strong> (坂落) — Downhill Drop</li>
        <li><strong>Yuki-ore</strong> (雪折) — Snow-Breaking Branch</li>
        <li><strong>Iwa-nami</strong> (岩波) — Waves Against Rock</li>
      </ol>
    </div>
  </div>
</div>

<!-- Official Kodokan Kata Reference Links & Summary Texts -->
<div class="panel" id="kodokan-kata-ref">
  <div style="display:flex; justify-content:space-between; align-items:flex-start; flex-wrap:wrap; gap:10px;">
    <div>
      <div class="eyebrow" style="margin-bottom:4px;">講道館形公式資料 · Official Kodokan Kata References &amp; Texts</div>
      <h2 style="margin:0;">Kodokan Kata Texts, Official Links &amp; Principles</h2>
    </div>
    <div style="display:flex; gap:8px; flex-wrap:wrap;">
      <a href="https://www.kodokan.org/" target="_blank" rel="noopener" class="btn-sm primary">Kodokan Official Website ↗</a>
      <a href="https://www.youtube.com/@KODOKANJUDO" target="_blank" rel="noopener" class="btn-sm">Kodokan Official YouTube ↗</a>
      <a href="<?= e(url('/docs/Conduct-of-Kata-Tournaments.pdf')) ?>" target="_blank" rel="noopener" class="btn-sm">Conduct of Kata Tournaments PDF ↗</a>
    </div>
  </div>
  <p class="intro small" style="margin-top:8px;">
    Reference summaries of the official Kodokan Kata system (and allied instructional Katas) explaining historical origin, pedagogical purpose, and formal assessment focus.
  </p>

  <div class="throw-table-wrap">
    <table class="throw-table">
      <thead>
        <tr>
          <th>Kata</th>
          <th>Kanji · Era</th>
          <th>Kodokan Purpose &amp; Core Text Summary</th>
          <th>Official Resources</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td class="bold">Kodomo-no-Kata</td>
          <td><span class="kanji-col">子どもの形</span><br><small class="muted">2019 (Kodokan &amp; IJF)</small></td>
          <td class="small muted">Jointly created by Kodokan and IJF for children and youth to develop safe ukemi, reiho, movement, fundamental throws, and oseakomi escapes in 7 progressive sets.</td>
          <td><a href="https://www.youtube.com/watch?v=FhwV1BjPYJQ" target="_blank" rel="noopener" class="btn-sm">Video ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Nage-no-Kata</td>
          <td><span class="kanji-col">投の形</span><br><small class="muted">1884–1885 · Randori-no-Kata</small></td>
          <td class="small muted">One of the two core Randori-no-Kata. Teaches the essential mechanics of Kuzushi, Tsukuri, and Kake across 15 throws (Te, Koshi, Ashi, Ma-sutemi, Yoko-sutemi) executed right and left.</td>
          <td><a href="https://www.youtube.com/watch?v=slJn4tN9sTw" target="_blank" rel="noopener" class="btn-sm">2026 Demo ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Katame-no-Kata</td>
          <td><span class="kanji-col">固の形</span><br><small class="muted">1884–1885 · Randori-no-Kata</small></td>
          <td class="small muted">Paired with Nage-no-Kata as Randori-no-Kata. Codifies 15 foundational groundwork techniques (5 Osaekomi, 5 Shime, 5 Kansetsu) including controlled attack and escape timing.</td>
          <td><a href="https://www.youtube.com/watch?v=oKaCgO0FdPk" target="_blank" rel="noopener" class="btn-sm">2026 Demo ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Kime-no-Kata</td>
          <td><span class="kanji-col">極の形</span><br><small class="muted">1888–1906 · Self-Defense</small></td>
          <td class="small muted">20 classical decisive self-defense forms (8 kneeling Idori, 12 standing Tachiai) against strikes, holds, dagger (tantō), and sword (katana), preserving traditional atemi-waza.</td>
          <td><a href="https://www.youtube.com/watch?v=o_Xd_kteMzc" target="_blank" rel="noopener" class="btn-sm">2026 Demo ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Jū-no-Kata</td>
          <td><span class="kanji-col">柔の形</span><br><small class="muted">1887 · Principles</small></td>
          <td class="small muted">15 slow, continuous movements in 3 sets demonstrating the principle of <em>Jū</em> (gentleness, yielding, and postural balance) without falling. Deeply championed by Keiko Fukuda Shihan.</td>
          <td><a href="https://www.youtube.com/@KODOKANJUDO/search?query=Ju-no-Kata" target="_blank" rel="noopener" class="btn-sm">Kodokan YT ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Kodokan Goshin-jutsu</td>
          <td><span class="kanji-col">講道館護身術</span><br><small class="muted">1956 · Modern Self-Defense</small></td>
          <td class="small muted">21 modern self-defense techniques codified by a Kodokan committee in 1956: 12 unarmed defenses against holds and strikes plus 9 defenses against knife, stick, and pistol.</td>
          <td><a href="https://www.youtube.com/watch?v=Y3eydFDVhw0" target="_blank" rel="noopener" class="btn-sm">2026 Demo ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Itsutsu-no-Kata</td>
          <td><span class="kanji-col">五の形</span><br><small class="muted">c. 1887 · Philosophical</small></td>
          <td class="small muted">Five unnamed forms illustrating universal natural energy principles (rational continuous force, redirection, whirlpool, surging wave, and void).</td>
          <td><a href="https://www.youtube.com/watch?v=loxViHaUECw" target="_blank" rel="noopener" class="btn-sm">2026 Demo ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Koshiki-no-Kata</td>
          <td><span class="kanji-col">古式の形</span><br><small class="muted">Kitō-ryū Lineage · 21 Forms</small></td>
          <td class="small muted">Preserved by Jigoro Kano from Kitō-ryū Jūjutsu to transmit armored battlefield grappling (<em>Yoroi-kumiuchi</em>) through 14 slow Omote and 7 dynamic Ura forms.</td>
          <td><a href="https://www.youtube.com/watch?v=0ogInJoj9Bs" target="_blank" rel="noopener" class="btn-sm">2026 Demo ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Seiryoku Zen'yō Kokumin Taiiku</td>
          <td><span class="kanji-col">精力善用国民体育の形</span><br><small class="muted">1924 · Physical Education</small></td>
          <td class="small muted">Solo (Tandoku-renshū) atemi/conditioning exercises and partner (Sōtai-renshū: Kime-shiki &amp; Jū-shiki) forms embodying Maximum Efficiency for lifelong health.</td>
          <td><a href="https://www.youtube.com/watch?v=uvqxiXiA9eM" target="_blank" rel="noopener" class="btn-sm">Official Demo ↗</a></td>
        </tr>
        <tr>
          <td class="bold">Gō-no-Kata &amp; Go-no-Sen</td>
          <td><span class="kanji-col">剛の形 / 後の先の形</span><br><small class="muted">Early / Counter Katas</small></td>
          <td class="small muted"><em>Gō-no-Kata</em> (10 early forms on overcoming rigid force) and <em>Go-no-Sen-no-Kata</em> (12 classical Waseda/Kawaishi counter-throwing forms).</td>
          <td><a href="https://www.youtube.com/watch?v=tq-0aqHdNfA" target="_blank" rel="noopener" class="btn-sm">Gō Demo ↗</a></td>
        </tr>
      </tbody>
    </table>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  var iframe = document.getElementById('biraki-iframe');
  var caption = document.getElementById('biraki-caption');
  document.querySelectorAll('.biraki-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      document.querySelectorAll('.biraki-btn').forEach(function (b) { b.classList.remove('active'); });
      btn.classList.add('active');
      var yt = btn.getAttribute('data-yt');
      var title = btn.getAttribute('data-title');
      var perf = btn.getAttribute('data-performers');
      if (iframe && yt) {
        iframe.src = 'https://www.youtube.com/embed/' + yt + '?rel=0&autoplay=1';
        iframe.title = '2026 Kodokan Kagami Biraki Ceremony — ' + title;
      }
      if (caption) {
        caption.innerHTML = '<strong>2026 Kodokan Kagami Biraki — ' + title + ':</strong> ' + perf;
      }
    });
  });
});
</script>
