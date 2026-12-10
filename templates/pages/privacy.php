<?php
$t = g($c, 'legal.privacyTitle', 'Πολιτική Απορρήτου');
render_head($c, ['title' => $t]);
render_header($c, 'privacy');
page_hero('Legal', $t, '', [[$t, '']]);
?>
<section class="section section--first"><div class="wrap narrow"><article class="prose prose--lg prose--article"><?= md(g($c, 'legal.privacy')) ?></article></div></section>
<?php render_footer($c);
