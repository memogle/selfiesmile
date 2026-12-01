<?php include APP . '/views/partials/page_head.php'; ?>
<?php if (Content::get($owner, 'body') !== ''): ?>
<section class="sec page-text">
  <div class="container narrow"><?= paras(Content::get($owner, 'body')) ?></div>
</section>
<?php endif; ?>
<?php
$withHead = false;
include APP . '/views/partials/team.php';
include APP . '/views/partials/process.php';
include APP . '/views/partials/reviews.php';
include APP . '/views/partials/quote.php';
