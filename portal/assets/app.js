/**
 * Judo Grading Syllabus Portal — Client Application Logic
 * Lightweight, zero runtime dependencies.
 */

document.addEventListener('DOMContentLoaded', function () {
  // ---- Site-Wide Accessibility Preferences (WCAG 2.1 AA) -------------------
  const A11Y_KEY = 'judo-a11y-prefs';
  function loadA11y() {
    try {
      return JSON.parse(localStorage.getItem(A11Y_KEY) || '{}') || {};
    } catch (e) {
      return {};
    }
  }
  function saveA11y(prefs) {
    try { localStorage.setItem(A11Y_KEY, JSON.stringify(prefs)); } catch (e) {}
  }
  function applyA11y(prefs) {
    document.body.classList.toggle('a11y-high-contrast', !!prefs.contrast);
    document.body.classList.toggle('a11y-large-text', prefs.textSize === 'large');
    document.body.classList.toggle('a11y-xlarge-text', prefs.textSize === 'xlarge');
    document.body.classList.toggle('a11y-readable-spacing', !!prefs.spacing);
    document.body.classList.toggle('a11y-reduce-motion', !!prefs.motion);

    document.querySelectorAll('[data-a11y-toggle]').forEach(function (btn) {
      const key = btn.getAttribute('data-a11y-toggle');
      const val = btn.getAttribute('data-a11y-val');
      let active = false;
      if (key === 'textSize') {
        active = (prefs.textSize || 'normal') === val;
      } else {
        active = !!prefs[key];
      }
      btn.setAttribute('aria-pressed', active ? 'true' : 'false');
    });
  }

  let a11yPrefs = loadA11y();
  applyA11y(a11yPrefs);

  const a11yBarToggle = document.getElementById('a11y-bar-toggle');
  const a11yBar = document.getElementById('a11y-bar');
  if (a11yBarToggle && a11yBar) {
    a11yBarToggle.addEventListener('click', function () {
      const open = a11yBar.classList.toggle('open');
      a11yBarToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }

  document.querySelectorAll('[data-a11y-toggle]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      const key = btn.getAttribute('data-a11y-toggle');
      const val = btn.getAttribute('data-a11y-val');
      if (key === 'reset') {
        a11yPrefs = {};
      } else if (key === 'textSize') {
        a11yPrefs.textSize = val;
      } else {
        a11yPrefs[key] = !a11yPrefs[key];
      }
      saveA11y(a11yPrefs);
      applyA11y(a11yPrefs);
    });
  });

  // ---- Copy to Clipboard ---------------------------------------------------
  document.querySelectorAll('input.copy').forEach(function (el) {
    el.addEventListener('click', function () {
      el.select();
      try {
        navigator.clipboard.writeText(el.value);
      } catch (e) {}
    });
  });

  // ---- Print Handler -------------------------------------------------------
  document.querySelectorAll('button.print').forEach(function (b) {
    b.addEventListener('click', function () {
      window.print();
    });
  });

  // ---- Interactive AJAX Checklists -----------------------------------------
  const tickSvg = '<svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.2 16.6 4.8 12.2l1.4-1.4 3 3 8.6-8.6 1.4 1.4z"/></svg>';

  document.querySelectorAll('.inline-tick-form').forEach(function (form) {
    form.addEventListener('submit', function (ev) {
      ev.preventDefault();

      const btn = form.querySelector('button.tick');
      const row = form.closest('.tick-row');
      const doneInput = form.querySelector('input[name="done"]');
      const currentlyDone = doneInput.value === '0'; // If value is 0, we are about to untick; if 1, we are ticking
      const willBeDone = !currentlyDone;

      // Optimistic UI update
      if (willBeDone) {
        row.classList.add('ok');
        btn.classList.add('ticked');
        btn.innerHTML = tickSvg;
        doneInput.value = '0';
      } else {
        row.classList.remove('ok', 'sensei-verified');
        btn.classList.remove('ticked');
        btn.innerHTML = '';
        doneInput.value = '1';
        const meta = row.querySelector('.tick-meta');
        if (meta) meta.remove();
      }

      // Send AJAX request
      const formData = new FormData(form);
      formData.set('done', willBeDone ? '1' : '0');

      fetch(form.action, {
        method: 'POST',
        headers: {
          'X-Requested-With': 'XMLHttpRequest'
        },
        body: formData
      })
      .then(function (res) {
        if (!res.ok) throw new Error('Network error');
        return res.json();
      })
      .then(function (data) {
        // Update progress bar if data provided
        if (data.stats) {
          const bars = document.querySelectorAll('.grade-progress-wrap .progress .bar');
          bars.forEach(function (b) {
            b.style.width = data.stats.pct + '%';
          });
          const labels = document.querySelectorAll('.grade-progress-wrap .progress-label .pct');
          labels.forEach(function (l) {
            l.textContent = '(' + data.stats.pct + '%)';
          });
        }
      })
      .catch(function (err) {
        // Fallback: reload form on failure
        console.error('Checklist update failed, falling back:', err);
        form.submit();
      });
    });
  });

  // ---- Terminology Live Search ---------------------------------------------
  const searchInput = document.getElementById('term-search');
  if (searchInput) {
    const rows = document.querySelectorAll('#terms-table .term-row');
    searchInput.addEventListener('input', function () {
      const q = searchInput.value.toLowerCase().trim();
      rows.forEach(function (row) {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(q) ? '' : 'none';
      });
    });
  }

  // ---- Gokyo Video Jump Marker Control -------------------------------------
  const videoFrame = document.getElementById('kodokan-video');
  document.querySelectorAll('.time-jump-link').forEach(function (link) {
    link.addEventListener('click', function (ev) {
      if (videoFrame && link.dataset.embed) {
        ev.preventDefault();
        videoFrame.src = link.dataset.embed;
        videoFrame.scrollIntoView({ behavior: 'smooth', block: 'center' });
      }
    });
  });

  // ---- Local Video Bookmark Position ---------------------------------------
  const localPlayer = document.getElementById('local-player');
  if (localPlayer) {
    const key = 'judo-vid-pos:' + location.pathname;
    try {
      const t = parseFloat(localStorage.getItem(key));
      if (t > 5 && t < (localPlayer.duration || 1e9) - 5) {
        localPlayer.currentTime = t;
      }
    } catch (e) {}

    localPlayer.addEventListener('timeupdate', function () {
      try { localStorage.setItem(key, String(localPlayer.currentTime)); } catch (e) {}
    });
    localPlayer.addEventListener('ended', function () {
      try { localStorage.removeItem(key); } catch (e) {}
    });
  }
});
