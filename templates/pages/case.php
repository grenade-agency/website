<?php
$items = g($c, 'work.items', []);
$w = find_by_slug($items, $slug);
if (!$w) not_found($c);
$idx = array_search($w, $items, true);
$next = $items[($idx + 1) % count($items)];
render_head($c, ['title' => $w['title'], 'description' => $w['summary'] ?? '', 'image' => $w['image'] ?? '', 'ogType' => 'article']);
render_header($c, 'work');
$meta = '<dl class="cmeta">'
  . (!empty($w['client']) ? '<div><dt>Client</dt><dd>' . e($w['client']) . '</dd></div>' : '')
  . (!empty($w['category']) ? '<div><dt>Κατηγορία</dt><dd>' . e($w['category']) . '</dd></div>' : '')
  . (!empty($w['year']) ? '<div><dt>Έτος</dt><dd>' . e($w['year']) . '</dd></div>' : '')
  . (!empty($w['link']) && ($lu = safe_url($w['link'])) ? '<div><dt>Live</dt><dd><a href="' . e($lu) . '" target="_blank" rel="noopener">Επίσκεψη ↗</a></dd></div>' : '')
  . '</dl>';
page_hero('Case study', $w['title'], $w['summary'] ?? '', [['Work', '/work'], [$w['client'] ?: $w['title'], '']], $meta);
?>
<section class="section section--first">
  <div class="wrap">
    <div class="cover reveal"><?= media($w['image'] ?? '', $w['client'] ?? $w['title'], (int)$idx, $w['title'], false) ?></div>
    <div class="detail detail--case">
      <article class="detail__main">
        <?php foreach (['challenge' => 'The challenge', 'solution' => 'Τι κάναμε', 'results' => 'Results'] as $k => $label): if (!empty($w[$k])): ?>
        <div class="cblock reveal"><h2><?= e($label) ?></h2><div class="prose prose--lg"><?= md($w[$k]) ?></div></div>
        <?php endif; endforeach; ?>
      </article>
      <aside class="detail__side">
        <?php if ($sv = lines($w['services'] ?? '')): ?>
        <div class="sidecard reveal"><h3>Services</h3><ul class="checks"><?php foreach ($sv as $x): ?><li><?= icon('check') ?><?= e($x) ?></li><?php endforeach; ?></ul>
          <a class="btn btn--accent btn--block" href="<?= e(url('/contact')) ?>">Θέλω κάτι παρόμοιο</a></div>
        <?php endif; ?>
      </aside>
    </div>
    <?php $gal = array_values(array_filter($w['gallery'] ?? [], fn($g) => !empty($g['image']))); if ($gal): ?>
    <div class="gallery">
      <?php foreach ($gal as $gi): ?><figure class="reveal"><img src="<?= e(safe_url($gi['image'])) ?>" alt="<?= e($gi['caption'] ?? $w['title']) ?>" loading="lazy"><?php if (!empty($gi['caption'])): ?><figcaption><?= e($gi['caption']) ?></figcaption><?php endif; ?></figure><?php endforeach; ?>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php if ($next !== $w): ?>
<a class="nextcase" href="<?= e(url('/work/' . $next['slug'])) ?>">
  <span class="wrap"><small>Next project</small><strong><?= e($next['title']) ?></strong><?= icon('arrow') ?></span>
</a>
<?php endif; ?>
<?php render_footer($c);
