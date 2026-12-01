<?php
include APP . '/views/partials/page_head.php';
$pg = fn($k) => Content::get($owner, $k);
$map = s('map_query');
?>
<section class="sec sec-tight">
  <div class="container">
    <div class="contact-cards">
      <a class="c-card c-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener">
        <span class="c-ic"><?= wa_icon() ?></span>
        <span><b><?= e($pg('wa_title')) ?></b><span><?= e($pg('wa_text')) ?></span><em><?= e(s('phone_display')) ?></em></span>
      </a>
      <a class="c-card" href="<?= e(tel_link()) ?>"><span class="c-ic"><?= icon('phone') ?></span><span><b><?= e($pg('call_title')) ?></b><em><?= e(s('phone_display')) ?></em></span></a>
      <a class="c-card" href="mailto:<?= e(s('email')) ?>"><span class="c-ic"><?= icon('mail') ?></span><span><b><?= e($pg('mail_title')) ?></b><em><?= e(s('email')) ?></em></span></a>
      <div class="c-card"><span class="c-ic"><?= icon('pin') ?></span><span><b><?= e($pg('addr_title')) ?></b><span><?= e(t('footer_address')) ?></span></span></div>
      <div class="c-card"><span class="c-ic"><?= icon('clock') ?></span><span><b><?= e($pg('hours_title')) ?></b><span><?= e(t('footer_hours')) ?></span></span></div>
    </div>
    <?php if ($map !== ''): ?>
    <div class="map-box">
      <h2><?= e($pg('map_title')) ?></h2>
      <iframe title="<?= e($pg('map_title')) ?>" src="https://maps.google.com/maps?q=<?= rawurlencode($map) ?>&hl=<?= e(Content::$lang) ?>&z=16&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php include APP . '/views/partials/reviews.php';
