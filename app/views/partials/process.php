<?php $steps = Content::items('steps'); ?>
<!-- 7. PROCESS -->
<section class="sec process on-dark" id="process">
  <div class="container">
    <div class="head"><span class="pre"><?= e(hp('pr_pre')) ?></span><h2><?= e(hp('pr_title')) ?></h2><p><?= e(hp('pr_intro')) ?></p></div>
    <ol class="steps" data-dots>
      <?php foreach ($steps as $i => $st): ?>
      <li class="step"><span class="n"><?= $i + 1 ?></span><span class="when"><?= e($st->get('when')) ?></span><?= icon($st->raw('icon') ?: 'check') ?><h3><?= e($st->get('title')) ?></h3><p><?= e($st->get('text')) ?></p></li>
      <?php endforeach; ?>
    </ol>
    <div class="center-cta"><a class="btn btn-pink" href="<?= e(wa_link(hp('pr_wa'))) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(hp('pr_btn')) ?></a></div>
  </div>
</section>
