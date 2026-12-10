<?php
$a = g($c, 'about', []);
render_head($c, ['title' => 'About', 'description' => $a['intro'] ?? '']);
render_header($c, 'about');
page_hero($a['eyebrow'] ?? 'About us', $a['title'] ?? '', $a['intro'] ?? '', [['About', '']]);
?>
<section class="section section--first">
  <div class="wrap about">
    <div class="about__copy reveal">
      <?php if (!empty($a['image'])): ?><img class="about__img" src="<?= e(safe_url($a['image'])) ?>" alt=""><?php endif; ?>
      <div class="prose prose--lg"><?= nl2p($a['story'] ?? '') ?></div>
    </div>
    <div class="stats reveal"><?php foreach (g($c, 'stats', []) as $st): ?><div class="stat"><strong><?= e($st['value'] ?? '') ?></strong><span><?= e($st['label'] ?? '') ?></span></div><?php endforeach; ?></div>
  </div>
</section>
<?php if (!empty($a['values'])): ?>
<section class="section section--dark">
  <div class="wrap">
    <div class="head reveal"><p class="eyebrow">Our values</p><h2>Αυτά πιστεύουμε.</h2></div>
    <div class="values"><?php foreach ($a['values'] as $i => $v): ?><div class="value reveal" style="--d:<?= $i * 70 ?>ms"><span class="value__n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><h3><?= e($v['title'] ?? '') ?></h3><p><?= e($v['text'] ?? '') ?></p></div><?php endforeach; ?></div>
  </div>
</section>
<?php endif; ?>
<?php if (!empty($a['team'])): ?>
<section class="section">
  <div class="wrap">
    <div class="head reveal"><p class="eyebrow">The team</p><h2>Οι άνθρωποι πίσω από το BOOM.</h2></div>
    <div class="team"><?php foreach ($a['team'] as $i => $t): ?>
      <article class="member reveal"><div class="member__photo"><?= media($t['photo'] ?? '', $t['name'] ?? '', $i + 1, $t['name'] ?? '') ?></div><h3><?= e($t['name'] ?? '') ?></h3><p class="member__role"><?= e($t['role'] ?? '') ?></p><p><?= e($t['bio'] ?? '') ?></p></article>
    <?php endforeach; ?></div>
  </div>
</section>
<?php endif; ?>
<?php require __DIR__ . '/_process.php'; cta_band($c, "Let's work together."); render_footer($c);
