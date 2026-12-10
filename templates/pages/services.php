<?php
render_head($c, ['title' => 'Services', 'description' => g($c, 'services.intro')]);
render_header($c, 'services');
page_hero(g($c, 'services.eyebrow', 'Services'), g($c, 'services.title'), g($c, 'services.intro'), [['Services', '']]);
$items = g($c, 'services.items', []);
?>
<section class="section section--first">
  <div class="wrap">
    <div class="srows">
      <?php foreach ($items as $i => $s): ?>
      <a class="srow reveal" href="<?= e(url('/services/' . $s['slug'])) ?>">
        <span class="srow__n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="service__icon"><?= icon($s['icon'] ?? '') ?></span>
        <span class="srow__txt"><strong><?= e($s['title'] ?? '') ?></strong><span><?= e($s['short'] ?? '') ?></span></span>
        <span class="srow__go"><?= icon('arrow') ?></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php require __DIR__ . '/_process.php'; cta_band($c, 'Δεν ξέρεις από πού να ξεκινήσεις;', 'Πες μας τι θέλεις να πετύχεις και θα σου προτείνουμε το σωστό mix από services.'); render_footer($c);
