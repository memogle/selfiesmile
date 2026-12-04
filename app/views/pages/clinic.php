<?php
include APP . '/views/partials/page_head.php';
$limit = 5;
include APP . '/views/partials/clinic.php';
$photos = array_slice(Content::items('clinic_photos'), 5);
if ($photos): ?>
<section class="sec clinic-more">
  <div class="container"><div class="photo-grid">
    <?php foreach ($photos as $p): ?><div class="media"><img src="<?= e(media($p->raw('image'))) ?>"<?= edimg($p->owner(), 'image') ?> alt="<?= e($p->get('alt')) ?>" loading="lazy"></div><?php endforeach; ?>
  </div></div>
</section>
<?php endif;
include APP . '/views/partials/videos.php';
include APP . '/views/partials/quote.php';
