<?php /** @var Item $it */ $img = $it->raw('image'); ?>
<a class="tr" href="<?= e(url('treatments/' . $it->raw('slug'))) ?>">
  <div class="media"><?php if ($img): ?><img src="<?= e(media($img)) ?>"<?= edimg($it->owner(), 'image') ?> alt="<?= e($it->get('image_alt')) ?>" loading="lazy"><?php else: ?><span class="tr-ph"><?= icon('tooth') ?></span><?php endif; ?></div>
  <div class="tr-body"><?php if ($it->get('from')): ?><span class="from"><?= e($it->get('from')) ?></span><?php endif; ?><h3><?= e($it->get('title')) ?></h3><p><?= e($it->get('card_text')) ?></p><div class="tr-foot"><?php if ($it->get('days')): ?><span class="days"><?= icon('clock') ?><?= e($it->get('days')) ?></span><?php endif; ?><span class="tr-link"><?= e(t('btn_details')) ?><?= icon('arrow') ?></span></div></div>
</a>
