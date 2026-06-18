<?php require __DIR__ . '/includes/config.php'; ppxi_head('Programs'); ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="page-hero">
  <div class="page-hero__bg"><img src="assets/img/youth.webp" alt=""></div>
  <div class="container reveal">
    <span class="eyebrow" data-i18n="programs.eyebrow">Our Curriculum</span>
    <h1 style="margin-top:14px" data-i18n="programs.title">Training Programs</h1>
    <p class="crumbs"><a href="index.php" data-i18n="nav.home">Home</a> &nbsp;/&nbsp; <span data-i18n="nav.programs">Programs</span></p>
  </div>
</section>

<!-- ============ CURRICULUM ============ -->
<section class="section">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow" data-i18n="programs.eyebrow">Our Curriculum</span>
      <h2 style="margin:14px 0" data-i18n="programs.h2">Six Pillars of Player Development</h2>
      <p class="lead" style="margin-inline:auto" data-i18n="programs.sub">A complete, progressive curriculum that develops technical, physical and tactical excellence for ages 6–19.</p>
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
  </div>
</section>

<!-- ============ PRICING ============ -->
<section class="section" style="padding-top:0">
  <div class="container">
    <div class="section-head center reveal">
      <span class="eyebrow" data-i18n="programs.pricing.eyebrow">Membership</span>
      <h2 style="margin:14px 0" data-i18n="programs.pricing.h2">Simple, Transparent Pricing</h2>
      <p class="lead" style="margin-inline:auto" data-i18n="programs.pricing.sub">Flexible sessions designed around your child’s needs. Sibling families enjoy a 10% discount.</p>
    </div>
    <div class="grid cards" style="grid-template-columns:repeat(4,1fr)">
      <?php
        $tiers = [
          ['price.60.t','AED 70','price.per', false],
          ['price.90.t','AED 90','price.per', true],
          ['price.120.t','AED 110','price.per', false],
          ['price.trial.t','AED 560','price.trialnote', false],
        ];
        foreach ($tiers as $i => $t): ?>
        <article class="card reveal" data-delay="<?= $i ?>" style="<?= $t[3] ? 'border-color:rgba(244,169,31,.55);box-shadow:var(--shadow-gold)' : '' ?>">
          <?php if ($t[3]): ?><span class="tag" style="background:var(--gold);color:#1a1205;border:none;position:absolute;top:18px;inset-inline-end:18px" data-i18n="price.popular">Most Popular</span><?php endif; ?>
          <h3 data-i18n="<?= $t[0] ?>"></h3>
          <div class="stat__num" style="font-size:2.6rem;margin:14px 0 4px"><?= $t[1] ?></div>
          <div class="card__price" style="margin-top:0;color:var(--muted);text-transform:none;letter-spacing:0;font-family:var(--body)" data-i18n="<?= $t[2] ?>"></div>
          <ul class="list" style="margin-top:20px;font-size:.92rem">
            <li data-i18n="price.f1">Certified coaching staff</li>
            <li data-i18n="price.f2">Structured curriculum</li>
            <li data-i18n="price.f3">Progress tracking</li>
            <li data-i18n="price.f4">10% sibling discount</li>
          </ul>
          <a class="btn <?= $t[3] ? 'btn--gold' : 'btn--ghost' ?>" href="contact.php" style="margin-top:22px;width:100%;justify-content:center" data-ball data-i18n="cta.book">Book a Trial</a>
        </article>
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
