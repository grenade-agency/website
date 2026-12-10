/* GRENADE Admin — επεξεργασία περιεχομένου χωρίς κώδικα */
(() => {
  const app = document.getElementById('app');
  const CSRF = app.dataset.csrf;
  const $ = (s, el = document) => el.querySelector(s);
  const h = (tag, attrs = {}, ...kids) => {
    const el = document.createElement(tag);
    for (const [k, v] of Object.entries(attrs || {})) {
      if (v == null || v === false) continue;
      if (k === 'class') el.className = v;
      else if (k.startsWith('on')) el.addEventListener(k.slice(2), v);
      else if (k === 'html') el.innerHTML = v;
      else el.setAttribute(k, v === true ? '' : v);
    }
    kids.flat().forEach(k => k != null && el.append(k.nodeType ? k : document.createTextNode(k)));
    return el;
  };

  const state = { content: null, dirty: false, page: 'dashboard', unread: 0, open: {} };

  /* ---------------- API ---------------- */
  async function api(action, { method = 'GET', body, form } = {}) {
    const opts = { method, headers: { 'X-CSRF': CSRF }, credentials: 'same-origin' };
    if (form) opts.body = form;
    else if (body !== undefined) { opts.headers['Content-Type'] = 'application/json'; opts.body = JSON.stringify(body); }
    const res = await fetch('api.php?action=' + action, opts);
    let data; try { data = await res.json(); } catch { throw new Error('Μη αναμενόμενη απάντηση από τον server.'); }
    if (res.status === 401) { alert(data.error); location.reload(); }
    if (!data.ok) throw new Error(data.error || 'Σφάλμα');
    return data;
  }

  const toast = (msg, bad) => {
    const t = $('#toast'); t.textContent = msg; t.className = 'toast is-show' + (bad ? ' is-bad' : '');
    clearTimeout(toast.t); toast.t = setTimeout(() => t.className = 'toast', 2800);
  };
  const setDirty = (d = true) => {
    state.dirty = d;
    $('#saveBtn').disabled = !d;
    $('#status').textContent = d ? '● Μη αποθηκευμένες αλλαγές' : '';
  };

  /* ---------------- Σχήμα σελίδων ---------------- */
  const ICONS = [['social','Social / Chat'],['video','Βίντεο'],['brand','Branding / Αστέρι'],['web','Website'],['ads','Διαφήμιση'],['strategy','Στρατηγική / Στόχος'],['ai','AI / GEO'],['print','Εκτύπωση'],['photo','Φωτογραφία'],['mail','Email'],['event','Event'],['heart','Καρδιά']];
  const head = [
    { key: 'eyebrow', label: 'Μικρός τίτλος (πάνω από τον κύριο)', type: 'text' },
    { key: 'title', label: 'Κύριος τίτλος', type: 'text' },
  ];
  const MD_HINT = 'Μορφοποίηση: κενή γραμμή = νέα παράγραφος · ## Τίτλος · - λίστα · **έντονα** · [κείμενο](https://link)';
  const PAGES = [
    { id: 'dashboard', label: 'Αρχική admin', icon: '🏠', group: '' },
    { id: 'settings', section: 'settings', label: 'Γενικά & SEO', icon: '⚙️', group: 'Ρυθμίσεις site', hint: 'Λογότυπο, χρώματα brand, κουμπί header και εμφάνιση στο Google.', fields: [
      { key: 'siteName', label: 'Όνομα εταιρείας', type: 'text' },
      { key: 'logo', label: 'Λογότυπο header (για σκούρο φόντο, ιδανικά PNG με διαφάνεια)', type: 'image' },
      { key: 'logoLight', label: 'Λογότυπο footer (προαιρετικό)', type: 'image' },
      { key: 'favicon', label: 'Favicon (τετράγωνο εικονίδιο, π.χ. 512×512)', type: 'image' },
      { type: 'row', fields: [
        { key: 'colorPrimary', label: 'Κύριο χρώμα (μπλε)', type: 'color' },
        { key: 'colorAccent', label: 'Χρώμα έμφασης (magenta)', type: 'color' },
        { key: 'colorDark', label: 'Σκούρο φόντο', type: 'color' } ] },
      { type: 'row', fields: [ { key: 'headerCtaText', label: 'Κουμπί header (π.χ. Let\'s talk)', type: 'text' } ] },
      { key: 'mobileBarEnabled', label: 'Sticky μπάρα επικοινωνίας στο κινητό', type: 'toggle' },
      { type: 'heading', label: 'SEO (αρχική σελίδα)' },
      { key: 'seoTitle', label: 'Τίτλος σελίδας (έως ~60 χαρακτήρες)', type: 'text', counter: 60 },
      { key: 'seoDescription', label: 'Περιγραφή (έως ~155 χαρακτήρες)', type: 'textarea', counter: 155 },
      { key: 'ogImage', label: 'Εικόνα κοινοποίησης σε Facebook/Viber (1200×630)', type: 'image' },
    ]},
    { id: 'social', section: 'social', label: 'Social & Footer', icon: '🔗', group: 'Ρυθμίσεις site', hint: 'Βάλε ολόκληρο το link του προφίλ. Όσα μείνουν κενά δεν εμφανίζονται.', fields: [
      { key: 'instagram', label: 'Instagram', type: 'text', ph: 'https://instagram.com/…' },
      { key: 'facebook', label: 'Facebook', type: 'text', ph: 'https://facebook.com/…' },
      { key: 'tiktok', label: 'TikTok', type: 'text', ph: 'https://tiktok.com/@…' },
      { key: 'linkedin', label: 'LinkedIn', type: 'text', ph: 'https://linkedin.com/company/…' },
      { key: 'youtube', label: 'YouTube', type: 'text', ph: 'https://youtube.com/@…' },
      { type: 'heading', label: 'Footer' },
      { key: 'footer.text', label: 'Κείμενο footer', type: 'text', root: '$' },
      { key: 'footer.copyright', label: 'Copyright', type: 'text', root: '$' },
    ]},
    { id: 'home', section: 'home', label: 'Αρχική σελίδα', icon: '💥', group: 'Σελίδες', view: '/', hint: 'Η πρώτη σελίδα του site. Οι υπηρεσίες, τα projects και τα άρθρα εμφανίζονται αυτόματα από τις δικές τους σελίδες.', fields: [
      { type: 'heading', label: 'Hero (πρώτη οθόνη)' },
      { key: 'hero.eyebrow', label: 'Μικρός τίτλος', type: 'text' },
      { type: 'row', fields: [ { key: 'hero.titleLine1', label: 'Τίτλος: 1ο μέρος', type: 'text' }, { key: 'hero.titleHighlight', label: 'Τίτλος: μέρος με χρώμα', type: 'text' } ] },
      { key: 'hero.subtitle', label: 'Υπότιτλος', type: 'textarea' },
      { type: 'row', fields: [ { key: 'hero.ctaPrimaryText', label: 'Κουμπί 1: κείμενο', type: 'text' }, { key: 'hero.ctaPrimaryLink', label: 'Κουμπί 1: link (π.χ. /contact)', type: 'text' } ] },
      { type: 'row', fields: [ { key: 'hero.ctaSecondaryText', label: 'Κουμπί 2: κείμενο', type: 'text' }, { key: 'hero.ctaSecondaryLink', label: 'Κουμπί 2: link', type: 'text' } ] },
      { key: 'hero.image', label: 'Εικόνα δεξιά (προαιρετική, κάθετη 4:5)', type: 'image' },
      { key: 'marquee', label: 'Κυλιόμενη μπάρα (λέξεις)', type: 'list', itemLabel: 'λέξης', titleKey: 'text', compact: true, fields: [ { key: 'text', label: 'Κείμενο', type: 'text' } ] },
      { type: 'heading', label: 'Ενότητα «Who we are»' },
      { type: 'row', fields: [ { key: 'intro.eyebrow', label: 'Μικρός τίτλος', type: 'text' }, { key: 'intro.title', label: 'Τίτλος', type: 'text' } ] },
      { key: 'intro.text', label: 'Κείμενο', type: 'textarea', rows: 4 },
      { type: 'row', fields: [ { key: 'intro.linkText', label: 'Κουμπί: κείμενο', type: 'text' }, { key: 'intro.link', label: 'Κουμπί: link', type: 'text' } ] },
      { key: 'stats', label: 'Νούμερα (εμφανίζονται και στο About)', type: 'list', root: '$', itemLabel: 'νούμερου', titleKey: 'value', compact: true, max: 3, fields: [
        { type: 'row', fields: [ { key: 'value', label: 'Νούμερο', type: 'text' }, { key: 'label', label: 'Περιγραφή', type: 'text' } ] } ] },
      { type: 'heading', label: 'Τίτλοι & ενότητες' },
      { key: 'servicesTitle', label: 'Τίτλος ενότητας υπηρεσιών', type: 'text' },
      { key: 'workTitle', label: 'Τίτλος ενότητας portfolio', type: 'text' },
      { key: 'showProcess', label: 'Εμφάνιση «How we work»', type: 'toggle' },
      { key: 'showPricingTeaser', label: 'Εμφάνιση social πακέτων', type: 'toggle' },
      { key: 'showBlog', label: 'Εμφάνιση τελευταίων άρθρων', type: 'toggle' },
      { type: 'heading', label: 'Μπλε μπάρα CTA (εμφανίζεται σε όλες τις σελίδες)' },
      { key: 'cta.title', label: 'Τίτλος', type: 'text' },
      { key: 'cta.text', label: 'Κείμενο', type: 'textarea' },
      { type: 'row', fields: [ { key: 'cta.buttonText', label: 'Κουμπί', type: 'text' }, { key: 'cta.link', label: 'Link', type: 'text' } ] },
    ]},
    { id: 'process', section: 'process', label: 'How we work', icon: '🪜', group: 'Σελίδες', hint: 'Τα 4 βήματα. Εμφανίζονται σε Αρχική, Services και About.', fields: [ ...head,
      { key: 'items', label: 'Βήματα', type: 'list', itemLabel: 'βήματος', titleKey: 'title', fields: [ { key: 'title', label: 'Τίτλος', type: 'text' }, { key: 'text', label: 'Περιγραφή', type: 'textarea' } ] },
    ]},
    { id: 'services', section: 'services', label: 'Services', icon: '🧰', group: 'Σελίδες', view: '/services', hint: 'Κάθε υπηρεσία έχει τη δική της σελίδα.', fields: [ ...head,
      { key: 'intro', label: 'Εισαγωγή σελίδας', type: 'textarea' },
      { key: 'items', label: 'Υπηρεσίες', type: 'list', itemLabel: 'υπηρεσίας', titleKey: 'title', viewBase: '/services/', fields: [
        { type: 'row', fields: [ { key: 'title', label: 'Τίτλος', type: 'text' }, { key: 'icon', label: 'Εικονίδιο', type: 'select', options: ICONS } ] },
        { key: 'short', label: 'Σύντομη περιγραφή (κάρτες & Google)', type: 'textarea', counter: 155 },
        { key: 'intro', label: 'Εισαγωγή σελίδας (κάτω από τον τίτλο)', type: 'textarea' },
        { key: 'body', label: 'Κυρίως κείμενο', type: 'markdown', rows: 10 },
        { key: 'deliverables', label: 'Τι περιλαμβάνει (ένα ανά γραμμή)', type: 'textarea', rows: 5 },
        { key: 'image', label: 'Εικόνα σελίδας (προαιρετική, 16:9)', type: 'image' },
        { key: 'faq', label: 'Συχνές ερωτήσεις', type: 'list', itemLabel: 'ερώτησης', titleKey: 'q', fields: [ { key: 'q', label: 'Ερώτηση', type: 'text' }, { key: 'a', label: 'Απάντηση', type: 'textarea' } ] },
        { key: 'slug', label: 'URL (αφήνεις κενό για αυτόματο)', type: 'slug', prefix: '/services/' } ] },
    ]},
    { id: 'work', section: 'work', label: 'Portfolio', icon: '🖼️', group: 'Σελίδες', view: '/work', hint: 'Κάθε project έχει δική του σελίδα case study. Τα «Μεγάλα» πιάνουν διπλό πλάτος στη λίστα.', fields: [ ...head,
      { key: 'intro', label: 'Εισαγωγή σελίδας', type: 'textarea' },
      { key: 'categories', label: 'Κατηγορίες (για τα φίλτρα)', type: 'list', itemLabel: 'κατηγορίας', titleKey: 'name', compact: true, fields: [ { key: 'name', label: 'Όνομα', type: 'text' } ] },
      { key: 'items', label: 'Projects', type: 'list', itemLabel: 'project', titleKey: 'title', thumbKey: 'image', viewBase: '/work/', fields: [
        { key: 'title', label: 'Τίτλος project', type: 'text' },
        { type: 'row', fields: [ { key: 'client', label: 'Πελάτης', type: 'text' }, { key: 'category', label: 'Κατηγορία', type: 'select', optionsFrom: 'categories' }, { key: 'year', label: 'Έτος', type: 'text' } ] },
        { key: 'image', label: 'Κεντρική εικόνα (οριζόντια, 1600×1000)', type: 'image' },
        { key: 'summary', label: 'Σύντομη περιγραφή (κάρτα & Google)', type: 'textarea', counter: 155 },
        { key: 'challenge', label: 'The challenge', type: 'markdown', rows: 4 },
        { key: 'solution', label: 'Τι κάναμε', type: 'markdown', rows: 4 },
        { key: 'results', label: 'Results (προαιρετικό, μόνο πραγματικά νούμερα)', type: 'markdown', rows: 3 },
        { key: 'services', label: 'Services (ένα ανά γραμμή)', type: 'textarea', rows: 3 },
        { key: 'gallery', label: 'Gallery', type: 'list', itemLabel: 'εικόνας', titleKey: 'caption', thumbKey: 'image', fields: [ { key: 'image', label: 'Εικόνα', type: 'image' }, { key: 'caption', label: 'Λεζάντα (προαιρετική)', type: 'text' } ] },
        { key: 'link', label: 'Link (π.χ. το site του πελάτη)', type: 'text' },
        { key: 'featured', label: 'Μεγάλο στη λίστα (διπλό πλάτος)', type: 'toggle' },
        { key: 'slug', label: 'URL (αφήνεις κενό για αυτόματο)', type: 'slug', prefix: '/work/' } ] },
    ]},
    { id: 'pricing', section: 'pricing', label: 'Πακέτα & τιμές', icon: '💶', group: 'Σελίδες', view: '/pricing', fields: [ ...head,
      { key: 'intro', label: 'Εισαγωγή', type: 'textarea' },
      { key: 'showPrices', label: 'Εμφάνιση τιμών στο site', type: 'toggle' },
      { key: 'groups', label: 'Ομάδες τιμών', type: 'list', itemLabel: 'ομάδας', titleKey: 'title', fields: [
        { type: 'row', fields: [ { key: 'title', label: 'Τίτλος ομάδας', type: 'text' }, { key: 'layout', label: 'Εμφάνιση', type: 'select', options: [['cards', 'Κάρτες πακέτων'], ['list', 'Τιμοκατάλογος (λίστα)']] } ] },
        { key: 'intro', label: 'Σημείωση ομάδας', type: 'textarea' },
        { key: 'items', label: 'Πακέτα / τιμές', type: 'list', itemLabel: 'τιμής', titleKey: 'name', fields: [
          { type: 'row', fields: [ { key: 'name', label: 'Όνομα', type: 'text' }, { key: 'price', label: 'Τιμή', type: 'text' }, { key: 'period', label: 'Περίοδος (π.χ. /μήνα)', type: 'text' } ] },
          { key: 'features', label: 'Τι περιλαμβάνει (ένα ανά γραμμή, μόνο για κάρτες)', type: 'textarea', rows: 4 },
          { key: 'ctaText', label: 'Κείμενο κουμπιού (μόνο για κάρτες)', type: 'text' },
          { key: 'highlight', label: 'Προβεβλημένο', type: 'toggle' } ] } ] },
      { key: 'note', label: 'Σημείωση στο τέλος της σελίδας', type: 'textarea' },
    ]},
    { id: 'about', section: 'about', label: 'About & ομάδα', icon: '👋', group: 'Σελίδες', view: '/about', fields: [ ...head,
      { key: 'intro', label: 'Εισαγωγή', type: 'textarea' },
      { key: 'story', label: 'Η ιστορία μας (κενή γραμμή = νέα παράγραφος)', type: 'textarea', rows: 7 },
      { key: 'image', label: 'Φωτογραφία (προαιρετική)', type: 'image' },
      { key: 'values', label: 'Αξίες', type: 'list', itemLabel: 'αξίας', titleKey: 'title', fields: [ { key: 'title', label: 'Τίτλος', type: 'text' }, { key: 'text', label: 'Κείμενο', type: 'textarea' } ] },
      { key: 'team', label: 'Ομάδα', type: 'list', itemLabel: 'μέλους', titleKey: 'name', thumbKey: 'photo', fields: [
        { type: 'row', fields: [ { key: 'name', label: 'Όνομα', type: 'text' }, { key: 'role', label: 'Ρόλος', type: 'text' } ] },
        { key: 'bio', label: 'Λίγα λόγια', type: 'textarea' }, { key: 'photo', label: 'Φωτογραφία (κάθετη 4:5)', type: 'image' } ] },
    ]},
    { id: 'grenaid', section: 'grenaid', label: 'Gren-AID', icon: '❤️', group: 'Σελίδες', view: '/gren-aid', fields: [ ...head,
      { key: 'intro', label: 'Εισαγωγή', type: 'textarea' },
      { key: 'body', label: 'Κείμενο', type: 'markdown', rows: 8 },
      { key: 'image', label: 'Εικόνα (προαιρετική)', type: 'image' },
      { key: 'partners', label: 'Συνεργάτες', type: 'list', itemLabel: 'συνεργάτη', titleKey: 'name', fields: [
        { type: 'row', fields: [ { key: 'name', label: 'Όνομα', type: 'text' }, { key: 'link', label: 'Link', type: 'text' } ] },
        { key: 'text', label: 'Περιγραφή', type: 'text' }, { key: 'logo', label: 'Logo', type: 'image' } ] },
    ]},
    { id: 'blog', section: 'blog', label: 'Blog', icon: '✍️', group: 'Σελίδες', view: '/blog', hint: 'Τα άρθρα εμφανίζονται από το πιο πρόσφατο. Κράτα ένα άρθρο ως πρόχειρο με τον διακόπτη «Δημοσιευμένο».', fields: [ ...head,
      { key: 'intro', label: 'Εισαγωγή', type: 'textarea' },
      { key: 'posts', label: 'Άρθρα', type: 'list', itemLabel: 'άρθρου', titleKey: 'title', thumbKey: 'cover', viewBase: '/blog/', newFirst: true, fields: [
        { key: 'title', label: 'Τίτλος', type: 'text' },
        { type: 'row', fields: [ { key: 'date', label: 'Ημερομηνία', type: 'date' }, { key: 'category', label: 'Κατηγορία', type: 'text' } ] },
        { key: 'published', label: 'Δημοσιευμένο', type: 'toggle' },
        { key: 'cover', label: 'Εικόνα εξωφύλλου (16:10)', type: 'image' },
        { key: 'excerpt', label: 'Σύντομη περιγραφή (κάρτα & Google)', type: 'textarea', counter: 160 },
        { key: 'body', label: 'Κείμενο άρθρου', type: 'markdown', rows: 16 },
        { key: 'slug', label: 'URL (αφήνεις κενό για αυτόματο)', type: 'slug', prefix: '/blog/' } ] },
    ]},
    { id: 'contact', section: 'contact', label: 'Contact', icon: '📨', group: 'Σελίδες', view: '/contact', fields: [ ...head,
      { key: 'text', label: 'Κείμενο', type: 'textarea' },
      { type: 'row', fields: [ { key: 'email', label: 'Email', type: 'text' }, { key: 'phone', label: 'Τηλέφωνο', type: 'text' } ] },
      { type: 'row', fields: [ { key: 'address', label: 'Περιοχή / διεύθυνση', type: 'text' }, { key: 'hours', label: 'Ωράριο', type: 'text' } ] },
      { key: 'formEnabled', label: 'Εμφάνιση φόρμας επικοινωνίας', type: 'toggle' },
      { key: 'formServices', label: 'Επιπλέον επιλογές «Με ενδιαφέρει» (μία ανά γραμμή, οι υπηρεσίες και τα πακέτα μπαίνουν αυτόματα)', type: 'textarea', rows: 4 },
      { key: 'successMessage', label: 'Μήνυμα επιτυχίας', type: 'text' },
    ]},
    { id: 'legal', section: 'legal', label: 'Πολιτική απορρήτου', icon: '📄', group: 'Σελίδες', view: '/privacy', hint: 'Πρότυπο κείμενο: καλό είναι να το δει και νομικός πριν βγει live.', fields: [
      { key: 'privacyTitle', label: 'Τίτλος', type: 'text' }, { key: 'privacy', label: 'Κείμενο', type: 'markdown', rows: 18 } ] },
    { id: 'messages', label: 'Μηνύματα', icon: '📥', group: 'Εργαλεία', hint: 'Ό,τι στέλνουν οι επισκέπτες από τη φόρμα επικοινωνίας.' },
    { id: 'media', label: 'Βιβλιοθήκη εικόνων', icon: '🗂️', group: 'Εργαλεία', hint: 'Όλες οι εικόνες που έχεις ανεβάσει.' },
    { id: 'backups', label: 'Ιστορικό αλλαγών', icon: '⏪', group: 'Εργαλεία', hint: 'Κάθε αποθήκευση κρατά αντίγραφο της προηγούμενης έκδοσης (τελευταίες 30).' },
    { id: 'account', label: 'Λογαριασμός', icon: '🔐', group: 'Εργαλεία', hint: 'Κωδικός και email ειδοποιήσεων.' },
  ];
  const pageById = id => PAGES.find(p => p.id === id);
  const site = p => '../' + String(p || '').replace(/^\//, '');

  /* nested τιμές με τελείες: "hero.title" */
  const getP = (o, k) => k.split('.').reduce((a, x) => (a == null ? undefined : a[x]), o);
  const setP = (o, k, v) => { const ks = k.split('.'); const last = ks.pop(); let t = o; ks.forEach(x => { if (t[x] == null || typeof t[x] !== 'object') t[x] = {}; t = t[x]; }); t[last] = v; };

  /* ---------------- Sidebar ---------------- */
  function renderNav() {
    const nav = $('#sidenav'); nav.innerHTML = '';
    let group = null;
    PAGES.forEach(p => {
      if (p.group !== group) { group = p.group; if (group) nav.append(h('div', { class: 'side__group' }, group)); }
      nav.append(h('a', { href: '#' + p.id, class: 'side__item' + (state.page === p.id ? ' is-active' : '') },
        h('span', { class: 'side__icon' }, p.icon), h('span', {}, p.label),
        p.id === 'messages' && state.unread ? h('span', { class: 'badge' }, String(state.unread)) : null));
    });
  }

  /* ---------------- Fields ---------------- */
  function field(def, obj, ctx = {}) {
    if (def.type === 'row') return h('div', { class: 'row' }, def.fields.map(f => field(f, obj, ctx)));
    if (def.type === 'heading') return h('h3', { class: 'fheading' }, def.label);
    const target = def.root === '$' ? state.content : obj;
    if (def.type === 'list') return h('div', { class: 'field field--list' }, listField(def, target, ctx));
    const set = v => { setP(target, def.key, v); setDirty(); };
    const val = getP(target, def.key);
    const wrap = h('div', { class: 'field field--' + def.type });
    const label = h('label', { class: 'field__label' }, def.label);

    switch (def.type) {
      case 'text': case 'textarea': case 'markdown': case 'slug': case 'date': {
        const multi = def.type === 'textarea' || def.type === 'markdown';
        const input = multi ? h('textarea', { rows: def.rows || 3 }) : h('input', { type: def.type === 'date' ? 'date' : 'text', placeholder: def.ph || (def.type === 'slug' ? 'αυτόματο' : '') });
        input.value = val ?? '';
        const counter = def.counter ? h('span', { class: 'counter' }) : null;
        const upd = () => { if (counter) { const n = input.value.length; counter.textContent = n + '/' + def.counter; counter.classList.toggle('is-over', n > def.counter); } };
        input.addEventListener('input', () => { set(input.value); upd(); if (ctx.onTitle && def.key === ctx.titleKey) ctx.onTitle(input.value); });
        upd();
        wrap.append(label);
        if (def.type === 'slug') wrap.append(h('div', { class: 'slug' }, h('span', {}, def.prefix || '/'), input));
        else wrap.append(input);
        if (counter) wrap.append(counter);
        if (def.type === 'markdown') wrap.append(h('small', { class: 'muted hint' }, MD_HINT));
        break;
      }
      case 'select': {
        let opts = def.options || [];
        if (def.optionsFrom) opts = (ctx.section?.[def.optionsFrom] || []).map(c => [c.name, c.name]);
        const sel = h('select', { onchange: e => set(e.target.value) }, h('option', { value: '' }, '—'), opts.map(([v, l]) => h('option', { value: v, selected: v === val }, l)));
        wrap.append(label, sel);
        break;
      }
      case 'toggle': {
        const cb = h('input', { type: 'checkbox', checked: !!val, onchange: e => set(e.target.checked) });
        wrap.append(h('label', { class: 'switch' }, cb, h('span', { class: 'switch__ui' }), h('span', {}, def.label)));
        break;
      }
      case 'color': {
        const txt = h('input', { type: 'text', value: val || '', maxlength: 7, class: 'color__txt' });
        const pick = h('input', { type: 'color', value: /^#[0-9a-f]{6}$/i.test(val) ? val : '#000000' });
        pick.addEventListener('input', () => { txt.value = pick.value; set(pick.value); });
        txt.addEventListener('input', () => { if (/^#[0-9a-f]{6}$/i.test(txt.value)) { pick.value = txt.value; set(txt.value); } });
        wrap.append(label, h('div', { class: 'color' }, pick, txt));
        break;
      }
      case 'image': wrap.append(label, imageField(val, v => { set(v); ctx.onThumb?.(def.key, v); })); break;
    }
    return wrap;
  }

  function imageField(val, onChange) {
    const box = h('div', { class: 'img' });
    const draw = v => {
      box.innerHTML = '';
      box.append(
        h('div', { class: 'img__prev' }, v ? h('img', { src: site(v), alt: '' }) : h('span', {}, 'Χωρίς εικόνα')),
        h('div', { class: 'img__btns' },
          h('label', { class: 'btn btn--sm' }, '⬆ Ανέβασμα', h('input', { type: 'file', accept: 'image/jpeg,image/png,image/webp,image/gif', hidden: true, onchange: async e => {
            const file = e.target.files[0]; if (!file) return;
            const fd = new FormData(); fd.append('file', file);
            box.classList.add('is-loading');
            try { const r = await api('upload', { method: 'POST', form: fd }); onChange(r.path); draw(r.path); toast('Η εικόνα ανέβηκε ✓'); }
            catch (err) { toast(err.message, true); }
            box.classList.remove('is-loading');
          } })),
          h('button', { class: 'btn btn--sm btn--ghost', type: 'button', onclick: () => pickMedia(p => { onChange(p); draw(p); }) }, 'Από βιβλιοθήκη'),
          v ? h('button', { class: 'btn btn--sm btn--ghost btn--danger', type: 'button', onclick: () => { onChange(''); draw(''); } }, 'Αφαίρεση') : null));
    };
    draw(val);
    return box;
  }

  function blankFrom(fields) {
    const b = {};
    const walk = fs => fs.forEach(f => {
      if (f.type === 'row') return walk(f.fields);
      if (!f.key || f.root) return;
      b[f.key] = f.type === 'toggle' ? (f.key === 'published') : f.type === 'list' ? [] : f.type === 'date' ? new Date().toLocaleDateString('sv-SE') : '';
    });
    walk(fields);
    return b;
  }

  function listField(def, parent, ctx = {}) {
    if (!Array.isArray(getP(parent, def.key))) setP(parent, def.key, []);
    const list = getP(parent, def.key);
    const wrap = h('div', { class: 'list' });
    const keyBase = (ctx.path || state.page) + '.' + def.key;
    const draw = () => {
      wrap.innerHTML = '';
      wrap.append(h('div', { class: 'list__head' }, h('h3', {}, def.label), h('span', { class: 'muted' }, list.length + ' ' + (list.length === 1 ? 'στοιχείο' : 'στοιχεία'))));
      list.forEach((item, i) => {
        const openKey = keyBase + '.' + i;
        const titleEl = h('strong', {}, item[def.titleKey] || '(χωρίς τίτλο)');
        const thumb = def.thumbKey ? h('span', { class: 'list__thumb' }, item[def.thumbKey] ? h('img', { src: site(item[def.thumbKey]), alt: '' }) : null) : null;
        const move = d => { const j = i + d; if (j < 0 || j >= list.length) return; [list[i], list[j]] = [list[j], list[i]]; setDirty(); draw(); };
        const draft = def.key === 'posts' && !item.published ? h('span', { class: 'pill' }, 'πρόχειρο') : null;
        const card = h('div', { class: 'card' + (def.compact ? ' card--compact' : '') + (state.open[openKey] || def.compact ? ' is-open' : '') });
        const bar = h('div', { class: 'card__bar' },
          def.compact ? null : h('button', { class: 'card__toggle', type: 'button', 'aria-label': 'Άνοιγμα', onclick: () => { state.open[openKey] = !state.open[openKey]; card.classList.toggle('is-open'); } }, '▸'),
          thumb, def.compact ? null : titleEl, draft,
          h('span', { class: 'card__tools' },
            def.viewBase && item.slug ? h('a', { class: 'icon-btn', title: 'Προβολή στο site', href: site(def.viewBase + item.slug), target: '_blank' }, '↗') : null,
            h('button', { type: 'button', class: 'icon-btn', title: 'Πάνω', onclick: () => move(-1), disabled: i === 0 }, '↑'),
            h('button', { type: 'button', class: 'icon-btn', title: 'Κάτω', onclick: () => move(1), disabled: i === list.length - 1 }, '↓'),
            h('button', { type: 'button', class: 'icon-btn icon-btn--danger', title: 'Διαγραφή', onclick: () => {
              if (!confirm('Διαγραφή: «' + (item[def.titleKey] || 'χωρίς τίτλο') + '»;')) return;
              list.splice(i, 1); setDirty(); draw();
            } }, '🗑')));
        const ictx = { section: ctx.section || parent, path: openKey, titleKey: def.titleKey,
          onTitle: v => titleEl.textContent = v || '(χωρίς τίτλο)',
          onThumb: (k, v) => { if (k === def.thumbKey && thumb) { thumb.innerHTML = ''; if (v) thumb.append(h('img', { src: site(v), alt: '' })); } } };
        const body = h('div', { class: 'card__body' }, def.fields.map(f => field(f, item, ictx)));
        if (def.compact) { bar.prepend(body); card.append(bar); } else card.append(bar, body);
        wrap.append(card);
      });
      if (!def.max || list.length < def.max) {
        wrap.append(h('button', { class: 'btn btn--add', type: 'button', onclick: () => {
          const blank = blankFrom(def.fields);
          if (def.newFirst) { list.unshift(blank); Object.keys(state.open).forEach(k => k.startsWith(keyBase + '.') && delete state.open[k]); state.open[keyBase + '.0'] = true; }
          else { list.push(blank); state.open[keyBase + '.' + (list.length - 1)] = true; }
          setDirty(); draw();
          const target = def.newFirst ? wrap.querySelector('.card') : wrap.querySelector('.card:last-of-type');
          target?.scrollIntoView({ block: 'center', behavior: 'smooth' });
          target?.querySelector('input, textarea')?.focus({ preventScroll: true });
        } }, '+ Προσθήκη ' + def.itemLabel));
      }
    };
    draw();
    return wrap;
  }

  /* ---------------- Pages ---------------- */
  function renderSection(p) {
    const obj = state.content[p.section] ||= {};
    const frag = h('div', { class: 'form' });
    if (p.view) frag.append(h('div', { class: 'viewbar' }, h('span', { class: 'muted' }, 'Σελίδα: ' + p.view), h('a', { class: 'btn btn--sm', href: site(p.view), target: '_blank' }, '↗ Προβολή σελίδας')));
    const panel = h('div', { class: 'panel' });
    p.fields.forEach(f => panel.append(field(f, obj, { section: obj, path: p.id })));
    frag.append(panel);
    return frag;
  }

  function renderDashboard() {
    const c = state.content;
    const pages = PAGES.filter(p => p.view);
    const drafts = (c.blog?.posts || []).filter(x => !x.published).length;
    return h('div', { class: 'dash' },
      h('div', { class: 'dash__hello panel' }, h('h2', {}, 'Γεια σου! 👋'), h('p', { class: 'muted' }, 'Διάλεξε από αριστερά τη σελίδα που θες να αλλάξεις. Πάτα «Αποθήκευση» και οι αλλαγές βγαίνουν αμέσως live.'),
        h('div', { class: 'dash__btns' }, h('a', { class: 'btn btn--primary', href: '../', target: '_blank' }, '↗ Δες το site'), h('a', { class: 'btn', href: '#blog' }, '+ Νέο άρθρο'), h('a', { class: 'btn', href: '#work' }, '+ Νέο project'))),
      h('div', { class: 'dash__grid' },
        h('a', { class: 'stat-card panel', href: '#messages' }, h('span', { class: 'stat-card__n' }, String(state.unread)), h('span', {}, 'Νέα μηνύματα')),
        h('a', { class: 'stat-card panel', href: '#work' }, h('span', { class: 'stat-card__n' }, String(c.work?.items?.length || 0)), h('span', {}, 'Projects στο portfolio')),
        h('a', { class: 'stat-card panel', href: '#blog' }, h('span', { class: 'stat-card__n' }, String(c.blog?.posts?.length || 0)), h('span', {}, 'Άρθρα' + (drafts ? ` (${drafts} πρόχειρα)` : '')))),
      h('div', { class: 'panel' }, h('h3', {}, 'Οι σελίδες του site'),
        h('div', { class: 'sec-list' }, pages.map(p => h('div', { class: 'sec-item' }, h('a', { href: '#' + p.id }, p.icon + ' ' + p.label), h('a', { class: 'icon-btn', href: site(p.view), target: '_blank', title: 'Προβολή' }, '↗'))))));
  }

  async function renderMessages(root) {
    const { messages } = await api('messages');
    const fmt = d => new Date(d).toLocaleString('el-GR', { dateStyle: 'medium', timeStyle: 'short' });
    if (!messages.length) { root.append(h('div', { class: 'panel empty' }, '📭 Δεν υπάρχουν μηνύματα ακόμα.')); return; }
    const list = h('div', { class: 'msgs' });
    messages.forEach(m => {
      const el = h('div', { class: 'msg panel' + (m.read ? '' : ' is-unread') });
      const readBtn = h('button', { class: 'btn btn--sm btn--ghost', onclick: () => markRead(!m.read) });
      const label = () => readBtn.textContent = 'Σήμανση ως ' + (m.read ? 'μη αναγνωσμένο' : 'αναγνωσμένο');
      const markRead = async (read) => { await api('message_update', { method: 'POST', body: { id: m.id, read } }); m.read = read; el.classList.toggle('is-unread', !read); label(); refreshUnread(); };
      label();
      el.append(
        h('div', { class: 'msg__head', onclick: () => { el.classList.toggle('is-open'); if (!m.read) markRead(true); } },
          h('div', {}, h('strong', {}, m.name), m.company ? h('span', { class: 'muted' }, ' · ' + m.company) : null, h('div', { class: 'msg__sub' }, m.service ? h('span', { class: 'chip' }, m.service) : null, h('span', { class: 'muted' }, m.message.slice(0, 90) + (m.message.length > 90 ? '…' : '')))),
          h('span', { class: 'muted msg__date' }, fmt(m.date))),
        h('div', { class: 'msg__body' },
          h('p', { class: 'msg__text' }, m.message),
          h('p', {}, '✉ ', h('a', { href: 'mailto:' + m.email }, m.email), m.phone ? h('span', {}, '   ☎ ', h('a', { href: 'tel:' + m.phone }, m.phone)) : null),
          h('div', { class: 'msg__btns' },
            h('a', { class: 'btn btn--sm btn--primary', href: 'mailto:' + m.email + '?subject=' + encodeURIComponent('Re: Το μήνυμά σας στη GRENADE') }, 'Απάντηση'),
            readBtn,
            h('button', { class: 'btn btn--sm btn--ghost btn--danger', onclick: async () => { if (!confirm('Οριστική διαγραφή μηνύματος;')) return; await api('message_delete', { method: 'POST', body: { id: m.id } }); el.remove(); refreshUnread(); } }, 'Διαγραφή'))));
      list.append(el);
    });
    root.append(list);
  }
  async function refreshUnread() {
    const { messages } = await api('messages');
    state.unread = messages.filter(m => !m.read).length; renderNav();
  }

  async function renderMedia(root, onPick) {
    const { files } = await api('media');
    const grid = h('div', { class: 'media' });
    const up = h('label', { class: 'media__up' }, h('span', {}, '⬆'), 'Ανέβασμα εικόνας', h('input', { type: 'file', accept: 'image/*', hidden: true, multiple: true, onchange: async e => {
      for (const file of e.target.files) { const fd = new FormData(); fd.append('file', file); try { await api('upload', { method: 'POST', form: fd }); } catch (err) { toast(err.message, true); } }
      root.innerHTML = ''; renderMedia(root, onPick); toast('Έτοιμο ✓');
    } }));
    grid.append(up);
    files.forEach(f => grid.append(h('figure', { class: 'media__item' + (onPick ? ' is-pick' : ''), onclick: onPick ? () => onPick(f.path) : null },
      h('img', { src: '../' + f.path, alt: '', loading: 'lazy' }),
      h('figcaption', {}, h('span', {}, (f.size / 1024).toFixed(0) + ' KB'),
        onPick ? null : h('button', { class: 'icon-btn icon-btn--danger', title: 'Διαγραφή', onclick: async ev => {
          ev.stopPropagation();
          if (JSON.stringify(state.content).includes(f.path) && !confirm('Η εικόνα χρησιμοποιείται στο site. Σίγουρα διαγραφή;')) return;
          if (!confirm('Οριστική διαγραφή εικόνας;')) return;
          await api('media_delete', { method: 'POST', body: { path: f.path } }); ev.target.closest('figure').remove();
        } }, '🗑')))));
    root.append(grid);
  }
  function pickMedia(cb) {
    const dlg = h('dialog', { class: 'modal' });
    const body = h('div', { class: 'modal__body' });
    dlg.append(h('div', { class: 'modal__head' }, h('h3', {}, 'Διάλεξε εικόνα'), h('button', { class: 'icon-btn', onclick: () => dlg.close() }, '✕')), body);
    document.body.append(dlg);
    dlg.addEventListener('close', () => dlg.remove());
    renderMedia(body, p => { cb(p); dlg.close(); });
    dlg.showModal();
  }

  async function renderBackups(root) {
    const { backups } = await api('backups');
    if (!backups.length) { root.append(h('div', { class: 'panel empty' }, 'Δεν υπάρχουν ακόμα αντίγραφα. Δημιουργούνται αυτόματα σε κάθε αποθήκευση.')); return; }
    root.append(h('div', { class: 'panel' }, h('div', { class: 'backups' }, backups.map(b => h('div', { class: 'backup' },
      h('span', {}, '🕒 ' + b.date),
      h('button', { class: 'btn btn--sm', onclick: async () => {
        if (!confirm('Επαναφορά του site όπως ήταν στις ' + b.date + ';\n(Η τρέχουσα έκδοση κρατιέται κι αυτή στο ιστορικό.)')) return;
        await api('restore', { method: 'POST', body: { file: b.file } }); await load(); toast('Έγινε επαναφορά ✓'); go('dashboard');
      } }, 'Επαναφορά'))))));
  }

  async function renderAccount(root) {
    const s = await api('settings');
    const em = h('input', { type: 'email', value: s.notifyEmail || '' });
    const cur = h('input', { type: 'password', autocomplete: 'current-password' });
    const np = h('input', { type: 'password', autocomplete: 'new-password', minlength: 10 });
    root.append(
      h('div', { class: 'panel' },
        h('div', { class: 'field' }, h('label', { class: 'field__label' }, 'Email για ειδοποίηση νέων μηνυμάτων'), em),
        h('h3', { class: 'fheading' }, 'Αλλαγή κωδικού (προαιρετικό)'),
        h('div', { class: 'row' }, h('div', { class: 'field' }, h('label', { class: 'field__label' }, 'Τρέχων κωδικός'), cur), h('div', { class: 'field' }, h('label', { class: 'field__label' }, 'Νέος κωδικός (10+ χαρακτήρες)'), np)),
        h('button', { class: 'btn btn--primary', onclick: async () => {
          try { await api('settings', { method: 'POST', body: { notifyEmail: em.value, currentPassword: cur.value, newPassword: np.value } }); cur.value = np.value = ''; toast('Οι ρυθμίσεις αποθηκεύτηκαν ✓'); }
          catch (e) { toast(e.message, true); }
        } }, 'Αποθήκευση ρυθμίσεων')),
      h('p', { class: 'muted small' }, `Server: PHP ${s.php} · Σμίκρυνση εικόνων: ${s.gd ? 'ενεργή' : 'μη διαθέσιμη'} · Μέγιστο upload: ${s.maxUpload}`));
  }

  /* ---------------- Router ---------------- */
  async function go(id, keepScroll = false) {
    const p = pageById(id) || pageById('dashboard');
    state.page = p.id;
    $('#pageTitle').textContent = p.icon + ' ' + p.label;
    $('#pageHint').textContent = p.hint || '';
    $('#saveBtn').hidden = ['messages', 'media', 'backups', 'account'].includes(p.id);
    const root = $('#content'); root.innerHTML = '';
    renderNav();
    document.body.classList.remove('side-open');
    try {
      if (p.id === 'dashboard') root.append(renderDashboard());
      else if (p.section) root.append(renderSection(p));
      else if (p.id === 'messages') await renderMessages(root);
      else if (p.id === 'media') await renderMedia(root);
      else if (p.id === 'backups') await renderBackups(root);
      else if (p.id === 'account') await renderAccount(root);
    } catch (e) { root.append(h('div', { class: 'panel empty' }, '⚠ ' + e.message)); }
    if (!keepScroll) window.scrollTo(0, 0);
  }

  async function save() {
    if (!state.dirty) return;
    const btn = $('#saveBtn'); btn.disabled = true; btn.textContent = 'Αποθήκευση…';
    try { const r = await api('save', { method: 'POST', body: { content: state.content } }); if (r.content) state.content = r.content; setDirty(false); if (PAGES.find(p => p.id === state.page)?.section) { const y = window.scrollY; await go(state.page, true); window.scrollTo(0, y); } toast('Αποθηκεύτηκε — οι αλλαγές είναι live 💥'); }
    catch (e) { toast(e.message, true); btn.disabled = false; }
    btn.textContent = 'Αποθήκευση';
  }

  async function load() {
    const d = await api('get');
    state.content = d.content; state.unread = d.unread; setDirty(false);
  }

  $('#saveBtn').addEventListener('click', save);
  $('#menuBtn').addEventListener('click', () => document.body.classList.toggle('side-open'));
  document.addEventListener('keydown', e => { if ((e.ctrlKey || e.metaKey) && e.key === 's') { e.preventDefault(); save(); } });
  window.addEventListener('beforeunload', e => { if (state.dirty) { e.preventDefault(); e.returnValue = ''; } });
  window.addEventListener('hashchange', () => go(location.hash.slice(1)));

  load().then(() => go(location.hash.slice(1) || 'dashboard')).catch(e => { $('#content').textContent = e.message; });
})();
