<?php
/** @var string $view @var string $owner @var string $path @var string $nav */
$lang = Content::$lang;
$isItem = str_starts_with($owner, 'item:');
$seoTitle = Content::get($owner, 'seo_title');
if ($seoTitle === '' && $isItem) {
    $seoTitle = Content::get($owner, 'title') . ' | Selfie Smile Dental Clinic Kuşadası';
}
if ($seoTitle === '') {
    $seoTitle = Content::get('page:home', 'seo_title');
}
$seoDesc = Content::get($owner, 'seo_desc') ?: Content::get('page:home', 'seo_desc');
$body = render($view, get_defined_vars());
$logo = asset('assets/img/logo.png');
$chev = '<span class="m-chev"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg></span>';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $scheme . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
?><!doctype html>
<html lang="<?= e($lang) ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title><?= e($seoTitle) ?></title>
<meta name="description" content="<?= e($seoDesc) ?>">
<?php foreach (LANGS as $l): ?>
<link rel="alternate" hreflang="<?= $l ?>" href="<?= e($host . url($path, $l)) ?>">
<?php endforeach; ?>
<link rel="alternate" hreflang="x-default" href="<?= e($host . url($path, 'en')) ?>">
<link rel="icon" href="<?= e(media('assets/img/favicon.png')) ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400..800;1,9..40,400&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(asset('assets/css/site.css')) ?>">
<link rel="stylesheet" href="<?= e(asset('assets/css/pages.css')) ?>">
</head>
<body>
<?php include APP . '/views/partials/sprite.php'; ?>

<div class="topbar">
  <div class="container">
    <div class="info">
      <span class="addr"><?= icon('pin') ?><?= e(t('topbar_addr')) ?></span>
      <a href="<?= e(tel_link()) ?>"><?= icon('phone') ?><?= e(s('phone_display')) ?></a>
    </div>
    <div class="langs" role="group" aria-label="Language">
      <?php foreach (LANGS as $l): ?><a href="<?= e(url($path, $l)) ?>" lang="<?= $l ?>" hreflang="<?= $l ?>" aria-current="<?= $l === $lang ? 'true' : 'false' ?>"><?= strtoupper($l) ?></a><?php endforeach; ?>
    </div>
  </div>
</div>

<header class="header" id="hdr">
  <div class="container">
    <a class="logo" href="<?= e(url()) ?>" aria-label="Selfie Smile Dental Clinic"><img src="<?= e($logo) ?>" alt="Selfie Smile Dental Clinic"></a>
    <nav class="nav" aria-label="Main">
      <a href="<?= e(url()) ?>"><?= e(t('nav_home')) ?></a>
      <div class="dd"><button class="dd-btn" type="button" aria-expanded="false" aria-haspopup="true"><?= e(t('nav_about')) ?><svg class="ico" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></button><div class="dd-menu"><a href="<?= e(url('about')) ?>"><?= e(t('nav_who')) ?></a><a href="<?= e(url('about/team')) ?>"><?= e(t('nav_team')) ?></a><a href="<?= e(url('about/clinic')) ?>"><?= e(t('nav_clinic')) ?></a></div></div>
      <a href="<?= e(url('treatments')) ?>"><?= e(t('nav_treatments')) ?></a>
      <a href="<?= e(url('packages')) ?>"><?= e(t('nav_packages')) ?></a>
      <a href="<?= e(url('contact')) ?>"><?= e(t('nav_contact')) ?></a>
    </nav>
    <a class="btn btn-pink" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><?= wa_icon() ?><?= e(t('header_btn')) ?></a>
    <button class="burger" id="burger" aria-label="Open menu" aria-expanded="false"><svg class="ico"><use href="#i-menu"/></svg></button>
  </div>
</header>

