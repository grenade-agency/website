<?php
/* Κοινά κομμάτια όλων των σελίδων: head, header, footer, εικονίδια, κάρτες. */

function icon(string $k): string {
    static $icons = [
      'social'   => '<path d="M4 5h16v11H8l-4 4z"/><circle cx="9" cy="10.5" r="1"/><circle cx="12" cy="10.5" r="1"/><circle cx="15" cy="10.5" r="1"/>',
      'video'    => '<rect x="3" y="6" width="13" height="12" rx="2"/><path d="M16 10l5-3v10l-5-3z"/>',
      'brand'    => '<path d="M12 3l2.6 5.6 6.1.7-4.5 4.2 1.2 6L12 16.6 6.6 19.5l1.2-6L3.3 9.3l6.1-.7z"/>',
      'web'      => '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 8h18M8 21h8M12 18v3"/>',
      'ads'      => '<path d="M3 11v2a2 2 0 002 2h2l5 4V5L7 9H5a2 2 0 00-2 2z"/><path d="M16 8a5 5 0 010 8M19 5a9 9 0 010 14"/>',
      'strategy' => '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.5"/>',
      'ai'       => '<path d="M12 3v3M12 18v3M3 12h3M18 12h3M5.6 5.6l2.1 2.1M16.3 16.3l2.1 2.1M5.6 18.4l2.1-2.1M16.3 7.7l2.1-2.1"/><circle cx="12" cy="12" r="3"/>',
      'print'    => '<path d="M7 8V3h10v5"/><rect x="3" y="8" width="18" height="9" rx="2"/><path d="M7 14h10v7H7z"/>',
      'photo'    => '<rect x="3" y="6" width="18" height="14" rx="2"/><circle cx="12" cy="13" r="4"/><path d="M8 6l2-3h4l2 3"/>',
      'mail'     => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/>',
      'event'    => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/>',
      'phone'    => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 005 5L15 13l5 2v4a2 2 0 01-2 2A16 16 0 013 6a2 2 0 012-2"/>',
      'pin'      => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0114 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
      'clock'    => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
      'arrow'    => '<path d="M5 12h14M13 6l6 6-6 6"/>',
      'check'    => '<path d="M5 12l5 5 9-10"/>',
      'heart'    => '<path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/>',
      'chat'     => '<path d="M4 5h16v11H8l-4 4z"/>',
    ];
    return '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($icons[$k] ?? $icons['brand']) . '</svg>';
}

function social_icon(string $k): string {
    static $s = [
      'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor"/>',
      'facebook'  => '<path d="M14 8h3V4h-3a4 4 0 00-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z"/>',
      'tiktok'    => '<path d="M15 3c.4 2.6 2 4.2 5 4.5v3.6c-1.9 0-3.5-.6-5-1.6V16a5.5 5.5 0 11-5.5-5.5v3.7A1.8 1.8 0 1011.3 16V3z"/>',
      'linkedin'  => '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 014 0v4M12 10v7"/>',
      'youtube'   => '<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="M10 9l5 3-5 3z" fill="currentColor"/>',
    ];
    return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . ($s[$k] ?? '') . '</svg>';
}

function socials(array $c, string $class = 'socials'): string {
    $out = '';
    foreach (['instagram', 'facebook', 'tiktok', 'linkedin', 'youtube'] as $k) {
        $u = safe_url(g($c, "social.$k"));
        if ($u) $out .= '<a href="' . e($u) . '" target="_blank" rel="noopener" aria-label="' . e(ucfirst($k)) . '">' . social_icon($k) . '</a>';
    }
    return $out ? '<div class="' . $class . '">' . $out . '</div>' : '';
}

function brand_mark(array $c, bool $footer = false): string {
    $logo = g($c, $footer ? 'settings.logoLight' : 'settings.logo') ?: g($c, 'settings.logo');
    $name = g($c, 'settings.siteName', 'GRENADE');
    if ($logo) return '<img src="' . e(safe_url($logo)) . '" alt="' . e($name) . '">';
    if (is_file(ROOT . '/assets/img/logo-horizontal.png')) return '<img src="' . e(asset('assets/img/logo-horizontal.png')) . '" alt="' . e($name) . '" width="800" height="125">';
    return '<span class="brand__mark" aria-hidden="true"><span></span></span><span class="brand__word">' . e($name) . '</span>';
}

