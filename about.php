<?php require __DIR__ . '/includes/config.php'; ppxi_head('About Us'); ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<!-- ============ PAGE HERO ============ -->
<section class="page-hero">
  <div class="page-hero__bg"><img src="assets/img/facility.webp" alt=""></div>
  <div class="container reveal">
    <span class="eyebrow" data-i18n="about.eyebrow">Our Story</span>
    <h1 style="margin-top:14px" data-i18n="about.title">About the Academy</h1>
    <p class="crumbs"><a href="index.php" data-i18n="nav.home">Home</a> &nbsp;/&nbsp; <span data-i18n="nav.about">About</span></p>
  </div>
</section>

<!-- ============ STORY SPLIT ============ -->
<section class="section">
  <div class="container">
    <div class="split">
      <div class="reveal">
        <span class="eyebrow" data-i18n="about.eyebrow">Our Story</span>
        <h2 style="margin:14px 0 18px" data-i18n="about.h2">Developing the Whole Player</h2>
        <p class="lead" data-i18n="about.p1">PowerPlay XI was founded on a simple conviction: that football, taught well, shapes better people.</p>
        <p class="lead" style="margin-top:16px" data-i18n="about.p2">We coach boys and girls aged 6 to 19 across the seven Emirates, blending international methodology with genuine care for each child.</p>
      </div>
      <div class="split__media reveal" data-delay="1">
        <img src="assets/img/training.webp" alt="PowerPlay XI player in training">
        <div class="badge"><span data-count="6" data-suffix="–19">6</span><small data-i18n="nav.about">AGES WE COACH</small></div>
      </div>
    </div>
  </div>
</section>

<!-- ============ MISSION / VISION / VALUES ============ -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="grid cards">
      <article class="card reveal">
        <div class="card__icon">🎯</div>
        <h3 data-i18n="about.mission.t">Our Mission</h3>
        <p data-i18n="about.mission.d"></p>
      </article>
      <article class="card reveal" data-delay="1">
        <div class="card__icon">🌟</div>
        <h3 data-i18n="about.vision.t">Our Vision</h3>
        <p data-i18n="about.vision.d"></p>
      </article>
      <article class="card reveal" data-delay="2">
        <div class="card__icon">🤝</div>
        <h3 data-i18n="about.values.t">Our Values</h3>
        <p data-i18n="about.values.d"></p>
      </article>
    </div>
  </div>
</section>

<!-- ============ STATS ============ -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="stats">
      <div class="stat reveal"><div class="stat__num" data-count="850" data-suffix="+">0</div><div class="stat__label" data-i18n="stat.players">Players Developed</div></div>
      <div class="stat reveal" data-delay="1"><div class="stat__num" data-count="24" data-suffix="+">0</div><div class="stat__label" data-i18n="stat.coaches">Pro Coaches</div></div>
      <div class="stat reveal" data-delay="2"><div class="stat__num" data-count="7">0</div><div class="stat__label" data-i18n="stat.centers">Emirates Centres</div></div>
      <div class="stat reveal" data-delay="3"><div class="stat__num" data-count="10" data-suffix="+">0</div><div class="stat__label" data-i18n="stat.years">Years of Expertise</div></div>
    </div>
  </div>
</section>

<!-- ============ WHY US ============ -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow" data-i18n="about.why.eyebrow">Why PowerPlay XI</span>
      <h2 style="margin-top:14px" data-i18n="about.why.h2">A Standard You Can Feel</h2>
    </div>
    <div class="grid cards" style="grid-template-columns:repeat(4,1fr)">
      <?php
        $why = [
          ['🎓','about.why1.t','about.why1.d'],
          ['🧭','about.why2.t','about.why2.d'],
          ['⚙️','about.why3.t','about.why3.d'],
          ['⚔️','about.why4.t','about.why4.d'],
        ];
        foreach ($why as $i => $w): ?>
        <article class="card reveal" data-delay="<?= $i ?>">
          <div class="card__icon"><?= $w[0] ?></div>
          <h3 data-i18n="<?= $w[1] ?>"></h3>
          <p data-i18n="<?= $w[2] ?>"></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- ============ CTA BAND ============ -->
<section class="cta-band">
  <div class="container reveal">
    <h2 data-i18n="cta.band.h2">Your Child’s Football Journey Starts Here</h2>
    <p class="lead" style="margin:16px auto 30px" data-i18n="cta.band.p">Reserve a 3-day trial and experience the PowerPlay XI difference first-hand.</p>
    <a class="btn btn--gold" href="contact.php" data-ball><span data-i18n="cta.book">Book a Trial</span><img class="ball" src="assets/img/ball.svg" alt=""></a>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
