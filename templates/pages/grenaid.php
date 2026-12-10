<?php
$a = g($c, 'grenaid', []);
render_head($c, ['title' => 'Gren-AID', 'description' => $a['intro'] ?? '', 'image' => $a['image'] ?? '']);
render_header($c, 'gren-aid');
page_hero($a['eyebrow'] ?? 'Gren-AID', $a['title'] ?? '', $a['intro'] ?? '', [['Gren-AID', '']]);
?>
<section class="section section--first">
  <div class="wrap detail">
    <article class="detail__main">
      <?php if (!empty($a['image'])): ?><img class="detail__img reveal" src="<?= e(safe_url($a['image'])) ?>" alt=""><?php endif; ?>
      <div class="prose prose--lg reveal"><?= md($a['body'] ?? '') ?></div>
    </article>
    <aside class="detail__side">
      <div class="sidecard sidecard--aid reveal">
        <span class="aid__heart" aria-hidden="true"><?= icon('heart') ?></span>
        <h3>Our partners</h3>
        <?php foreach ($a['partners'] ?? [] as $p): ?>
        <div class="partner"><?php if (!empty($p['logo'])): ?><img src="<?= e(safe_url($p['logo'])) ?>" alt="<?= e($p['name'] ?? '') ?>"><?php endif; ?><strong><?= e($p['name'] ?? '') ?></strong><p><?= e($p['text'] ?? '') ?></p><?php if (!empty($p['link'])): ?><a href="<?= e(safe_url($p['link'])) ?>" target="_blank" rel="noopener">Επίσκεψη ↗</a><?php endif; ?></div>
        <?php endforeach; ?>
        <a class="btn btn--light btn--block" href="<?= e(url('/contact?service=' . rawurlencode('Gren-AID'))) ?>">Πρότεινε μια συνεργασία</a>
      </div>
    </aside>
  </div>
</section>
<?php render_footer($c);
