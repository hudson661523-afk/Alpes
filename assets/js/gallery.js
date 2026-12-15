/**
 * Gallery page: category filters + accessible lightbox.
 * Scoped to .page-gallery. No dependencies.
 */
(() => {
  const page = document.querySelector('.page-gallery');
  if (!page) return;

  const grid = document.getElementById('gl-grid');
  const filters = Array.from(page.querySelectorAll('.gl-filter[data-filter]'));
  const items = Array.from(page.querySelectorAll('.gl-item[data-category]'));
  const countEl = document.getElementById('gl-count');
  const emptyEl = document.getElementById('gl-empty');

  function applyFilter(key) {
    let visible = 0;
    items.forEach((item) => {
      const match = key === 'all' || item.dataset.category === key;
      item.hidden = !match;
      item.style.display = match ? '' : 'none';
      if (match) visible += 1;
    });
    if (countEl) countEl.textContent = String(visible);
    if (emptyEl) emptyEl.hidden = visible !== 0;
  }

  filters.forEach((btn) => {
    btn.addEventListener('click', () => {
      const key = btn.dataset.filter || 'all';
      filters.forEach((b) => {
        const active = b === btn;
        b.classList.toggle('is-active', active);
        b.setAttribute('aria-pressed', active ? 'true' : 'false');
      });
      applyFilter(key);
      // keep focus on active filter for keyboard users
      btn.focus({ preventScroll: true });
    });
  });

  // Lightbox
  const lb = document.getElementById('gl-lightbox');
  const lbImg = document.getElementById('gl-lb-img');
  const lbCat = document.getElementById('gl-lb-cat');
  const lbCap = document.getElementById('gl-lb-cap');
  const lbCounter = document.getElementById('gl-lb-counter');
  const btnClose = document.getElementById('gl-lb-close');
  const btnPrev = document.getElementById('gl-lb-prev');
  const btnNext = document.getElementById('gl-lb-next');
  if (!lb || !lbImg || !btnClose || !btnPrev || !btnNext) return;

  let current = 0;
  let lastFocus = null;

  function visibleCards() {
    return Array.from(page.querySelectorAll('.gl-item:not([hidden]) .gl-card'));
  }

  function render(index) {
    const cards = visibleCards();
    if (!cards.length) return;
    current = (index + cards.length) % cards.length;
    const card = cards[current];
    const full = card.getAttribute('data-full') || '';
    const alt = card.getAttribute('data-alt') || '';
    const cap = card.getAttribute('data-caption') || '';
    const cat = card.getAttribute('data-label') || '';
    lbImg.src = full;
    lbImg.alt = alt;
    lbCap.textContent = cap;
    lbCat.textContent = cat;
    lbCounter.textContent = (current + 1) + ' / ' + cards.length;
  }

  function open(index, trigger) {
    lastFocus = trigger || document.activeElement;
    render(index);
    lb.classList.add('is-open');
    lb.setAttribute('aria-hidden', 'false');
    document.body.style.overflow = 'hidden';
    btnClose.focus({ preventScroll: true });
  }

  function close() {
    lb.classList.remove('is-open');
    lb.setAttribute('aria-hidden', 'true');
    document.body.style.overflow = '';
    lbImg.removeAttribute('src');
    lbImg.alt = '';
    if (lastFocus && typeof lastFocus.focus === 'function') {
      lastFocus.focus({ preventScroll: true });
    }
  }

  function move(step) { render(current + step); }

  // open handlers
  page.addEventListener('click', (e) => {
    const card = e.target.closest('.gl-card');
    if (card && grid && grid.contains(card)) {
      const cards = visibleCards();
      const idx = cards.indexOf(card);
      if (idx !== -1) open(idx, card);
    }
  });

  btnClose.addEventListener('click', close);
  btnPrev.addEventListener('click', () => move(-1));
  btnNext.addEventListener('click', () => move(1));

  // click outside dialog closes
  lb.addEventListener('click', (e) => {
    if (e.target === lb) close();
  });

  // keyboard
  document.addEventListener('keydown', (e) => {
    if (!lb.classList.contains('is-open')) return;
    if (e.key === 'Escape') { e.preventDefault(); close(); return; }
    if (e.key === 'ArrowLeft') { e.preventDefault(); move(-1); return; }
    if (e.key === 'ArrowRight') { e.preventDefault(); move(1); return; }
    if (e.key === 'Tab') {
      const focusables = Array.from(lb.querySelectorAll('button:not([disabled])')).filter(el => el.offsetParent !== null);
      if (!focusables.length) return;
      const first = focusables[0];
      const last = focusables[focusables.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
})();
