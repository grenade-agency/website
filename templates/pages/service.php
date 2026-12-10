<?php
$items = g($c, 'services.items', []);
$s = find_by_slug($items, $slug);
if (!$s) not_found($c);
$faq = array_values(array_filter($s['faq'] ?? [], fn($f) => !empty($f['q'])));
$ld = [['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $s['title'], 'description' => $s['short'] ?? '', 'provider' => ['@type' => 'Organization', 'name' => g($c, 'settings.siteName', 'GRENADE')], 'areaServed' => 'GR']];
if ($faq) $ld[] = ['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f['q'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a'] ?? '']], $faq)];
render_head($c, ['title' => $s['title'], 'description' => $s['short'] ?? '', 'image' => $s['image'] ?? '', 'jsonld' => $ld]);
render_header($c, 'services');
page_hero('Services', $s['title'], $s['intro'] ?? '', [['Services', '/services'], [$s['title'], '']],
  '<div class="phero__cta"><a class="btn btn--accent" href="' . e(url('/contact?service=' . rawurlencode($s['title']))) . '">Ζήτα πρόταση ' . icon('arrow') . '</a></div>');
$related = array_values(array_filter(g($c, 'work.items', []), function ($w) use ($s) {
    $map = ['social' => 'Social Media', 'video' => 'Video', 'brand' => 'Branding', 'web' => 'Websites'];
    return ($map[$s['icon'] ?? ''] ?? '') === ($w['category'] ?? '');
}));
?>
<section class="section section--first">
  <div class="wrap detail">
    <article class="detail__main">
      <?php if (!empty($s['image'])): ?><img class="detail__img reveal" src="<?= e(safe_url($s['image'])) ?>" alt="<?= e($s['title']) ?>"><?php endif; ?>
      <div class="prose prose--lg reveal"><?= md($s['body'] ?? '') ?></div>
      <?php if ($faq): ?>
      <div class="faq reveal">
        <h2>FAQ</h2>
        <?php foreach ($faq as $f): ?><details><summary><?= e($f['q']) ?></summary><p><?= e($f['a'] ?? '') ?></p></details><?php endforeach; ?>
      </div>
      <?php endif; ?>
    </article>
    <aside class="detail__side">
      <div class="sidecard reveal">
        <span class="service__icon"><?= icon($s['icon'] ?? '') ?></span>
        <h3>Τι περιλαμβάνει</h3>
        <ul class="checks"><?php foreach (lines($s['deliverables'] ?? '') as $d): ?><li><?= icon('check') ?><?= e($d) ?></li><?php endforeach; ?></ul>
        <a class="btn btn--accent btn--block" href="<?= e(url('/contact?service=' . rawurlencode($s['title']))) ?>">Ζήτα πρόταση</a>
        <a class="btn btn--outline btn--block" href="<?= e(url('/pricing')) ?>">Δες τα πακέτα</a>
      </div>
      <nav class="sidenav reveal" aria-label="Άλλα services">
        <h3>Άλλα services</h3>
        <?php foreach ($items as $o): if ($o['slug'] === $s['slug']) continue; ?><a href="<?= e(url('/services/' . $o['slug'])) ?>"><?= icon($o['icon'] ?? '') ?><?= e($o['title']) ?></a><?php endforeach; ?>
      </nav>
    </aside>
  </div>
</section>
<?php if ($related): ?>
<section class="section section--dark">
  <div class="wrap">
    <div class="head reveal"><p class="eyebrow">Related work</p><h2>Δες το στην πράξη.</h2></div>
    <div class="work work--3"><?php foreach (array_slice($related, 0, 3) as $i => $w) echo work_card($w, $i, false); ?></div>
  </div>
</section>
<?php endif; ?>
<?php cta_band($c); render_footer($c);
