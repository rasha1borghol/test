<?php require __DIR__ . '/includes/config.php'; ppxi_head('Contact Us'); ?>
<?php require __DIR__ . '/includes/header.php'; ?>

<section class="page-hero">
  <div class="page-hero__bg"><img src="assets/img/facility.webp" alt=""></div>
  <div class="container reveal">
    <span class="eyebrow" data-i18n="contact.eyebrow">Let’s Talk Football</span>
    <h1 style="margin-top:14px" data-i18n="contact.title">Contact Us</h1>
    <p class="crumbs"><a href="index.php" data-i18n="nav.home">Home</a> &nbsp;/&nbsp; <span data-i18n="nav.contact">Contact</span></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal" style="max-width:760px">
      <h2 data-i18n="contact.h2">Begin Your Academy Journey</h2>
      <p class="lead" style="margin-top:14px" data-i18n="contact.sub">Questions about programs, trials or registration? Send us a message and our team will respond within one working day.</p>
    </div>

    <div class="contact">
      <!-- Info column -->
      <div class="reveal">
        <div class="info-card">
          <h3 data-i18n="contact.info.location.t">Location</h3>
          <p style="color:var(--muted)" data-i18n="contact.info.location.d">United Arab Emirates — Dubai · Abu Dhabi · Sharjah · Ajman · RAK · Fujairah · UAQ</p>
        </div>
        <div class="info-card">
          <h3 data-i18n="contact.info.email.t">Email</h3>
          <p><a href="mailto:info@powerplayxi.com" style="color:var(--cream)">info@powerplayxi.com</a></p>
        </div>
        <div class="info-card">
          <h3 data-i18n="contact.info.hours.t">Training Hours</h3>
          <p style="color:var(--muted)" data-i18n="contact.info.hours.d">Monday – Saturday · 7:00 AM – 8:00 PM</p>
        </div>
        <div class="socials" style="margin-top:18px">
          <a href="#" aria-label="Instagram">◎</a>
          <a href="#" aria-label="Facebook">f</a>
          <a href="#" aria-label="TikTok">♪</a>
          <a href="#" aria-label="YouTube">▶</a>
        </div>
      </div>

      <!-- Demo form -->
      <form id="demoForm" class="reveal" data-delay="1" novalidate>
        <div class="grid" style="grid-template-columns:1fr 1fr;gap:0 18px">
          <div class="field">
            <label data-i18n="contact.form.name">Full Name</label>
            <input type="text" required data-i18n-ph="contact.form.name" placeholder="Full Name">
          </div>
          <div class="field">
            <label data-i18n="contact.form.phone">Phone Number</label>
            <input type="tel" data-i18n-ph="contact.form.phone" placeholder="Phone Number">
          </div>
        </div>
        <div class="field">
          <label data-i18n="contact.form.email">Email Address</label>
          <input type="email" required data-i18n-ph="contact.form.email" placeholder="Email Address">
        </div>
        <div class="grid" style="grid-template-columns:1fr 1fr;gap:0 18px">
          <div class="field">
            <label data-i18n="contact.form.age">Player Age Group</label>
            <select>
              <option>6 – 9</option><option>10 – 12</option><option>13 – 15</option><option>16 – 19</option>
            </select>
          </div>
          <div class="field">
            <label data-i18n="contact.form.program">Programme of Interest</label>
            <select>
              <option data-i18n="prog.speed.t">Speed &amp; Agility</option>
              <option data-i18n="prog.precision.t">Passing &amp; Shooting</option>
              <option data-i18n="prog.keeper.t">Goalkeeping</option>
              <option data-i18n="prog.match.t">Match Exposure</option>
            </select>
          </div>
        </div>
        <div class="field">
          <label data-i18n="contact.form.message">Your Message</label>
          <textarea data-i18n-ph="contact.form.placeholder" placeholder="Tell us about your child and what you’re looking for…"></textarea>
        </div>
        <button type="submit" class="btn btn--gold" data-ball style="width:100%;justify-content:center">
          <span data-i18n="cta.send">Send Enquiry</span><img class="ball" src="assets/img/ball.svg" alt="">
        </button>
        <p class="form-note" data-i18n="contact.demo">Demo form — submissions are simulated for this prototype.</p>
      </form>
    </div>
  </div>
</section>

<!-- Map placeholder -->
<section class="section" style="padding-top:0">
  <div class="container reveal">
    <div style="border-radius:var(--radius);overflow:hidden;border:1px solid rgba(255,255,255,.1);height:340px;display:grid;place-items:center;background:linear-gradient(135deg,var(--pitch-3),var(--ink));position:relative">
      <div style="text-align:center">
        <div style="font-size:2.4rem">📍</div>
        <p style="font-family:var(--head);letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-top:8px" data-i18n="contact.info.location.d">United Arab Emirates — 7 Emirates</p>
        <p class="form-note" style="margin-top:6px">Interactive map embeds here in production.</p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