/** Placeholder με αρχικά όταν δεν υπάρχει εικόνα. */
function ph(string $label, int $seed = 0): string {
    $ini = mb_strtoupper(mb_substr(preg_replace('/[^\p{L}\p{N}]/u', '', $label) ?: 'G', 0, 2));
    return '<span class="ph" style="--h:' . (($seed * 47) % 360) . '"><span>' . e($ini) . '</span></span>';
}

function media(string $img, string $label, int $seed = 0, string $alt = '', bool $lazy = true): string {
    if ($img && ($u = safe_url($img))) return '<img src="' . e($u) . '" alt="' . e($alt) . '"' . ($lazy ? ' loading="lazy"' : '') . '>';
    return ph($label, $seed);
}

function work_card(array $w, int $i, bool $allowFeatured = true): string {
    $f = $allowFeatured && !empty($w['featured']);
    return '<a class="wcard reveal' . ($f ? ' is-featured' : '') . '" data-cat="' . e($w['category'] ?? '') . '" href="' . e(url('/work/' . ($w['slug'] ?? ''))) . '">'
        . '<span class="wcard__media">' . media($w['image'] ?? '', $w['client'] ?? $w['title'] ?? '', $i, $w['title'] ?? '') . '</span>'
        . '<span class="wcard__meta"><span class="tag">' . e($w['category'] ?? '') . '</span><strong>' . e($w['title'] ?? '') . '</strong>'
        . '<span class="wcard__sum">' . e($w['summary'] ?? '') . '</span><span class="more">Δες το case study ' . icon('arrow') . '</span></span></a>';
}

function service_card(array $s, int $i): string {
    return '<a class="service reveal" style="--d:' . (($i % 4) * 60) . 'ms" href="' . e(url('/services/' . ($s['slug'] ?? ''))) . '">'
        . '<span class="service__icon">' . icon($s['icon'] ?? '') . '</span><h3>' . e($s['title'] ?? '') . '</h3><p>' . e($s['short'] ?? '') . '</p>'
        . '<span class="more">Μάθε περισσότερα ' . icon('arrow') . '</span></a>';
}

function post_card(array $p, int $i): string {
    return '<a class="pcard reveal" href="' . e(url('/blog/' . ($p['slug'] ?? ''))) . '">'
        . '<span class="pcard__media">' . media($p['cover'] ?? '', $p['category'] ?? $p['title'] ?? '', $i + 3) . '</span>'
        . '<span class="pcard__body"><span class="pcard__meta"><span class="tag">' . e($p['category'] ?? '') . '</span><time>' . e(greek_date($p['date'] ?? '')) . '</time></span>'
        . '<strong>' . e($p['title'] ?? '') . '</strong><span class="pcard__ex">' . e($p['excerpt'] ?? '') . '</span></span></a>';
}

function published_posts(array $c): array {
    $posts = array_values(array_filter(g($c, 'blog.posts', []), fn($p) => !empty($p['published'])));
    usort($posts, fn($a, $b) => strcmp($b['date'] ?? '', $a['date'] ?? ''));
    return $posts;
}

function price_group(array $grp, bool $showPrices): string {
    $o = '<div class="pgroup reveal"><div class="pgroup__head"><h2>' . e($grp['title'] ?? '') . '</h2>' . (!empty($grp['intro']) ? '<p>' . e($grp['intro']) . '</p>' : '') . '</div>';
    $items = $grp['items'] ?? [];
    if (($grp['layout'] ?? 'cards') === 'cards') {
        $o .= '<div class="packages">';
        foreach ($items as $p) {
            $hot = !empty($p['highlight']);
            $o .= '<article class="pkg' . ($hot ? ' pkg--hot' : '') . '">' . ($hot ? '<span class="pkg__badge">Most popular</span>' : '')
                . '<h3>' . e($p['name'] ?? '') . '</h3>'
                . ($showPrices ? '<p class="pkg__price"><strong>' . e($p['price'] ?? '') . '</strong><span>' . e($p['period'] ?? '') . '</span></p>' : '')
                . '<ul>' . implode('', array_map(fn($f) => '<li>' . e($f) . '</li>', lines($p['features'] ?? ''))) . '</ul>'
                . '<a class="btn ' . ($hot ? 'btn--accent' : 'btn--outline') . '" href="' . e(url('/contact?service=' . rawurlencode('Πακέτο ' . ($p['name'] ?? '')))) . '">' . e($p['ctaText'] ?: 'Ζήτα πρόταση') . '</a></article>';
        }
        $o .= '</div>';
    } else {
        $o .= '<ul class="plist">';
        foreach ($items as $p) {
            $o .= '<li class="' . (!empty($p['highlight']) ? 'is-hot' : '') . '"><span class="plist__name">' . e($p['name'] ?? '') . '</span><span class="plist__dots" aria-hidden="true"></span>'
                . ($showPrices ? '<span class="plist__price">' . e($p['price'] ?? '') . '<small>' . e($p['period'] ?? '') . '</small></span>' : '<span class="plist__price"><small>κατόπιν πρότασης</small></span>') . '</li>';
        }
        $o .= '</ul>';
    }
    return $o . '</div>';
}


