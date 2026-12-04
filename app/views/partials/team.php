<?php
$fd = fn($k) => Content::get('founder', $k);
$members = Content::items('team');
$withHead = $withHead ?? true;
?>
<!-- 8. TEAM & CLINIC -->
<section class="sec" id="team">
  <div class="container">
    <?php if ($withHead): ?>
    <div class="head"><span class="pre"><?= e(hp('team_pre')) ?></span><h2><?= e(hp('team_title')) ?></h2><p><?= e(hp('team_intro')) ?></p></div>
    <?php endif; ?>
    <div class="founder">
      <div class="founder-img"><img src="<?= e(media($fd('photo'))) ?>"<?= edimg('founder', 'photo') ?> alt="<?= e($fd('name') . ', ' . $fd('pre')) ?>" width="720" height="894" loading="lazy"></div>
      <div class="founder-txt">
        <span class="pre"><?= e($fd('pre')) ?></span>
        <h3><?= e($fd('name')) ?></h3>
        <p class="q"><?= e($fd('role')) ?></p>
        <?= paras($fd('bio')) ?>
      </div>
    </div>
    <div class="team-grid" id="our-team" data-dots><?php foreach ($members as $m): ?><article class="member<?= $m->raw('mobile_only') === '1' ? ' only-m' : '' ?>"><div class="media"><img src="<?= e(media($m->raw('photo'))) ?>"<?= edimg($m->owner(), 'photo') ?> alt="<?= e($m->get('name') . ', ' . $m->get('role')) ?>" loading="lazy" style="object-position:50% 18%"></div><div class="member-body"><h3><?= e($m->get('name')) ?></h3><p class="role"><?= e($m->get('role')) ?></p></div></article><?php endforeach; ?></div>
  </div>
</section>
