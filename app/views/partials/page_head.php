<?php /** @var string $owner */ $pg = fn($k) => Content::get($owner, $k); ?>
<section class="page-head">
  <div class="container">
    <div class="head"><?php if ($pg('pre') !== ''): ?><span class="pre"><?= e($pg('pre')) ?></span><?php endif; ?><h1><?= e($pg('title')) ?></h1><?php if ($pg('intro') !== ''): ?><p><?= e($pg('intro')) ?></p><?php endif; ?></div>
  </div>
</section>
