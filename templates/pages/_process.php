<section class="section section--tint">
  <div class="wrap">
    <div class="head reveal"><p class="eyebrow"><?= e(g($c, 'process.eyebrow')) ?></p><h2><?= e(g($c, 'process.title')) ?></h2></div>
    <ol class="steps">
      <?php foreach (g($c, 'process.items', []) as $i => $st): ?>
      <li class="step reveal" style="--d:<?= $i * 80 ?>ms"><span class="step__n"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span><h3><?= e($st['title'] ?? '') ?></h3><p><?= e($st['text'] ?? '') ?></p></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
