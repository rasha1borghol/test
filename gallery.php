<?php require __DIR__ . '/includes/config.php'; ppxi_head('Gallery'); ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="page-hero">
  <div class="page-hero__bg"><img src="assets/img/youth.webp" alt=""></div>
  <div class="container reveal">
    <span class="eyebrow" data-i18n="gallery.eyebrow">Inside the Academy</span>
    <h1 style="margin-top:14px" data-i18n="gallery.title">Gallery</h1>
    <p class="crumbs"><a href="index.php" data-i18n="nav.home">Home</a> &nbsp;/&nbsp; <span data-i18n="nav.gallery">Gallery</span></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow" data-i18n="gallery.eyebrow">Inside the Academy</span>
      <h2 style="margin:14px 0" data-i18n="gallery.h2">Moments That Make Us</h2>
      <p class="lead" style="margin-inline:auto" data-i18n="gallery.sub">Training sessions, match days and the everyday grind that builds champions.</p>
    </div>

    <div class="gallery reveal">
      <?php
        // Reuse the reference photos in a varied editorial layout.
        $items = [
          ['youth.webp',    'wide', 'gallery.cap1'],
          ['founder.webp',  'tall', 'gallery.cap3'],
          ['facility.webp', '',     'gallery.cap2'],
          ['training.webp', 'tall', 'gallery.cap4'],
          ['facility.webp', '',     'gallery.cap5'],
          ['youth.webp',    '',     'gallery.cap6'],
          ['training.webp', 'wide', 'gallery.cap7'],
          ['youth.webp',    '',     'gallery.cap8'],
        ];
        // captions resolved client-side via i18n; fill data-cap default English
        $capsEn = ['Match Day','Technical Session','Youth Training','On the Pitch','Team Spirit','Skill Work','Conditioning','Future Stars'];
        foreach ($items as $i => $it): ?>
        <figure class="gallery__item <?= $it[1] ?>" data-cap="<?= $capsEn[$i] ?>" data-i18n-cap="<?= $it[2] ?>">
          <img src="assets/img/<?= $it[0] ?>" alt="PowerPlay XI gallery image" loading="lazy">
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="container reveal">
    <h2 data-i18n="cta.band.h2">Your Child’s Football Journey Starts Here</h2>
    <p class="lead" style="margin:16px auto 30px" data-i18n="cta.band.p">Reserve a 3-day trial and experience the PowerPlay XI difference first-hand.</p>
    <a class="btn btn--gold" href="contact.php" data-ball><span data-i18n="cta.book">Book a Trial</span><img class="ball" src="assets/img/ball.svg" alt=""></a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
