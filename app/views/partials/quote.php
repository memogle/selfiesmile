<!-- 11. FINAL CTA: WHATSAPP -->
<section class="quote on-dark" id="quote">
  <div class="container">
    <div class="quote-grid">
      <div class="quote-form">
        <div class="head left">
          <span class="pre"><?= e(hp('q_pre')) ?></span>
          <h2><?= e(hp('q_title')) ?></h2>
          <p><?= e(hp('q_text')) ?></p>
        </div>
        <div class="quick">
          <a class="btn btn-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><svg class="ico"><use href="#i-chat"/></svg><?= e(hp('q_wa')) ?> <?= e(s('phone_display')) ?></a>
          <a class="btn btn-ghost" href="<?= e(tel_link()) ?>"><svg class="ico"><use href="#i-phone"/></svg><?= e(t('lbl_call')) ?></a>
        </div>
      </div>
    </div>
  </div>
  <div class="media dark"><img src="<?= e(media(hp('q_img'))) ?>"<?= edimg('page:home', 'q_img') ?> alt="Smiling patient at Selfie Smile" loading="lazy" style="object-position:50% 25%"></div>
</section>
