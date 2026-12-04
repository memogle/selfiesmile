<?php
$all = Content::items('treatments');
$cards = array_values(array_filter($all, fn($it) => $it->raw('home_mode') === 'card'));
$chips = array_values(array_filter($all, fn($it) => $it->raw('home_mode') === 'chip'));
?>
<!-- 3. TREATMENTS -->
<section class="sec" id="treatments">
  <div class="container">
    <div class="head"><span class="pre"><?= e(hp('tr_pre')) ?></span><h2><?= e(hp('tr_title')) ?></h2><p><?= e(hp('tr_intro')) ?></p></div>
    <div class="tr-grid tr3" data-dots>
      <?php foreach ($cards as $it) include __DIR__ . '/treatment_card.php'; ?>
    </div>
    <?php if ($chips): ?>
    <div class="tr-more"><span><?= e(t('lbl_also')) ?></span><?php foreach ($chips as $it): ?><a href="<?= e(url('treatments/' . $it->raw('slug'))) ?>"><?= e($it->get('title')) ?></a><?php endforeach; ?></div>
    <?php endif; ?>
  </div>
</section>
