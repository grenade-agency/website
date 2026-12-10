<?php
render_head($c, ['title' => 'Η σελίδα δεν βρέθηκε']);
render_header($c, '');
?>
<section class="phero phero--404">
  <?= icon_fx('fx--phero') ?>
  <div class="wrap">
    <p class="eyebrow">Error 404</p>
    <h1>Ουπς, αυτή η σελίδα έκανε… BOOM.</h1>
    <p class="phero__intro">Η σελίδα που ψάχνεις δεν υπάρχει ή μετακινήθηκε.</p>
    <div class="phero__cta"><a class="btn btn--accent" href="<?= e(url('/')) ?>">Πίσω στην αρχική</a><a class="btn btn--ghost" href="<?= e(url('/services')) ?>">Δες τα services</a></div>
  </div>
</section>
<?php render_footer($c);