/** Το icon της GRENADE ως διανυσματικά κομμάτια (για το animation «Line draw»). */
function icon_sprite(): string {
    return '<svg width="0" height="0" style="position:absolute" aria-hidden="true" focusable="false"><defs>'
      . '<path id="gr-sl" pathLength="1" d="M388,103 L23,732 L0,829 L1,834 L376,725 L374,720 L271,621 L267,609Z"/>'
      . '<path id="gr-st" pathLength="1" d="M474,0 L381,379 L389,379 L523,340 L534,342 L913,701 L910,691 L552,71 L486,8Z"/>'
      . '<path id="gr-sb" pathLength="1" d="M960,825 L678,556 L642,696 L631,709 L134,855 L134,858 L865,858 L956,830Z"/>'
      . '<path id="gr-core" pathLength="1" d="M517,403 L371,443 L364,450 L329,598 L440,705 L448,705 L589,664 L594,656 L629,513 L612,493Z"/>'
      . '<g id="gr-icon"><use href="#gr-sl"/><use href="#gr-st"/><use href="#gr-sb"/><use href="#gr-core"/></g>'
      . '</defs></svg>';
}

/** Animation «Line draw»: το icon σχεδιάζεται με μια γραμμή, το εξάγωνο γεμίζει μπλε, σβήνει και ξαναρχίζει. */
function icon_fx(string $class): string {
    return '<div class="fx ' . $class . '" aria-hidden="true"><svg viewBox="0 0 960 858" focusable="false">'
      . '<use class="fx__ghost" href="#gr-icon"/>'
      . '<use class="fx__ln" href="#gr-sl"/><use class="fx__ln" href="#gr-st"/><use class="fx__ln" href="#gr-sb"/>'
      . '<use class="fx__core" href="#gr-core"/></svg></div>';
}

