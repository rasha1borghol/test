<?php require __DIR__ . '/includes/config.php'; ppxi_head('Coaches'); ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="page-hero">
  <div class="page-hero__bg"><img src="assets/img/training.webp" alt=""></div>
  <div class="container reveal">
    <span class="eyebrow" data-i18n="coaches.eyebrow">The People Behind the Progress</span>
    <h1 style="margin-top:14px" data-i18n="coaches.title">Our Coaches</h1>
    <p class="crumbs"><a href="index.php" data-i18n="nav.home">Home</a> &nbsp;/&nbsp; <span data-i18n="nav.coaches">Coaches</span></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow" data-i18n="coaches.eyebrow">The People Behind the Progress</span>
      <h2 style="margin:14px 0" data-i18n="coaches.h2">World-Class Coaching Staff</h2>
      <p class="lead" style="margin-inline:auto" data-i18n="coaches.sub">Internationally experienced, professionally certified, and personally invested in every player.</p>
    </div>

    <div class="grid cards">
      <?php
        // Placeholder staff — names invented for the concept demo.
        $coaches = [
          ['Daniel Bourne','coach.role.head','DB','AFC Pro','UAE · AUS'],
          ['Marco Ferraro','coach.role.tech','MF','UEFA A','Italy'],
          ['James O’Connor','coach.role.youth','JO','Youth Cert.','Australia'],
          ['Hassan Al-Rashed','coach.role.keeper','HA','GK Level 2','UAE'],
          ['Liam Carter','coach.role.fitness','LC','S&C Cert.','UK'],
          ['Sara Nasser','coach.role.women','SN','AFC B','UAE'],
        ];
        foreach ($coaches as $i => $c): ?>
        <article class="coach reveal" data-delay="<?= $i % 3 ?>">
          <div class="coach__img" style="aspect-ratio:3/4;display:grid;place-items:center;background:radial-gradient(circle at 50% 30%, var(--pitch-3), var(--ink));">
            <span style="font-family:var(--display);font-size:4.4rem;color:var(--gold);opacity:.92;letter-spacing:2px;"><?= $c[2] ?></span>
          </div>
          <div class="coach__body">
            <h3><?= $c[0] ?></h3>
            <div class="coach__role" data-i18n="<?= $c[1] ?>"></div>
            <div class="coach__tags">
              <span class="tag"><?= $c[3] ?></span>
              <span class="tag"><?= $c[4] ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <!-- Hiring card -->
    <div class="card reveal" style="margin-top:28px;text-align:center;background:linear-gradient(135deg,var(--pitch-3),var(--ink));border-color:rgba(244,169,31,.3)">
      <div class="card__icon" style="margin-inline:auto">📣</div>
      <h3 data-i18n="coaches.join.t">We’re Hiring</h3>
      <p style="max-width:52ch;margin:10px auto 22px" data-i18n="coaches.join.d">We’re recruiting passionate Head and Youth Football Coaches. Build the next generation with us.</p>
      <a class="btn btn--gold" href="contact.php" data-ball data-i18n="cta.send">Send Enquiry</a>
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
