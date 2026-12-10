<?php
render_head($c, ['title' => 'Πακέτα & τιμές', 'description' => g($c, 'pricing.intro')]);
render_header($c, 'pricing');
page_hero(g($c, 'pricing.eyebrow', 'Pricing'), g($c, 'pricing.title'), g($c, 'pricing.intro'), [['Πακέτα & τιμές', '']]);
$show = (bool)g($c, 'pricing.showPrices', true);
?>
<section class="section section--first">
  <div class="wrap pgroups">
    <?php foreach (g($c, 'pricing.groups', []) as $grp) echo price_group($grp, $show); ?>
    <?php if ($n = g($c, 'pricing.note')): ?><div class="notebox reveal"><?= icon('chat') ?><p><?= e($n) ?></p><a class="btn btn--accent" href="<?= e(url('/contact?service=' . rawurlencode('Custom πακέτο'))) ?>">Ζήτα custom πρόταση</a></div><?php endif; ?>
  </div>
</section>
<?php render_footer($c);
