<?php /** @var Item $it */ $feat = $it->raw('featured') === '1'; ?>
<article class="pk<?= $feat ? ' featured' : '' ?>">
  <?php if ($feat && $it->get('flag')): ?><span class="flag"><?= e($it->get('flag')) ?></span><?php endif; ?>
  <div class="badge"><?= icon($it->raw('icon') ?: 'tooth') ?></div>
  <h3><a href="<?= e(url('packages/' . $it->raw('slug'))) ?>"><?= e($it->get('title')) ?></a></h3>
  <p class="sub"><?= e($it->get('sub')) ?></p>
  <div class="price"><b><?= e($it->shown('price')) ?></b><small><?= e(t('lbl_all_inclusive')) ?></small></div>
  <ul>
    <?php foreach ($it->lines('features') as $li): ?><li><?= icon('check') ?><?= e($li) ?></li><?php endforeach; ?>
  </ul>
  <a class="btn <?= $feat ? 'btn-pink' : 'btn-outline' ?>" href="<?= e(wa_for($it->get('title'))) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(t('btn_ask')) ?></a>
  <a class="pk-more" href="<?= e(url('packages/' . $it->raw('slug'))) ?>"><?= e(t('btn_details')) ?><?= icon('arrow') ?></a>
</article>
