<?php
render_head($c, ['title' => 'Work', 'description' => g($c, 'work.intro')]);
render_header($c, 'work');
page_hero(g($c, 'work.eyebrow', 'Our work'), g($c, 'work.title'), g($c, 'work.intro'), [['Work', '']]);
$items = g($c, 'work.items', []);
?>
<section class="section section--dark section--first">
  <div class="wrap">
    <div class="filters reveal" role="group" aria-label="Φίλτρο κατηγορίας">
      <button class="filter is-active" data-filter="*" aria-pressed="true">Όλα <small><?= count($items) ?></small></button>
      <?php foreach (g($c, 'work.categories', []) as $cat): $n = count(array_filter($items, fn($w) => ($w['category'] ?? '') === $cat['name'])); if (!$n) continue; ?>
      <button class="filter" data-filter="<?= e($cat['name']) ?>" aria-pressed="false"><?= e($cat['name']) ?> <small><?= $n ?></small></button>
      <?php endforeach; ?>
    </div>
    <div class="work"><?php foreach ($items as $i => $w) echo work_card($w, $i); ?></div>
  </div>
</section>
<?php cta_band($c, 'Το επόμενο case study μπορεί να είναι το δικό σου.'); render_footer($c);
