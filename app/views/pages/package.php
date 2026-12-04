<?php
/** @var Item $item */
$img = $item->raw('detail_image');
$body = $item->get('detail_body');
$feat = $item->raw('featured') === '1';
$stay = Content::items('stay_items');
?>
<section class="detail-hero">
  <div class="container detail-grid<?= $img ? '' : ' no-img' ?>">
    <div class="detail-txt">
      <a class="back" href="<?= e(url('packages')) ?>"><?= icon('left') ?><?= e(t('lbl_back_packages')) ?></a>
      <?php if ($feat && $item->get('flag')): ?><span class="from"><?= e($item->get('flag')) ?></span><?php endif; ?>
      <h1><?= e($item->get('title')) ?></h1>
      <?php if ($item->get('detail_intro')): ?><p class="lead"><?= e($item->get('detail_intro')) ?></p><?php endif; ?>
      <div class="d-price"><b><?= e($item->shown('price')) ?></b><small><?= e(t('lbl_all_inclusive')) ?></small></div>
      <div class="ctas">
        <a class="btn btn-wa" href="<?= e(wa_for($item->get('title'))) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(t('btn_ask')) ?></a>
        <a class="btn btn-ghost" href="<?= e(tel_link()) ?>"><?= icon('phone') ?><?= e(t('lbl_call')) ?></a>
      </div>
    </div>
    <?php if ($img): ?><div class="detail-img media"><img src="<?= e(media($img)) ?>"<?= edimg($item->owner(), 'detail_image') ?> alt="<?= e($item->get('title')) ?>"></div><?php endif; ?>
  </div>
</section>

<section class="sec sec-tight">
  <div class="container detail-body">
    <div class="d-block"><h2><?= e(t('lbl_included')) ?></h2>
      <ul class="feat"><?php foreach ($item->lines('features') as $li): ?><li><?= icon('check') ?><?= e($li) ?></li><?php endforeach; ?></ul>
      <p class="pk-note left"><?= e(hp('pk_note')) ?></p>
    </div>
    <?php if ($body !== ''): ?>
    <div class="d-block"><h2><?= e(t('lbl_about_treatment')) ?></h2><?= paras($body) ?></div>
    <?php endif; ?>
    <?php if ($stay): ?>
    <div class="d-block"><h2><?= e(hp('incl_title')) ?></h2>
      <ul class="stay-list"><?php foreach ($stay as $st): ?><li><span class="i"><?= icon($st->raw('icon') ?: 'check') ?></span><div><b><?= e($st->get('title')) ?></b><span><?= e($st->get('text')) ?></span></div></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php
$exclude = $item->id;
$withIncl = false;
$headPre = '';
$headTitle = t('lbl_other_packages');
$headIntro = '';
if (count(Content::items('packages')) > 1) {
    include APP . '/views/partials/packages.php';
}
include APP . '/views/partials/process.php';
include APP . '/views/partials/quote.php';
