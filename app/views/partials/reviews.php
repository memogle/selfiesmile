<?php $revs = Content::items('reviews'); if (!$revs) return; ?>
<!-- 9. REVIEWS -->
<section class="sec" id="reviews">
  <div class="container">
    <div class="rv-top">
      <div class="head left"><span class="pre"><?= e(hp('rv_pre')) ?></span><h2><?= e(hp('rv_title')) ?></h2></div>
      <div class="gbadge"><b><?= e(s('google_rating')) ?></b><div><span class="stars" aria-label="5 stars">★★★★★</span><small><?= e(t('lbl_google_based')) ?></small></div></div>
    </div>
    <div class="rv-track" id="rvTrack" data-dots>
      <?php foreach ($revs as $r): $name = $r->get('name'); ?>
      <article class="rv"><div class="who"><span class="av"><?= e(mb_strtoupper(mb_substr(plain($name), 0, 1))) ?></span><div><b><?= e($name) ?></b><small><?= e($r->get('country')) ?></small></div></div><span class="stars">★★★★★</span><p><?= e($r->get('text')) ?></p><span class="src"><?= e(t('lbl_google_review')) ?></span></article>
      <?php endforeach; ?>
    </div>
    <div class="rv-nav">
      <button id="rvPrev" aria-label="Previous reviews"><svg class="ico"><use href="#i-left"/></svg></button>
      <button id="rvNext" aria-label="Next reviews"><svg class="ico"><use href="#i-right"/></svg></button>
    </div>
  </div>
</section>
