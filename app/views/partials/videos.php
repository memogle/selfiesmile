<?php $vids = Content::items('videos'); if (!$vids) return; ?>
<!-- 4. PATIENT VIDEOS (dark) -->
<section class="sec videos on-dark" id="videos">
  <div class="container">
    <div class="head"><span class="pre"><?= e(hp('v_pre')) ?></span><h2><?= e(hp('v_title')) ?></h2><p><?= e(hp('v_intro')) ?></p></div>
  </div>
  <div class="vflow" id="vflow" tabindex="0" role="region" aria-roledescription="carousel" aria-label="Patient videos"><?php foreach ($vids as $i => $v): ?><article class="vcard" data-i="<?= $i ?>" data-name="<?= e($v->get('name')) ?>" data-country="<?= e($v->get('country')) ?>" data-cat="<?= e($v->get('category')) ?>" data-q="<?= e($v->get('quote')) ?>" data-src="<?= e(media($v->raw('video'))) ?>" data-poster="<?= e(media($v->raw('poster'))) ?>"><div class="ph"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="m10 8.5 5 3.5-5 3.5z"/></svg>Video 9:16</div><div class="ov"><q><?= e($v->get('quote')) ?></q><i></i><small><?= e($v->get('name')) ?><em><?= e($v->get('category')) ?></em></small></div><button class="vmute" type="button" aria-label="Sound on or off"><svg viewBox="0 0 24 24"><path d="M11 5 6 9H3v6h3l5 4z"/><path class="x" d="m22 9-6 6M16 9l6 6"/><path class="w" d="M15.5 8.5a5 5 0 0 1 0 7M18.5 5.5a9 9 0 0 1 0 13" style="display:none"/></svg></button></article><?php endforeach; ?></div>
  <div class="container"><div class="vinfo">
    <div><h3 id="vName"></h3><p id="vSub"></p></div>
    <div class="vnav"><span class="vcount" id="vCount"></span><button id="vPrev" aria-label="Previous video"><svg class="ico"><use href="#i-left"/></svg></button><button id="vNext" aria-label="Next video"><svg class="ico"><use href="#i-right"/></svg></button></div>
  </div></div>
</section>
