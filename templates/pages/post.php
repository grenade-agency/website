<?php
$posts = published_posts($c);
$p = find_by_slug($posts, $slug);
if (!$p) not_found($c);
$site = g($c, 'settings.siteName', 'GRENADE');
render_head($c, ['title' => $p['title'], 'description' => $p['excerpt'] ?: md_plain($p['body'] ?? ''), 'image' => $p['cover'] ?? '', 'ogType' => 'article',
  'jsonld' => [['@context' => 'https://schema.org', '@type' => 'BlogPosting', 'headline' => $p['title'], 'datePublished' => $p['date'] ?? '', 'author' => ['@type' => 'Organization', 'name' => $site], 'publisher' => ['@type' => 'Organization', 'name' => $site], 'description' => $p['excerpt'] ?? '']]]);
render_header($c, 'blog');
page_hero(($p['category'] ?? '') . ' · ' . greek_date($p['date'] ?? ''), $p['title'], $p['excerpt'] ?? '', [['Blog', '/blog'], [$p['title'], '']]);
$more = array_slice(array_values(array_filter($posts, fn($x) => $x['slug'] !== $p['slug'])), 0, 3);
?>
<section class="section section--first">
  <div class="wrap narrow">
    <?php if (!empty($p['cover'])): ?><img class="detail__img reveal" src="<?= e(safe_url($p['cover'])) ?>" alt=""><?php endif; ?>
    <article class="prose prose--lg prose--article reveal"><?= md($p['body'] ?? '') ?></article>
    <div class="share reveal">
      <a class="btn btn--outline" href="<?= e(url('/blog')) ?>">← Όλα τα άρθρα</a>
      <a class="btn btn--accent" href="<?= e(url('/contact')) ?>">Μίλα μας για το brand σου</a>
    </div>
  </div>
</section>
<?php if ($more): ?>
<section class="section section--tint">
  <div class="wrap"><div class="head reveal"><h2>Διάβασε επίσης</h2></div><div class="posts"><?php foreach ($more as $i => $m) echo post_card($m, $i); ?></div></div>
</section>
<?php endif; ?>
<?php render_footer($c);
