<?php include APP . '/views/partials/page_head.php'; ?>
<section class="sec sec-tight" id="treatments">
  <div class="container">
    <div class="tr-grid tr3 tr-all" data-dots>
      <?php foreach (Content::items('treatments') as $it) include APP . '/views/partials/treatment_card.php'; ?>
    </div>
  </div>
</section>
<?php
include APP . '/views/partials/process.php';
include APP . '/views/partials/quote.php';
