<?php $slides = Content::items('hero_slides'); $g = google_vars(); ?>
<!-- 1. HERO -->
<section class="hero">
  <div class="container hero-grid">
    <div class="txt">
      <span class="kicker"><span class="stars">★★★★★</span><?= e(fill(hp('hero_kicker'), $g)) ?></span>
      <h1><span class="light"><?= e(hp('hero_light')) ?></span><?= e(hp('hero_main')) ?></h1>
      <p class="lead"><?= e(hp('hero_lead')) ?></p>
      <div class="hero-stats">
        <?php for ($i = 1; $i <= 3; $i++): if (hp("stat{$i}_num") === '') continue; ?>
        <div><b><?= e(hp("stat{$i}_num")) ?></b><span><?= e(hp("stat{$i}_label")) ?></span></div>
        <?php endfor; ?>
      </div>
      <div class="ctas">
        <a class="btn btn-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(hp('hero_btn')) ?></a>
        <a class="btn btn-ghost" href="<?= e(url('packages')) ?>"><?= e(hp('hero_btn2')) ?></a>
      </div>
    </div>
    <div class="hero-gal">
      <div class="frame" id="heroFrame">
        <?php foreach ($slides as $i => $sl): ?>
        <img<?= $i === 0 ? ' class="on"' : '' ?> src="<?= e(media($sl->raw('image'))) ?>"<?= edimg($sl->owner(), 'image') ?> alt="<?= e($sl->get('alt')) ?>" width="900" height="1125"<?= $i ? ' loading="lazy"' : '' ?>>
        <?php endforeach; ?>
        <?php if (count($slides) > 1): ?>
        <div class="gal-ctrl">
          <button id="prev" aria-label="Previous photo"><svg class="ico"><use href="#i-left"/></svg></button>
          <div class="dots" id="dots"><?php foreach ($slides as $i => $sl): ?><button aria-label="Photo <?= $i + 1 ?>"<?= $i === 0 ? ' aria-current="true"' : '' ?>></button><?php endforeach; ?></div>
          <button id="next" aria-label="Next photo"><svg class="ico"><use href="#i-right"/></svg></button>
        </div>
        <?php endif; ?>
      </div>
      <div class="hero-float"><img src="<?= e(media('assets/img/google.png')) ?>" alt="Google" width="40" height="40"><div><div class="gf-top"><b><?= e(s('google_rating')) ?></b><span class="gf-stars" aria-label="5 out of 5 stars">★★★★★</span></div><small><?= e(fill(hp('hero_google_note'), $g)) ?></small></div></div>
    </div>
  </div>
</section>
<!-- 2. EXPERIENCE A DENTAL HOLIDAY -->
<div class="holiday">
  <div class="container">
    <div class="holiday-box">
      <div class="holiday-title"><b><?= e(hp('hol_title')) ?></b><span><?= e(hp('hol_sub')) ?></span></div>
      <div class="holiday-items">
        <?php foreach (['plane', 'globe', 'hotel', 'tooth'] as $i => $ic): ?>
        <div><?= icon($ic) ?><?= e(hp('hol_' . ($i + 1))) ?></div>
        <?php endforeach; ?>
      </div>
      <div class="holiday-cta"><a class="btn btn-purple" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(hp('hol_btn')) ?></a></div>
    </div>
  </div>
</div>
