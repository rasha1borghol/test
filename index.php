<?php require __DIR__ . '/includes/config.php'; ppxi_head('Home'); ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<!-- ============ HERO ============ -->
<section class="hero">
  <div class="hero__media">
    <img src="assets/img/youth.webp" alt="Young footballers training at PowerPlay XI">
  </div>
  <div class="float-ball"><img src="assets/img/ball.svg" alt=""></div>
  <div class="container">
    <div class="hero__inner">
      <span class="eyebrow reveal" data-i18n="home.eyebrow">Elite Football Development · UAE</span>
      <h1>
        <span class="line reveal" data-delay="1"><span data-i18n="home.h1a">Train Today.</span></span>
        <span class="line reveal txt-gold" data-delay="2"><span data-i18n="home.h1b">Play Tomorrow.</span></span>
        <span class="line reveal stroke" data-delay="3"><span data-i18n="home.h1c">Inspire Forever.</span></span>
      </h1>
      <p class="lead reveal" data-delay="3" data-i18n="home.sub">We don’t just train players — we build champions. A player-centred academy shaping the next generation through world-class coaching, character and competition.</p>
      <div class="hero__cta reveal" data-delay="3">
        <a class="btn btn--gold" href="contact.php" data-ball><span data-i18n="cta.book">Book a Trial</span><img class="ball" src="assets/img/ball.svg" alt=""></a>
        <a class="btn btn--ghost" href="programs.php" data-i18n="cta.explore">Explore Programs</a>
      </div>
    </div>
  </div>
  <div class="hero__scroll"><span data-i18n="scroll">Scroll</span></div>
</section>

<!-- ============ STATS ============ -->
<section class="section" style="padding-block:clamp(50px,7vw,80px)">
  <div class="container">
    <div class="stats">
      <div class="stat reveal"><div class="stat__num" data-count="850" data-suffix="+">0</div><div class="stat__label" data-i18n="stat.players">Players Developed</div></div>
      <div class="stat reveal" data-delay="1"><div class="stat__num" data-count="24" data-suffix="+">0</div><div class="stat__label" data-i18n="stat.coaches">Pro Coaches</div></div>
      <div class="stat reveal" data-delay="2"><div class="stat__num" data-count="7">0</div><div class="stat__label" data-i18n="stat.centers">Emirates Centres</div></div>
      <div class="stat reveal" data-delay="3"><div class="stat__num" data-count="10" data-suffix="+">0</div><div class="stat__label" data-i18n="stat.years">Years of Expertise</div></div>
    </div>
  </div>
</section>

<!-- ============ INTRO SPLIT ============ -->
<section class="section">
  <div class="container">
    <div class="split">
      <div class="split__media reveal">
        <img src="assets/img/facility.webp" alt="PowerPlay XI training facility">
        <div class="badge"><span data-i18n="home.intro.badge">Est. 2026</span><small>POWERPLAY XI</small></div>
      </div>
      <div class="reveal" data-delay="1">
        <span class="eyebrow" data-i18n="home.intro.eyebrow">Welcome to PowerPlay XI</span>
        <h2 style="margin:16px 0 18px" data-i18n="home.intro.h2">Where Talent Meets Discipline</h2>
        <p class="lead" data-i18n="home.intro.p">Built on more than a decade of coaching experience across Australia and the UAE, PowerPlay XI develops the whole player — technically, physically and mentally.</p>
        <ul class="list">
          <li data-i18n="home.intro.li1">International coaching standards &amp; certified methodology</li>
          <li data-i18n="home.intro.li2">Player-centred pathways for ages 6 to 19</li>
          <li data-i18n="home.intro.li3">Character beyond the game — respect, discipline, leadership</li>
          <li data-i18n="home.intro.li4">Competitive match exposure &amp; talent scouting</li>
        </ul>
        <a class="btn btn--gold" href="about.php" style="margin-top:30px" data-ball><span data-i18n="cta.join">Join the Academy</span><img class="ball" src="assets/img/ball.svg" alt=""></a>
      </div>
    </div>
  </div>
</section>

<!-- ============ PROGRAMS ============ -->
<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow" data-i18n="home.prog.eyebrow">What We Coach</span>
      <h2 style="margin:14px 0" data-i18n="home.prog.h2">Training Built for Champions</h2>
      <p class="lead" style="margin-inline:auto" data-i18n="home.prog.sub">Six specialised modules engineered to develop complete, match-ready footballers.</p>
    </div>
    <div class="grid cards">
      <?php
        $progs = [
          ['🏃','prog.speed.t','prog.speed.d'],
          ['💪','prog.strength.t','prog.strength.d'],
          ['🎯','prog.precision.t','prog.precision.d'],
          ['⚡','prog.setpiece.t','prog.setpiece.d'],
          ['🧤','prog.keeper.t','prog.keeper.d'],
          ['🏆','prog.match.t','prog.match.d'],
        ];
        foreach ($progs as $i => $p): ?>
        <article class="card reveal" data-delay="<?= $i % 3 ?>">
          <div class="card__icon"><?= $p[0] ?></div>
          <h3 data-i18n="<?= $p[1] ?>"></h3>
          <p data-i18n="<?= $p[2] ?>"></p>
        </article>
      <?php endforeach; ?>
    </div>
    <div class="center" style="margin-top:46px">
      <a class="btn btn--ghost reveal" href="programs.php" data-i18n="cta.explore">Explore Programs</a>
    </div>
  </div>
</section>

<!-- ============ FOUNDER TEASER ============ -->
<section class="section">
  <div class="container">
    <div class="founder">
      <div class="founder__photo reveal">
        <img src="assets/img/founder.webp" alt="Daniel Bourne, Founder of PowerPlay XI">
      </div>
      <div class="reveal" data-delay="1">
        <span class="eyebrow" data-i18n="home.founder.eyebrow">A Word From Our Founder</span>
        <p class="quote" style="margin-top:20px"><span class="mark">“</span><span data-i18n="home.founder.quote">Football is far more than a game. It is a journey that builds discipline, confidence, leadership and character — on the pitch and for life.</span></p>
        <div class="sign"><span data-i18n="home.founder.name">Daniel Bourne</span><small data-i18n="home.founder.role">Founder · PowerPlay XI</small></div>
        <a class="btn btn--ghost" href="founder.php" style="margin-top:26px" data-i18n="cta.message">Read the Message</a>
      </div>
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