<div class="drawer" id="drawer" aria-hidden="true">
  <div class="drawer-panel" role="dialog" aria-label="Menu">
    <div class="m-head">
      <img src="<?= e($logo) ?>" alt="Selfie Smile Dental Clinic" class="m-logo">
      <button class="drawer-close" id="drawerClose" aria-label="Close menu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg></button>
    </div>
    <nav class="m-nav" aria-label="Menu">
      <a class="m-row" href="<?= e(url()) ?>"><span class="m-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 11 12 4l9 7"/><path d="M5 10v10h5v-6h4v6h5V10"/></svg></span><span class="m-tx"><?= e(t('nav_home')) ?></span><?= $chev ?></a>
      <div class="m-group">
        <p class="m-glabel"><?= e(t('nav_about')) ?></p>
        <a class="m-sub" href="<?= e(url('about')) ?>"><span class="m-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span><span class="m-tx"><?= e(t('nav_who')) ?></span><?= $chev ?></a><a class="m-sub" href="<?= e(url('about/team')) ?>"><span class="m-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0"/><circle cx="17" cy="9" r="2.6"/><path d="M16 14.2a5 5 0 0 1 5.5 5"/></svg></span><span class="m-tx"><?= e(t('nav_team')) ?></span><?= $chev ?></a><a class="m-sub" href="<?= e(url('about/clinic')) ?>"><span class="m-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 21V7l8-4 8 4v14"/><path d="M10 21v-5h4v5M12 8v4M10 10h4"/></svg></span><span class="m-tx"><?= e(t('nav_clinic')) ?></span><?= $chev ?></a>
      </div>
      <a class="m-row" href="<?= e(url('treatments')) ?>"><span class="m-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 3c-2.5 0-4 2-4 4.5 0 3 1.5 4.5 2 7.5.4 2.8 1 6 2.6 6 1.5 0 1.6-3.2 2.4-5 .4-1 1.6-1 2 0 .8 1.8.9 5 2.4 5 1.6 0 2.2-3.2 2.6-6 .5-3 2-4.5 2-7.5C21 5 19.5 3 17 3c-2 0-3 1-5 1S9 3 7 3Z"/></svg></span><span class="m-tx"><?= e(t('nav_treatments')) ?></span><?= $chev ?></a><a class="m-row" href="<?= e(url('packages')) ?>"><span class="m-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 12V4h8l10 10-8 8z"/><circle cx="7.5" cy="8.5" r="1.5"/></svg></span><span class="m-tx"><?= e(t('nav_packages')) ?></span><?= $chev ?></a><a class="m-row" href="<?= e(url('contact')) ?>"><span class="m-ic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-5.5-7-11a7 7 0 0 1 14 0c0 5.5-7 11-7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg></span><span class="m-tx"><?= e(t('nav_contact')) ?></span><?= $chev ?></a>
    </nav>
    <div class="m-lang" role="group" aria-label="Language"><?php foreach (LANGS as $l): ?><a href="<?= e(url($path, $l)) ?>" lang="<?= $l ?>" hreflang="<?= $l ?>" aria-current="<?= $l === $lang ? 'true' : 'false' ?>"><?= e(LANG_NAMES[$l]) ?></a><?php endforeach; ?></div>
    <div class="m-cta">
      <p class="m-cta-t"><?= e(t('m_cta_title')) ?></p>
      <p class="m-cta-s"><?= e(t('m_cta_sub')) ?></p>
      <a class="m-cta-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><span class="m-wa-ic"><?= wa_icon() ?></span><?= e(t('m_cta_btn')) ?></a>
      <a class="m-cta-call" href="<?= e(tel_link()) ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><?= e(s('phone_display')) ?></a>
    </div>
  </div>
</div>

<main id="top">
<?= $body ?>
</main>

