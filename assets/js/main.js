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
      '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><circle cx="32" cy="32" r="30" fill="#fff" stroke="#0C2A17" stroke-width="2"/><path d="M32 14l9 6-3 11H26l-3-11z" fill="#0C2A17"/><path d="M14 30l7 4 4 12-8 4-7-9zM50 30l-7 4-4 12 8 4 7-9zM32 52l-7-2 3 9h8l3-9z" fill="#0C2A17"/></svg>'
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
    const anim = ball.animate(
      [
        { transform: "translate(0,0) rotate(0deg) scale(1)", opacity: 1 },
        { transform: `translate(${dx}px, ${dy}px) rotate(720deg) scale(.5)`, opacity: 0 }
      ],
      { duration: 850, easing: "cubic-bezier(.2,.7,.2,1)" }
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
