(() => {
  const $ = (s, el = document) => el.querySelector(s);
  const $$ = (s, el = document) => [...el.querySelectorAll(s)];

  /* Header: σκίαση στο scroll + mobile menu */
  const nav = $('.nav');
  const toggle = $('.nav__toggle');
  const mbar = $('.mbar');
  const onScroll = () => {
    nav.classList.toggle('is-scrolled', window.scrollY > 30);
    mbar?.classList.toggle('is-on', window.scrollY > 300);
  };
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  const setMenu = open => {
    nav.classList.toggle('is-open', open);
    toggle?.setAttribute('aria-expanded', String(open));
    document.body.style.overflow = open ? 'hidden' : '';
  };
  toggle?.addEventListener('click', () => setMenu(!nav.classList.contains('is-open')));
  document.addEventListener('keydown', e => { if (e.key === 'Escape') { setMenu(false); $$('.dd').forEach(d => d.classList.remove('is-open')); } });
  window.matchMedia('(min-width: 961px)').addEventListener?.('change', e => e.matches && setMenu(false));

  /* Dropdown υπηρεσιών (κλικ στο βελάκι, για touch & πληκτρολόγιο) */
  $$('.dd').forEach(dd => {
    const btn = $('.dd__btn', dd);
    btn?.addEventListener('click', e => {
      e.stopPropagation();
      const open = !dd.classList.contains('is-open');
      dd.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', String(open));
    });
  });
  document.addEventListener('click', e => { $$('.dd.is-open').forEach(dd => { if (!dd.contains(e.target) && window.innerWidth > 960) dd.classList.remove('is-open'); }); });

  /* Reveal on scroll */
  const items = $$('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver(entries => entries.forEach(en => {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    }), { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
    items.forEach(el => io.observe(el));
  } else document.documentElement.classList.add('no-io');

  /* Φίλτρα (portfolio & blog) */
  $$('.filters').forEach(group => {
    const scope = group.parentElement;
    $$('.filter', group).forEach(btn => btn.addEventListener('click', () => {
      $$('.filter', group).forEach(b => { b.classList.toggle('is-active', b === btn); b.setAttribute('aria-pressed', String(b === btn)); });
      const f = btn.dataset.filter;
      $$('[data-cat]', scope).forEach(it => {
        const hide = f !== '*' && it.dataset.cat !== f;
        it.classList.toggle('is-hidden', hide);
        if (!hide) it.classList.add('is-in');
      });
    }));
  });

  /* Επικύρωση φόρμας */
  const form = $('#contact-form');
  form?.addEventListener('submit', e => {
    let ok = true;
    $$('[required]', form).forEach(f => {
      const bad = f.type === 'checkbox' ? !f.checked : !f.value.trim() || (f.type === 'email' && !/^\S+@\S+\.\S+$/.test(f.value));
      f.classList.toggle('is-invalid', bad);
      f.setAttribute('aria-invalid', String(bad));
      if (bad) ok = false;
    });
    if (!ok) { e.preventDefault(); $('.is-invalid', form)?.focus(); return; }
    if (form.getAttribute('action') === '#') { e.preventDefault(); form.querySelector('button[type=submit]').textContent = 'Preview: η φόρμα θα λειτουργεί στο live site'; }
  });
  $$('input, textarea, select', form || document.createElement('form')).forEach(f => f.addEventListener('input', () => f.classList.remove('is-invalid')));
})();
