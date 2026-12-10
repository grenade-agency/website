<?php
$b = g($c, 'blog', []);
render_head($c, ['title' => 'Blog', 'description' => $b['intro'] ?? '']);
render_header($c, 'blog');
page_hero($b['eyebrow'] ?? 'Blog', $b['title'] ?? '', $b['intro'] ?? '', [['Blog', '']]);
$posts = published_posts($c);
$cats = array_values(array_unique(array_filter(array_map(fn($p) => $p['category'] ?? '', $posts))));
?>
<section class="section section--first">
  <div class="wrap">
    <?php if (!$posts): ?><p class="empty">Τα πρώτα άρθρα έρχονται σύντομα. Stay tuned!</p><?php else: ?>
    <?php if (count($cats) > 1): ?><div class="filters filters--light reveal" role="group" aria-label="Κατηγορίες"><button class="filter is-active" data-filter="*" aria-pressed="true">Όλα</button><?php foreach ($cats as $ct): ?><button class="filter" data-filter="<?= e($ct) ?>" aria-pressed="false"><?= e($ct) ?></button><?php endforeach; ?></div><?php endif; ?>
    <div class="posts"><?php foreach ($posts as $i => $p): ?><div class="pwrap" data-cat="<?= e($p['category'] ?? '') ?>"><?= post_card($p, $i) ?></div><?php endforeach; ?></div>
    <?php endif; ?>
  </div>
</section>
<?php cta_band($c); render_footer($c);
