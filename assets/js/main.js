/* =====================================================================
   POWERPLAY XI — Interaction engine
   Loader · Bilingual switch (EN/AR + RTL) · Reveal · Counters ·
   Shooting-ball FX · Mobile nav · Demo form
   Vanilla JS, no dependencies. Performance-friendly (IO + rAF).
   ===================================================================== */
(function () {
  "use strict";
  const $  = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));
  const reduce = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  /* ---------------- Language (EN / AR + RTL) ---------------- */
  const DICT = window.I18N || { en: {}, ar: {} };
  const LANG_KEY = "ppxi-lang";

  function applyLang(lang) {
    const dict = DICT[lang] || DICT.en;
    document.documentElement.lang = lang;
    document.documentElement.dir = lang === "ar" ? "rtl" : "ltr";
    document.body.classList.toggle("lang-ar", lang === "ar");

    $$("[data-i18n]").forEach((el) => {
      const k = el.getAttribute("data-i18n");
      if (dict[k] != null) el.textContent = dict[k];
    });
    $$("[data-i18n-ph]").forEach((el) => {
      const k = el.getAttribute("data-i18n-ph");
      if (dict[k] != null) el.setAttribute("placeholder", dict[k]);
    });
    $$("[data-i18n-cap]").forEach((el) => {
      const k = el.getAttribute("data-i18n-cap");
      if (dict[k] != null) el.setAttribute("data-cap", dict[k]);
    });
    $$(".lang button").forEach((b) =>
      b.classList.toggle("active", b.dataset.lang === lang)
    );
    try { localStorage.setItem(LANG_KEY, lang); } catch (e) {}
  }

  function initLang() {
    let lang = "en";
    try { lang = localStorage.getItem(LANG_KEY) || "en"; } catch (e) {}
    applyLang(lang);
    $$(".lang button").forEach((b) =>
      b.addEventListener("click", () => applyLang(b.dataset.lang))
    );
  }

  /* ---------------- Loading screen ---------------- */
  function initLoader() {
    const loader = $(".loader");
    if (!loader) return;
    const done = () => loader.classList.add("hide");
    if (reduce) { done(); return; }
    window.addEventListener("load", () => setTimeout(done, 1400));
    // safety net
    setTimeout(done, 3500);
  }

  /* ---------------- Sticky header state + mobile nav ---------------- */
  function initHeader() {
    const header = $(".header");
    if (header) {
      const onScroll = () =>
        header.classList.toggle("scrolled", window.scrollY > 30);
      onScroll();
      window.addEventListener("scroll", onScroll, { passive: true });
    }
    const burger = $(".burger");
    const links = $(".nav__links");
    if (burger && links) {
      burger.addEventListener("click", () => {
        links.classList.toggle("open");
        burger.classList.toggle("active");
      });
      $$(".nav__link", links).forEach((l) =>
        l.addEventListener("click", () => links.classList.remove("open"))
      );
    }
  }

  /* ---------------- Scroll reveal ---------------- */
  function initReveal() {
    const els = $$(".reveal");
    if (!els.length) return;
    if (reduce || !("IntersectionObserver" in window)) {
      els.forEach((e) => e.classList.add("in"));
      return;
    }
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((en) => {
          if (en.isIntersecting) {
            en.target.classList.add("in");
            io.unobserve(en.target);
          }
        });
      },
      { threshold: 0.15, rootMargin: "0px 0px -8% 0px" }
    );
    els.forEach((e) => io.observe(e));
  }

  /* ---------------- Animated counters ---------------- */
  function animateCount(el) {
    const target = parseFloat(el.dataset.count);
    const suffix = el.dataset.suffix || "";
    const dur = 1600;
    if (reduce) { el.textContent = target + suffix; return; }
    const start = performance.now();
    function step(now) {
      const p = Math.min((now - start) / dur, 1);
      const eased = 1 - Math.pow(1 - p, 3);
      const val = Math.floor(eased * target);
      el.textContent = val.toLocaleString() + suffix;
      if (p < 1) requestAnimationFrame(step);
      else el.textContent = target.toLocaleString() + suffix;
    }
    requestAnimationFrame(step);
  }
  function initCounters() {
    const nums = $$("[data-count]");
    if (!nums.length) return;
    if (!("IntersectionObserver" in window)) {
      nums.forEach(animateCount); return;
    }
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((en) => {
          if (en.isIntersecting) { animateCount(en.target); io.unobserve(en.target); }
        });
      },
      { threshold: 0.5 }
    );
    nums.forEach((n) => io.observe(n));
  }

  /* ---------------- Shooting-ball FX ---------------- */
  const BALL_SVG =
    'data:image/svg+xml;utf8,' +
    encodeURIComponent(
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100">' +
      '<defs><radialGradient id="s" cx="38%" cy="32%" r="75%"><stop offset="0%" stop-color="#fff"/><stop offset="55%" stop-color="#f3f5f4"/><stop offset="100%" stop-color="#aab3ae"/></radialGradient>' +
      '<clipPath id="c"><circle cx="50" cy="50" r="47"/></clipPath></defs>' +
      '<circle cx="50" cy="50" r="47" fill="url(%23s)" stroke="#1d2a22" stroke-width="1.4"/>' +
      '<g clip-path="url(%23c)" fill="#14181a" stroke="#5a635d" stroke-width="1.3" stroke-linejoin="round">' +
      '<g stroke="#6b746e" fill="none"><line x1="50" y1="36" x2="50" y2="3"/><line x1="63.3" y1="45.7" x2="94.7" y2="35.5"/><line x1="58.2" y1="61.3" x2="77.6" y2="88"/><line x1="41.8" y1="61.3" x2="22.4" y2="88"/><line x1="36.7" y1="45.7" x2="5.3" y2="35.5"/></g>' +
      '<path d="M50 36 L63.3 45.7 L58.2 61.3 L41.8 61.3 L36.7 45.7 Z"/>' +
      '<path d="M69.4 12.3 L79.86 19.9 L75.87 32.2 L62.93 32.2 L58.94 19.9 Z"/>' +
      '<path d="M81.4 49.2 L91.86 56.8 L87.87 69.1 L74.93 69.1 L70.94 56.8 Z"/>' +
      '<path d="M50 72 L60.46 79.6 L56.47 91.9 L43.53 91.9 L39.54 79.6 Z"/>' +
      '<path d="M18.6 49.2 L29.06 56.8 L25.07 69.1 L12.13 69.1 L8.14 56.8 Z"/>' +
      '<path d="M30.6 12.3 L41.06 19.9 L37.07 32.2 L24.13 32.2 L20.14 19.9 Z"/></g></svg>'
    );

  function shootBall(fromEl) {
    if (reduce) return;
    const ball = document.createElement("img");
    ball.src = BALL_SVG;
    ball.className = "shot-ball";
    const r = fromEl.getBoundingClientRect();
    const startX = r.left + r.width / 2 - 17;
    const startY = r.top + r.height / 2 - 17;
    ball.style.left = startX + "px";
    ball.style.top = startY + "px";
    document.body.appendChild(ball);

    const dx = (Math.random() * 200 - 100);
    const dy = -(window.innerHeight * 0.55 + Math.random() * 120);
    const spin = dx < 0 ? -1160 : 1160;
    const anim = ball.animate(
      [
        { transform: "translate(0,0) rotate(0deg) scale(1)", opacity: 1, offset: 0 },
        { transform: `translate(${dx * 0.5}px, ${dy}px) rotate(${spin * 0.6}deg) scale(.7)`, opacity: 1, offset: 0.6 },
        { transform: `translate(${dx}px, ${dy * 0.86}px) rotate(${spin}deg) scale(.45)`, opacity: 0, offset: 1 }
      ],
      { duration: 950, easing: "cubic-bezier(.16,.7,.3,1)" }
    );
    anim.onfinish = () => ball.remove();
  }

  function initBallFx() {
    $$("[data-ball]").forEach((btn) => {
      btn.addEventListener("click", () => shootBall(btn));
    });
  }

  /* ---------------- Demo form ---------------- */
  function initForm() {
    const form = $("#demoForm");
    if (!form) return;
    const toast = $(".toast");
    form.addEventListener("submit", (e) => {
      e.preventDefault();
      if (toast) {
        toast.classList.add("show");
        setTimeout(() => toast.classList.remove("show"), 3500);
      }
      form.reset();
    });
  }

  /* ---------------- Boot ---------------- */
  document.addEventListener("DOMContentLoaded", () => {
    initLang();
    initLoader();
    initHeader();
    initReveal();
    initCounters();
    initBallFx();
    initForm();
  });
})();
