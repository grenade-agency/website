<?php
$ct = g($c, 'contact', []);
render_head($c, ['title' => 'Contact', 'description' => $ct['text'] ?? '']);
render_header($c, 'contact');
$sent = isset($_GET['sent']);
$err = isset($_GET['error']);
$pre = mb_substr((string)($_GET['service'] ?? ''), 0, 80);
$opts = lines($ct['formServices'] ?? '');
foreach (g($c, 'services.items', []) as $s) $opts[] = $s['title'];
foreach (g($c, 'pricing.groups.0.items', []) as $p) $opts[] = 'Πακέτο ' . ($p['name'] ?? '');
$opts = array_values(array_unique($opts));
if ($pre !== '' && !in_array($pre, $opts, true)) $opts[] = $pre;
page_hero($ct['eyebrow'] ?? 'Contact', $ct['title'] ?? '', $ct['text'] ?? '', [['Contact', '']]);
?>
<section class="section section--first">
  <div class="wrap contact">
    <aside class="contact__info reveal">
      <ul class="contact__list">
        <?php if (!empty($ct['email'])): ?><li><span class="ci"><?= icon('mail') ?></span><div><small>Email</small><a href="mailto:<?= e($ct['email']) ?>"><?= e($ct['email']) ?></a></div></li><?php endif; ?>
        <?php if (!empty($ct['phone'])): ?><li><span class="ci"><?= icon('phone') ?></span><div><small>Τηλέφωνο</small><a href="tel:<?= e(preg_replace('/[^+\d]/', '', $ct['phone'])) ?>"><?= e($ct['phone']) ?></a></div></li><?php endif; ?>
        <?php if (!empty($ct['address'])): ?><li><span class="ci"><?= icon('pin') ?></span><div><small>Περιοχή</small><span><?= e($ct['address']) ?></span></div></li><?php endif; ?>
        <?php if (!empty($ct['hours'])): ?><li><span class="ci"><?= icon('clock') ?></span><div><small>Ωράριο</small><span><?= e($ct['hours']) ?></span></div></li><?php endif; ?>
      </ul>
      <?= socials($c, 'socials socials--dark') ?>
    </aside>
    <?php if (!empty($ct['formEnabled'])): ?>
    <form class="form reveal" method="post" action="<?= e(STATIC_EXPORT ? '#' : url('/send.php')) ?>" id="contact-form" novalidate>
      <?php if ($sent): ?><div class="alert alert--ok" role="status"><?= e($ct['successMessage'] ?? 'Ευχαριστούμε!') ?></div><?php endif; ?>
      <?php if ($err): ?><div class="alert alert--err" role="alert">Κάτι πήγε στραβά. Έλεγξε τα πεδία με * και δοκίμασε ξανά.</div><?php endif; ?>
      <h2 class="form__title">Στείλε μας μήνυμα</h2>
      <div class="form__row">
        <label>Όνομα *<input name="name" required maxlength="100" autocomplete="name"></label>
        <label>Εταιρεία<input name="company" maxlength="120" autocomplete="organization"></label>
      </div>
      <div class="form__row">
        <label>Email *<input type="email" name="email" required maxlength="150" autocomplete="email" inputmode="email"></label>
        <label>Τηλέφωνο<input type="tel" name="phone" maxlength="30" autocomplete="tel" inputmode="tel"></label>
      </div>
      <label>Με ενδιαφέρει
        <select name="service"><option value="">Διάλεξε…</option><?php foreach ($opts as $o): ?><option<?= $o === $pre ? ' selected' : '' ?>><?= e($o) ?></option><?php endforeach; ?></select>
      </label>
      <label>Πες μας λίγα λόγια *<textarea name="message" rows="5" required maxlength="3000" placeholder="Τι κάνει η επιχείρησή σου και τι θέλεις να πετύχεις;"></textarea></label>
      <label class="hp" aria-hidden="true">Website<input name="website" tabindex="-1" autocomplete="off"></label>
      <input type="hidden" name="ts" value="<?= time() ?>">
      <label class="check"><input type="checkbox" name="consent" required> <span>Συμφωνώ να χρησιμοποιηθούν τα στοιχεία μου μόνο για να επικοινωνήσετε μαζί μου (<a href="<?= e(url('/privacy')) ?>">Πολιτική Απορρήτου</a>).</span></label>
      <button class="btn btn--accent btn--lg btn--block" type="submit">Send it 💥</button>
    </form>
    <?php endif; ?>
  </div>
</section>
<?php render_footer($c);
