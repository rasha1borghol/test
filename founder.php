<?php require __DIR__ . '/includes/config.php'; ppxi_head('Founder Message'); ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="page-hero">
  <div class="page-hero__bg"><img src="assets/img/facility.webp" alt=""></div>
  <div class="container reveal">
    <span class="eyebrow" data-i18n="founder.eyebrow">From the Heart of the Academy</span>
    <h1 style="margin-top:14px" data-i18n="founder.title">Founder’s Message</h1>
    <p class="crumbs"><a href="index.php" data-i18n="nav.home">Home</a> &nbsp;/&nbsp; <span data-i18n="nav.founder">Founder</span></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="founder">
      <div class="founder__photo reveal">
        <img src="assets/img/founder.webp" alt="Daniel Bourne, Founder of PowerPlay XI">
        <div class="badge" style="position:absolute;bottom:18px;inset-inline-start:18px;background:var(--gold);color:#1a1205;padding:12px 18px;border-radius:12px;font-family:var(--display);line-height:1">
          10+<small style="display:block;font-family:var(--head);font-size:.58rem;letter-spacing:2px" data-i18n="stat.years">YEARS</small>
        </div>
      </div>
      <div class="reveal" data-delay="1">
        <span class="eyebrow" data-i18n="founder.eyebrow">From the Heart of the Academy</span>
        <h2 style="margin:14px 0 10px" data-i18n="founder.h2">A Message From Daniel Bourne</h2>
        <p class="lead" data-i18n="founder.lead">Every great academy begins with a belief. Here is ours.</p>
      </div>
    </div>

    <!-- The letter -->
    <div class="reveal" style="max-width:820px;margin:50px auto 0;font-size:1.12rem;line-height:1.9;color:var(--cream)">
      <p style="margin-bottom:22px"><span class="mark" style="font-family:var(--display);color:var(--gold);font-size:2.4em;line-height:0;vertical-align:-.35em;margin-inline-end:8px">“</span><span data-i18n="founder.p1">When I first stepped onto a pitch as a coach, I understood something that has guided me ever since: football is never only about football.</span></p>
      <p style="margin-bottom:22px" data-i18n="founder.p2">I built PowerPlay XI to be the academy I wish every young player could have — one that sees the person before the position.</p>
      <p style="margin-bottom:22px" data-i18n="founder.p3">We will demand discipline, because discipline is freedom. We will celebrate effort over outcome, because effort is the one thing fully in our control.</p>
      <p style="margin-bottom:22px" data-i18n="founder.p4">To every family who trusts us with their child: thank you. Give us your ambition, and we will give you our craft, our care, and our complete commitment.</p>

      <p class="quote" style="margin:34px 0 0;font-size:1.5rem;color:var(--gold)" data-i18n="founder.signoff">Train today. Play tomorrow. Inspire forever.</p>
      <div class="sign" style="margin-top:22px"><span data-i18n="founder.name">Daniel Bourne</span><small data-i18n="founder.role">Founder · PowerPlay XI Football Academy</small></div>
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