/* ---------------- Layout ---------------- */
function render_head(array $c, array $meta): void {
    $s = $c['settings'] ?? [];
    $site = $s['siteName'] ?? 'GRENADE';
    $title = !empty($meta['title']) ? $meta['title'] . ' | ' . $site : ($s['seoTitle'] ?? $site);
    $desc = $meta['description'] ?? ($s['seoDescription'] ?? '');
    $og = $meta['image'] ?? ($s['ogImage'] ?? '');
    $primary = safe_color($s['colorPrimary'] ?? '', '#1e9bff');
    $accent = safe_color($s['colorAccent'] ?? '', '#D74086');
    $dark = safe_color($s['colorDark'] ?? '', '#000000');
    $origin = (is_https() ? 'https://' : 'http://') . preg_replace('/[^a-z0-9.:-]/i', '', $_SERVER['HTTP_HOST'] ?? 'grenade.gr');
    $canon = STATIC_EXPORT ? '' : $origin . strtok($_SERVER['REQUEST_URI'] ?? '/', '?');
    ?><!DOCTYPE html>
<html lang="el">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($title) ?></title>
<meta name="description" content="<?= e($desc) ?>">
<?php if ($canon): ?><link rel="canonical" href="<?= e($canon) ?>"><?php endif; ?>
<meta property="og:title" content="<?= e($title) ?>">
<meta property="og:description" content="<?= e($desc) ?>">
<meta property="og:type" content="<?= e($meta['ogType'] ?? 'website') ?>">
<meta property="og:locale" content="el_GR">
<?php if ($og && ($ou = safe_url($og))): ?><meta property="og:image" content="<?= e(is_external($ou) ? $ou : $origin . $ou) ?>"><?php endif; ?>
<meta name="theme-color" content="<?= e($dark) ?>">
<?php if (!empty($s['favicon'])): ?><link rel="icon" href="<?= e(safe_url($s['favicon'])) ?>"><?php elseif (is_file(ROOT . '/assets/img/favicon.png')): ?><link rel="icon" type="image/png" href="<?= e(asset('assets/img/favicon.png')) ?>"><link rel="apple-touch-icon" href="<?= e(asset('assets/img/icon.png')) ?>"><?php else: ?>
<link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='%23000'/><circle cx='15' cy='17' r='8' fill='%23<?= e(ltrim($primary, '#')) ?>'/><circle cx='23' cy='9' r='3.5' fill='%23<?= e(ltrim($accent, '#')) ?>'/></svg>"><?php endif; ?>
<?php if (is_file(ROOT . '/assets/fonts/Averta-Regular.woff2')): ?><link rel="stylesheet" href="<?= e(asset('assets/css/fonts.css')) ?>"><?php endif; ?>
<link rel="stylesheet" href="<?= e(asset('assets/css/style.css')) ?>">
<style>:root{--primary:<?= $primary ?>;--accent:<?= $accent ?>;--dark:<?= $dark ?>;}</style>
<?php if (!empty($meta['jsonld'])) foreach ($meta['jsonld'] as $ld): ?>
<script type="application/ld+json"><?= json_encode($ld, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?></script>
<?php endforeach; ?>
</head>
<?php
}

function render_header(array $c, string $active): void {
    $nav = [
        ['services', '/services', 'Services'],
        ['work', '/work', 'Work'],
        ['pricing', '/pricing', 'Πακέτα'],
        ['about', '/about', 'About'],
        ['gren-aid', '/gren-aid', 'Gren-AID'],
        ['blog', '/blog', 'Blog'],
    ];
    $services = g($c, 'services.items', []);
    ?>
<body class="page-<?= e($active ?: 'home') ?>">
<?= icon_sprite() ?>
<a class="skip" href="#main">Μετάβαση στο περιεχόμενο</a>
<header class="nav" id="top">
  <div class="wrap nav__inner">
    <a class="brand" href="<?= e(url('/')) ?>" aria-label="<?= e(g($c, 'settings.siteName', 'GRENADE')) ?>, αρχική"><?= brand_mark($c) ?></a>
    <nav class="nav__links" id="navlinks" aria-label="Κύριο μενού">
      <?php foreach ($nav as [$key, $href, $label]): $is = $active === $key; ?>
        <?php if ($key === 'services' && $services): ?>
        <div class="dd">
          <a href="<?= e(url($href)) ?>" class="<?= $is ? 'is-active' : '' ?>"<?= $is ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
          <button class="dd__btn" aria-expanded="false" aria-label="Όλα τα services"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M6 9l6 6 6-6"/></svg></button>
          <div class="dd__menu">
            <?php foreach ($services as $sv): ?><a href="<?= e(url('/services/' . $sv['slug'])) ?>"><span class="dd__ico"><?= icon($sv['icon'] ?? '') ?></span><?= e($sv['title']) ?></a><?php endforeach; ?>
          </div>
        </div>
        <?php else: ?>
        <a href="<?= e(url($href)) ?>" class="<?= $is ? 'is-active' : '' ?>"<?= $is ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
      <a class="btn btn--sm btn--primary nav__cta" href="<?= e(url('/contact')) ?>"><?= e(g($c, 'settings.headerCtaText', "Let's talk")) ?></a>
      <div class="nav__mobilefoot">
        <?php if ($em = g($c, 'contact.email')): ?><a href="mailto:<?= e($em) ?>"><?= e($em) ?></a><?php endif; ?>
        <?= socials($c) ?>
      </div>
    </nav>
    <button class="nav__toggle" aria-expanded="false" aria-controls="navlinks" aria-label="Μενού"><span></span><span></span></button>
  </div>
</header>
<main id="main">
<?php
}

function page_hero(string $eyebrow, string $title, string $intro = '', array $crumbs = [], string $extra = ''): void {
    ?>
<section class="phero">
  <?= icon_fx('fx--phero') ?>
  <div class="wrap">
    <?php if ($crumbs): ?>
    <nav class="crumbs" aria-label="Breadcrumb"><a href="<?= e(url('/')) ?>">Home</a><?php foreach ($crumbs as [$label, $href]): ?><span aria-hidden="true">/</span><?php if ($href): ?><a href="<?= e(url($href)) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?><?php endforeach; ?></nav>
    <?php endif; ?>
    <?php if ($eyebrow): ?><p class="eyebrow"><?= e($eyebrow) ?></p><?php endif; ?>
    <h1><?= e($title) ?></h1>
    <?php if ($intro): ?><p class="phero__intro"><?= e($intro) ?></p><?php endif; ?>
    <?= $extra ?>
  </div>
</section>
<?php
}

function cta_band(array $c, string $title = '', string $text = ''): void {
    $t = $title ?: g($c, 'home.cta.title', 'Ready to BOOM?');
    $x = $text ?: g($c, 'home.cta.text');
    ?>
<section class="ctaband">
  <div class="wrap ctaband__inner reveal">
    <div><h2><?= e($t) ?></h2><?php if ($x): ?><p><?= e($x) ?></p><?php endif; ?></div>
    <a class="btn btn--light btn--lg" href="<?= e(url(g($c, 'home.cta.link', '/contact'))) ?>"><?= e(g($c, 'home.cta.buttonText', 'Ζήτα πρόταση')) ?> <?= icon('arrow') ?></a>
  </div>
</section>
<?php
}

function render_footer(array $c): void {
    $ct = $c['contact'] ?? [];
    $phone = $ct['phone'] ?? '';
    ?>
</main>
<footer class="footer">
  <div class="wrap footer__grid">
    <div class="footer__brand">
      <a class="brand" href="<?= e(url('/')) ?>"><?= brand_mark($c, true) ?></a>
      <p><?= e(g($c, 'footer.text')) ?></p>
      <?= socials($c) ?>
    </div>
    <div>
      <h3>Services</h3>
      <ul><?php foreach (g($c, 'services.items', []) as $sv): ?><li><a href="<?= e(url('/services/' . $sv['slug'])) ?>"><?= e($sv['title']) ?></a></li><?php endforeach; ?></ul>
    </div>
    <div>
      <h3>GRENADE</h3>
      <ul>
        <li><a href="<?= e(url('/work')) ?>">Work</a></li>
        <li><a href="<?= e(url('/pricing')) ?>">Πακέτα & τιμές</a></li>
        <li><a href="<?= e(url('/about')) ?>">About</a></li>
        <li><a href="<?= e(url('/gren-aid')) ?>">Gren-AID</a></li>
        <li><a href="<?= e(url('/blog')) ?>">Blog</a></li>
        <li><a href="<?= e(url('/contact')) ?>">Contact</a></li>
      </ul>
    </div>
    <div>
      <h3>Contact</h3>
      <ul class="footer__contact">
        <?php if (!empty($ct['email'])): ?><li><?= icon('mail') ?><a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a></li><?php endif; ?>
        <?php if ($phone): ?><li><?= icon('phone') ?><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $phone)) ?>"><?= e($phone) ?></a></li><?php endif; ?>
        <?php if (!empty($ct['address'])): ?><li><?= icon('pin') ?><span><?= e($ct['address']) ?></span></li><?php endif; ?>
      </ul>
    </div>
  </div>
  <div class="wrap footer__bottom">
    <span>© <?= date('Y') ?> <?= e(g($c, 'footer.copyright', 'GRENADE')) ?></span>
    <a href="<?= e(url('/privacy')) ?>"><?= e(g($c, 'legal.privacyTitle', 'Πολιτική Απορρήτου')) ?></a>
  </div>
</footer>
<?php if (g($c, 'settings.mobileBarEnabled', true)): ?>
<div class="mbar" aria-label="Γρήγορη επικοινωνία">
  <?php if ($phone): ?><a class="mbar__call" href="tel:<?= e(preg_replace('/[^+\d]/', '', $phone)) ?>"><?= icon('phone') ?> Κάλεσέ μας</a>
  <?php elseif (!empty($ct['email'])): ?><a class="mbar__call" href="mailto:<?= e($ct['email']) ?>"><?= icon('mail') ?> Email</a><?php endif; ?>
  <a class="mbar__cta" href="<?= e(url('/contact')) ?>"><?= icon('chat') ?> <?= e(g($c, 'settings.headerCtaText', "Let's talk")) ?></a>
</div>
<?php endif; ?>
<script src="<?= e(asset('assets/js/main.js')) ?>" defer></script>
</body>
</html>
<?php
}