<footer class="footer" id="contact">
  <div class="container">
    <div class="f-grid">
      <div>
        <a class="logo" href="<?= e(url()) ?>"><img src="<?= e(asset('assets/img/logo-white.png')) ?>" alt="Selfie Smile Dental Clinic"></a>
        <p><?= e(t('footer_about')) ?></p>
        <div class="socials">
          <?php foreach (['instagram' => ['Instagram', 'ig'], 'facebook' => ['Facebook', 'fb'], 'youtube' => ['YouTube', 'yt']] as $k => [$label, $ic]): ?>
          <a href="<?= e(s($k) ?: '#') ?>" aria-label="<?= $label ?>"<?= s($k) ? ' target="_blank" rel="noopener"' : '' ?>><?= icon($ic) ?></a>
          <?php endforeach; ?>
        </div>
        <div class="accr"><span><?= e(t('footer_authorized')) ?></span><img src="<?= e(media('assets/img/heart-of-health.svg')) ?>" alt="Health Türkiye, Heart of Health" width="160" height="90" loading="lazy"></div>
      </div>
      <div><h4><?= e(t('footer_h_treatments')) ?></h4><ul>
        <?php foreach (array_slice(Content::items('treatments'), 0, 3) as $it): ?><li><a href="<?= e(url('treatments/' . $it->raw('slug'))) ?>"><?= e($it->get('title')) ?></a></li><?php endforeach; ?>
        <li><a href="<?= e(url('#videos')) ?>"><?= e(t('footer_videos')) ?></a></li><li><a href="<?= e(url('packages')) ?>"><?= e(t('nav_packages')) ?></a></li></ul></div>
      <div><h4><?= e(t('footer_h_clinic')) ?></h4><ul>
        <li><a href="<?= e(url('about/team')) ?>"><?= e(t('nav_team')) ?></a></li><li><a href="<?= e(url('about/clinic')) ?>"><?= e(t('nav_clinic')) ?></a></li><li><a href="<?= e(url('#process')) ?>"><?= e(t('footer_process')) ?></a></li><li><a href="<?= e(url('#reviews')) ?>"><?= e(t('footer_reviews')) ?></a></li><li><a href="<?= e(url('contact')) ?>"><?= e(t('footer_quote')) ?></a></li></ul></div>
      <div><h4><?= e(t('footer_h_contact')) ?></h4>
        <ul class="contact">
          <li><?= icon('phone') ?><a href="<?= e(tel_link()) ?>"><?= e(s('phone_display')) ?></a></li>
          <li><?= icon('mail') ?><a href="mailto:<?= e(s('email')) ?>"><?= e(s('email')) ?></a></li>
          <li><?= icon('pin') ?><span><?= e(t('footer_address')) ?></span></li><li><?= icon('clock') ?><span><?= e(t('footer_hours')) ?></span></li>
        </ul>
      </div>
    </div>
    <div class="f-bottom">
      <span><?= e(t('footer_copy')) ?></span>
      <div><a href="#"><?= e(t('footer_privacy')) ?></a><a href="#"><?= e(t('footer_cookie')) ?></a><a href="#"><?= e(t('footer_disclaimer')) ?></a></div>
    </div>
  </div>
</footer>

<a class="wa-float" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
  <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2Zm4.5 12.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.3-.4.2-.4.7-1.3.1-.2 0-.3 0-.4l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5c-.2 0-.4.1-.7.3-.2.3-.9.9-.9 2.2s.9 2.5 1 2.7c.1.2 1.8 2.8 4.4 3.9 1.6.7 2.3.8 3.1.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.1-.3-.2-.5-.3Z"/></svg>
</a>

<div class="m-bar" role="region" aria-label="Contact us">
  <a class="m-wa" href="<?= e(wa_link()) ?>" target="_blank" rel="noopener"><span class="m-wa-ic"><?= wa_icon() ?></span><span class="m-wa-tx"><b><?= e(t('mbar_wa')) ?></b><small><?= e(t('mbar_wa_sub')) ?></small></span></a>
  <a class="m-call" href="<?= e(tel_link()) ?>" aria-label="Call the clinic"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><span><?= e(t('mbar_call')) ?></span></a>
</div>

<script src="<?= e(asset('assets/js/site.js')) ?>"></script>
</body>
</html>
