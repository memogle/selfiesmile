<?php
/** @var Item $item */
$img = $item->raw('detail_image') ?: $item->raw('image');
$steps = $item->lines('detail_steps');
$incl = $item->lines('detail_includes');
$body = $item->get('detail_body');
$others = array_slice(array_values(array_filter(Content::items('treatments'), fn($x) => $x->id !== $item->id && $x->raw('image') !== '')), 0, 3);
?>
<section class="detail-hero">
  <div class="container detail-grid<?= $img ? '' : ' no-img' ?>">
    <div class="detail-txt">
      <a class="back" href="<?= e(url('treatments')) ?>"><?= icon('left') ?><?= e(t('lbl_back_treatments')) ?></a>
      <?php if ($item->get('from')): ?><span class="from"><?= e($item->get('from')) ?></span><?php endif; ?>
      <h1><?= e($item->get('title')) ?></h1>
      <?php if ($item->get('detail_intro')): ?><p class="lead"><?= e($item->get('detail_intro')) ?></p><?php endif; ?>
      <?php if ($item->get('days')): ?><p class="meta"><span class="days"><?= icon('clock') ?><?= e(t('lbl_stay')) ?>: <?= e($item->get('days')) ?></span></p><?php endif; ?>
      <div class="ctas">
        <a class="btn btn-wa" href="<?= e(wa_for($item->get('title'))) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(t('btn_ask')) ?></a>
        <a class="btn btn-ghost" href="<?= e(tel_link()) ?>"><?= icon('phone') ?><?= e(t('lbl_call')) ?></a>
      </div>
    </div>
    <?php if ($img): ?><div class="detail-img media"><img src="<?= e(media($img)) ?>"<?= edimg($item->owner(), $item->raw('detail_image') ? 'detail_image' : 'image') ?> alt="<?= e($item->get('image_alt') ?: $item->get('title')) ?>"></div><?php endif; ?>
  </div>
</section>

<?php if ($body !== '' || $steps || $incl): ?>
<section class="sec sec-tight">
  <div class="container detail-body">
    <?php if ($body !== ''): ?>
    <div class="d-block"><h2><?= e(t('lbl_about_treatment')) ?></h2><?= paras($body) ?></div>
    <?php endif; ?>
    <?php if ($steps): ?>
    <div class="d-block"><h2><?= e(t('lbl_steps')) ?></h2>
      <ol class="d-steps"><?php foreach ($steps as $i => $st): ?><li><span class="n"><?= $i + 1 ?></span><span><?= e($st) ?></span></li><?php endforeach; ?></ol>
    </div>
    <?php endif; ?>
    <?php if ($incl): ?>
    <div class="d-block"><h2><?= e(t('lbl_included')) ?></h2>
      <ul class="feat"><?php foreach ($incl as $li): ?><li><?= icon('check') ?><?= e($li) ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php endif; ?>

<?php if ($others): ?>
<section class="sec sec-lav">
  <div class="container">
    <div class="head"><h2><?= e(t('lbl_other_treatments')) ?></h2></div>
    <div class="tr-grid tr3" data-dots>
      <?php foreach ($others as $it) include APP . '/views/partials/treatment_card.php'; ?>
    </div>
  </div>
</section>
<?php endif; ?>
<?php include APP . '/views/partials/quote.php';
