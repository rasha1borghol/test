<?php
/** Shared chrome: loader, pitch background, demo banner, top bar, header nav.
 *  Expects $NAV and $CURRENT from config.php (already included by the page). */
?>
<!-- Pitch-texture background -->
<div class="pitch-bg" aria-hidden="true"></div>

<!-- Football-themed loading screen -->
<div class="loader" id="loader">
  <div class="loader__inner">
    <img class="loader__ball" src="assets/img/ball.svg" alt="">
    <div class="loader__bar"><span></span></div>
    <div class="loader__txt" data-i18n="loader.txt">Warming Up</div>
  </div>
</div>

<!-- Top utility bar -->
<div class="topbar">
  <div class="container">
    <span data-i18n="top.enroll">Now enrolling · Ages 6–19</span>
    <div class="topbar__contact">
      <a href="mailto:info@powerplayxi.com" data-i18n="top.email">info@powerplayxi.com</a>
      <span data-i18n="top.hours">Mon–Sat · 7:00 AM – 8:00 PM</span>
    </div>
  </div>
</div>

<!-- Header / primary navigation -->
<header class="header">
  <div class="container">
    <nav class="nav" aria-label="Primary">
      <a class="brand" href="index.php">
        <img src="assets/img/logo.webp" alt="PowerPlay XI crest">
        <span class="brand__name">PowerPlay XI<small>Football Academy</small></span>
      </a>

      <ul class="nav__links" id="navLinks">
        <?php foreach ($NAV as $item):
          $active = ($CURRENT === $item['file']) ? ' active' : ''; ?>
          <li>
            <a class="nav__link<?= $active ?>" href="<?= $item['file'] ?>" data-i18n="<?= $item['key'] ?>"><?= $item['en'] ?></a>
          </li>
        <?php endforeach; ?>
      </ul>

      <div class="nav__tools">
        <div class="lang" role="group" aria-label="Language">
          <button data-lang="en" class="active">EN</button>
          <button data-lang="ar">ع</button>
        </div>
        <button class="burger" id="burger" aria-label="Menu" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>
      </div>
    </nav>
  </div>
</header>
