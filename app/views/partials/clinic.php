<?php $photos = Content::items('clinic_photos'); $limit = $limit ?? 5; ?>
<!-- 8b. CLINIC -->
<section class="sec clinic" id="clinic">
  <div class="container clinic-grid">
    <div class="clinic-txt">
      <div class="head left" style="margin-bottom:24px"><span class="pre"><?= e(hp('cl_pre')) ?></span><h2><?= e(hp('cl_title')) ?></h2></div>
      <p><?= e(hp('cl_p1')) ?></p>
      <?php if (hp('cl_p2') !== ''): ?><p><?= e(hp('cl_p2')) ?></p><?php endif; ?>
      <ul class="feat">
        <?php foreach (text_lines(hp('cl_feats')) as $li): ?><li><?= icon('check') ?><?= e($li) ?></li><?php endforeach; ?>
      </ul>
      <a class="btn btn-purple" href="<?= e(wa_link(hp('cl_wa'))) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(hp('cl_btn')) ?></a>
    </div>
    <div class="gallery">
      <?php foreach (array_slice($photos, 0, $limit) as $p): ?>
      <div class="media"><img src="<?= e(media($p->raw('image'))) ?>"<?= edimg($p->owner(), 'image') ?> alt="<?= e($p->get('alt')) ?>" loading="lazy"></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
