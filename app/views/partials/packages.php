<?php
/** @var array $exclude optional item id to leave out */
$pks = array_values(array_filter(Content::items('packages'), fn($it) => $it->id !== ($exclude ?? 0)));
$stay = Content::items('stay_items');
$withHead = $withHead ?? true;
$withIncl = $withIncl ?? true;
?>
<!-- 6. PACKAGES -->
<section class="sec packages" id="packages">
  <div class="container">
    <?php if ($withHead): ?>
    <div class="head">
      <span class="pre"><?= e($headPre ?? hp('pk_pre')) ?></span>
      <h2><?= e($headTitle ?? hp('pk_title')) ?></h2>
      <?php if (($headIntro ?? hp('pk_intro')) !== ''): ?><p><?= e($headIntro ?? hp('pk_intro')) ?></p><?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="pk-grid" data-dots>
      <?php foreach ($pks as $it) include __DIR__ . '/package_card.php'; ?>
    </div>
    <p class="pk-note"><?= e(hp('pk_note')) ?></p>
    <?php if ($withIncl): ?>
    <div class="incl">
      <div class="incl-txt">
        <span class="pre"><?= e(hp('incl_pre')) ?></span>
        <h3><?= e(hp('incl_title')) ?></h3>
        <ul class="stay-list">
          <?php foreach ($stay as $st): ?>
          <li><span class="i"><?= icon($st->raw('icon') ?: 'check') ?></span><div><b><?= e($st->get('title')) ?></b><span><?= e($st->get('text')) ?></span></div></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="incl-img"><img src="<?= e(media(hp('incl_img'))) ?>"<?= edimg('page:home', 'incl_img') ?> alt="Selfie Smile VIP transfer van" width="1100" height="468" loading="lazy"></div>
    </div>
    <?php endif; ?>
  </div>
</section>
