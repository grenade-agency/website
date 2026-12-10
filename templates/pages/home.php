<?php
$h = g($c, 'home.hero', []);
$site = g($c, 'settings.siteName', 'GRENADE');
render_head($c, ['jsonld' => [[
  '@context' => 'https://schema.org', '@type' => 'ProfessionalService', 'name' => $site,
  'description' => g($c, 'settings.seoDescription'), 'email' => g($c, 'contact.email'), 'telephone' => g($c, 'contact.phone'),
  'address' => ['@type' => 'PostalAddress', 'addressRegion' => 'Αττική', 'addressCountry' => 'GR'],
  'sameAs' => array_values(array_filter(array_map('safe_url', g($c, 'social', [])))),
]]]);
render_header($c, '');
$services = g($c, 'services.items', []);
$work = g($c, 'work.items', []);
?>
<section class="hero">
  <?= icon_fx('fx--hero') ?>
  <div class="wrap hero__inner">
    <div class="hero__copy">
      <p class="eyebrow reveal"><?= e($h['eyebrow'] ?? '') ?></p>
      <h1 class="hero__title reveal"><?= e($h['titleLine1'] ?? '') ?> <span class="hl"><?= e($h['titleHighlight'] ?? '') ?></span></h1>
      <p class="hero__sub reveal"><?= e($h['subtitle'] ?? '') ?></p>
      <div class="hero__cta reveal">
        <?php if (!empty($h['ctaPrimaryText'])): ?><a class="btn btn--accent btn--lg" href="<?= e(safe_url($h['ctaPrimaryLink'] ?? '/contact')) ?>"><?= e($h['ctaPrimaryText']) ?> <?= icon('arrow') ?></a><?php endif; ?>
        <?php if (!empty($h['ctaSecondaryText'])): ?><a class="btn btn--ghost btn--lg" href="<?= e(safe_url($h['ctaSecondaryLink'] ?? '/work')) ?>"><?= e($h['ctaSecondaryText']) ?></a><?php endif; ?>
      </div>
    </div>
    <?php if (!empty($h['image'])): ?><div class="hero__media reveal"><img src="<?= e(safe_url($h['image'])) ?>" alt=""></div><?php endif; ?>
  </div>
</section>

<?php if ($mq = g($c, 'home.marquee', [])): ?>
<div class="marquee" aria-hidden="true"><div class="marquee__track">
  <?php for ($r = 0; $r < 2; $r++): foreach ($mq as $m): ?><span><?= e($m['text'] ?? '') ?></span><b>✦</b><?php endforeach; endfor; ?>
</div></div>
<?php endif; ?>

<?php if ($services): ?>
<section class="section">
  <div class="wrap">
    <div class="head head--row reveal">
      <div><p class="eyebrow"><?= e(g($c, 'services.eyebrow', 'Services')) ?></p><h2><?= e(g($c, 'home.servicesTitle')) ?></h2></div>
      <a class="btn btn--outline" href="<?= e(url('/services')) ?>">Όλα τα services <?= icon('arrow') ?></a>
    </div>
    <div class="services"><?php foreach ($services as $i => $s) echo service_card($s, $i); ?></div>
  </div>
</section>
<?php endif; ?>

<?php if ($work): ?>
<section class="section section--dark">
  <div class="wrap">
    <div class="head head--row reveal">
      <div><p class="eyebrow"><?= e(g($c, 'work.eyebrow', 'Our work')) ?></p><h2><?= e(g($c, 'home.workTitle')) ?></h2></div>
      <a class="btn btn--ghost" href="<?= e(url('/work')) ?>">Όλα τα projects <?= icon('arrow') ?></a>
    </div>
    <div class="work"><?php foreach (array_slice($work, 0, 6) as $i => $w) echo work_card($w, $i); ?></div>
  </div>
</section>
<?php endif; ?>

<section class="section">
  <div class="wrap about">
    <div class="about__copy reveal">
      <p class="eyebrow"><?= e(g($c, 'home.intro.eyebrow')) ?></p>
      <h2><?= e(g($c, 'home.intro.title')) ?></h2>
      <div class="prose"><?= nl2p(g($c, 'home.intro.text')) ?></div>
      <?php if (g($c, 'home.intro.linkText')): ?><a class="btn btn--outline" href="<?= e(safe_url(g($c, 'home.intro.link', '/about'))) ?>"><?= e(g($c, 'home.intro.linkText')) ?> <?= icon('arrow') ?></a><?php endif; ?>
    </div>
    <div class="stats reveal"><?php foreach (g($c, 'stats', []) as $st): ?><div class="stat"><strong><?= e($st['value'] ?? '') ?></strong><span><?= e($st['label'] ?? '') ?></span></div><?php endforeach; ?></div>
  </div>
</section>

<?php if (g($c, 'home.showProcess', true)): require __DIR__ . '/_process.php'; endif; ?>

<?php if (g($c, 'home.showPricingTeaser', true) && ($grp = g($c, 'pricing.groups.0', []))): ?>
<section class="section">
  <div class="wrap">
    <div class="head head--center reveal"><p class="eyebrow"><?= e(g($c, 'pricing.eyebrow', 'Pricing')) ?></p><h2><?= e(g($c, 'pricing.title')) ?></h2></div>
    <?= price_group(array_merge($grp, ['title' => '', 'intro' => '']), (bool)g($c, 'pricing.showPrices', true)) ?>
    <p class="center reveal"><a class="btn btn--outline" href="<?= e(url('/pricing')) ?>">Δες όλα τα πακέτα & τις τιμές <?= icon('arrow') ?></a></p>
  </div>
</section>
<?php endif; ?>

<?php $posts = published_posts($c); if (g($c, 'home.showBlog', true) && $posts): ?>
<section class="section section--tint">
  <div class="wrap">
    <div class="head head--row reveal">
      <div><p class="eyebrow"><?= e(g($c, 'blog.eyebrow', 'Blog')) ?></p><h2><?= e(g($c, 'blog.title')) ?></h2></div>
      <a class="btn btn--outline" href="<?= e(url('/blog')) ?>">Όλα τα άρθρα <?= icon('arrow') ?></a>
    </div>
    <div class="posts"><?php foreach (array_slice($posts, 0, 3) as $i => $p) echo post_card($p, $i); ?></div>
  </div>
</section>
<?php endif; ?>

<?php cta_band($c); render_footer($c);
