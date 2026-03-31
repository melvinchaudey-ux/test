// ============================================================
// Club de Lecture — JavaScript principal
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

  // ── 1. Progress range slider ──────────────────────────────
  const range   = document.getElementById('progressRange');
  const display = document.getElementById('progressDisplay');
  if (range && display) {
    range.addEventListener('input', () => {
      display.textContent = range.value + '%';
    });

    // Sauvegarde AJAX silencieuse
    const form = document.getElementById('progressForm');
    if (form) {
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = new FormData(form);
        try {
          const res = await fetch(form.action, {
            method: 'POST',
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            body: fd,
          });
          const data = await res.json();
          if (data.success) showToast(`Progression mise à jour : ${data.pourcentage}%`, 'success');
        } catch {
          showToast('Erreur lors de la mise à jour.', 'error');
        }
      });
    }
  }

  // ── 2. Star rating visuel ─────────────────────────────────
  const stars = document.querySelectorAll('.star-rating label');
  stars.forEach((label, index) => {
    const input = label.previousElementSibling;
    label.addEventListener('mouseenter', () => {
      stars.forEach((s, i) => {
        s.querySelector('.star-label').style.color =
          i >= stars.length - index - 1 ? 'var(--gold)' : 'var(--border)';
      });
    });
  });
  const starContainer = document.querySelector('.star-rating');
  if (starContainer) {
    starContainer.addEventListener('mouseleave', () => {
      const checked = starContainer.querySelector('input:checked');
      const checkedVal = checked ? parseInt(checked.value) : 0;
      stars.forEach((s, i) => {
        const val = parseInt(s.querySelector('.star-label').dataset.val);
        s.querySelector('.star-label').style.color =
          val <= checkedVal ? 'var(--gold)' : 'var(--border)';
      });
    });
  }

  // ── 3. Recherche instantanée (books grid) ─────────────────
  const searchInput = document.getElementById('searchInput');
  const booksGrid   = document.getElementById('booksGrid');
  if (searchInput && booksGrid) {
    searchInput.addEventListener('input', () => {
      const q = searchInput.value.toLowerCase().trim();
      const cards = booksGrid.querySelectorAll('.book-card');
      cards.forEach(card => {
        const titre  = card.querySelector('.book-titre')?.textContent.toLowerCase() || '';
        const auteur = card.querySelector('.book-auteur')?.textContent.toLowerCase() || '';
        card.style.display = (titre.includes(q) || auteur.includes(q)) ? '' : 'none';
      });
    });
  }

  // ── 4. Toggle forms ────────────────────────────────────────
  window.toggleForm = (id) => {
    const el = document.getElementById(id);
    if (el) el.style.display = el.style.display === 'none' ? 'block' : 'none';
  };

  // ── 5. Toast notification ─────────────────────────────────
  window.showToast = (msg, type = 'success') => {
    const t = document.createElement('div');
    t.className = `flash flash-${type}`;
    t.textContent = msg;
    t.style.cssText = 'position:fixed;bottom:1.5rem;right:1.5rem;z-index:9999;max-width:340px;animation:fadeIn .3s ease';
    document.body.appendChild(t);
    setTimeout(() => t.remove(), 3500);
  };

  // ── 6. Flash auto-dismiss ─────────────────────────────────
  const flashEl = document.querySelector('.flash');
  if (flashEl) {
    setTimeout(() => {
      flashEl.style.transition = 'opacity .5s';
      flashEl.style.opacity = '0';
      setTimeout(() => flashEl.remove(), 500);
    }, 4000);
  }

  // ── 7. Confirm delete buttons ─────────────────────────────
  document.querySelectorAll('[data-confirm]').forEach(el => {
    el.addEventListener('click', (e) => {
      if (!confirm(el.dataset.confirm)) e.preventDefault();
    });
  });

});
