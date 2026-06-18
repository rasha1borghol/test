# PowerPlay XI — Football Academy
### High-Fidelity Concept Demo · Prepared for Client Approval

> **Status:** This is an interactive **concept prototype**, not the final production
> website. Its purpose is to secure design direction approval before full build-out.
> All content is realistic placeholder copy derived from the existing academy site.

---

## 1 · Analysis of the Existing Website

The current site (`powerplayxi.clientproject.space`) is a stock WordPress build. We
extracted and preserved every piece of essential information from it:

| Captured | Detail |
|---|---|
| **Identity** | PowerPlay XI Football Academy · *Train. Play. Grow. Succeed.* · Est. 2026 |
| **Founder** | Daniel Bourne, Founder |
| **Philosophy** | "Developing the whole player" · Character Beyond the Game |
| **Programs** | Speed & Agility · Strength & Endurance · Passing & Shooting · Set Pieces · Goalkeeping · Match Exposure |
| **Audience** | Boys & girls, ages 6–19 |
| **Footprint** | All 7 Emirates (Dubai, Abu Dhabi, Sharjah, Ajman, RAK, Fujairah, UAQ) |
| **Pricing** | 60min AED 70 · 90min AED 90 · 120min AED 110 · 3-day trial AED 560 · 10% sibling discount |
| **Standards** | Coaching experience across Australia & the UAE |
| **Contact** | info@powerplayxi.com · Mon–Sat 7:00 AM – 8:00 PM |

### Weaknesses identified
- Generic template aesthetic — no distinct brand world; looks like dozens of other academies.
- Weak visual hierarchy; the hero fails to make an emotional first impression.
- No cinematic/football atmosphere — the "elite academy" promise isn't *felt*.
- Founder's message is buried and written plainly; little emotional pull.
- Fragmented navigation (Mission, Future Scope, Careers, Registration sub-menus) dilutes focus.
- No real bilingual (EN/AR + RTL) experience for a UAE audience.
- Limited motion/interaction; nothing memorable or premium.

### Opportunities
- Own a **distinct visual identity** drawn straight from the crest (emerald pitch + championship gold).
- Lead with a **large, cinematic hero** and a clear, confident message.
- Tighten the IA to **7 focused pages**.
- Rewrite the founder's message to be **professional, emotional and inspiring**.
- Add **subtle, performance-friendly football animations** that signal premium quality.
- Deliver a **true bilingual EN/AR experience** with full RTL.

---

## 2 · Proposed Information Architecture

```
Home  →  About Us  →  Programs  →  Coaches  →  Founder Message  →  Gallery  →  Contact Us
```

Seven decisive pages replace the scattered original menu. Registration / Careers /
Future Scope are folded into Contact, About and Programs respectively, keeping every
journey two clicks or fewer from a trial booking.

---

## 3 · Creative Direction

**Concept: "The Elite Pitch."** A cinematic, stadium-at-night world.

- **Palette (derived from the logo):** deep emerald pitch `#0C2A17`, championship gold
  `#F4A91F`, charcoal `#0A0F0B`, cream `#F6F4EC`.
- **Background:** a custom CSS "mowed pitch" texture — radial stadium glows, mowing
  stripes and a faint field grid — never a flat page.
- **Typography:** `Anton` for towering display headlines, `Oswald` for structure,
  `Inter` for body; `Cairo` for Arabic.
- **Motion language:** a football-themed loading screen, a shooting-ball effect fired
  from primary buttons, animated stat counters, elegant scroll reveals, and tactile
  hover states — all subtle, GPU-friendly and respectful of `prefers-reduced-motion`.
- **Tone:** confident, warm, aspirational — international academy standards with a
  human heart.

---

## 4 · What's in the Demo

| Page | Highlights |
|---|---|
| **Home** (`index.php`) | Cinematic hero, animated stats, story split, program grid, founder teaser, CTA band |
| **About** (`about.php`) | Story, Mission/Vision/Values, "Why Us", stats |
| **Programs** (`programs.php`) | Six-pillar curriculum + transparent pricing tiers |
| **Coaches** (`coaches.php`) | Premium staff cards (placeholder names) + recruitment call-out |
| **Founder** (`founder.php`) | Rewritten, emotional founder letter from Daniel Bourne |
| **Gallery** (`gallery.php`) | Editorial masonry grid with hover captions |
| **Contact** (`contact.php`) | Bilingual demo enquiry form (simulated) + info cards |

**Interactions:** loading screen · shooting football on button click · hover lifts ·
smooth scroll · counters · section reveals.
**Bilingual:** EN ⇄ AR toggle in the header (top-right), full RTL layout, Arabic
typography, and language preference remembered via `localStorage`.

---

## 5 · Folder Structure

```
powerplayxi-demo/
├── index.php              # Home
├── about.php              # About Us
├── programs.php           # Programs + pricing
├── coaches.php            # Coaches
├── founder.php            # Founder's Message
├── gallery.php            # Gallery
├── contact.php            # Contact (demo form)
├── includes/
│   ├── config.php         # Site data, nav, <head> helper (CMS-ready arrays)
│   ├── header.php         # Loader, pitch bg, top bar, nav
│   └── footer.php         # Footer + script includes
├── assets/
│   ├── css/style.css      # Full design system
│   ├── js/
│   │   ├── i18n.js        # EN/AR dictionary
│   │   └── main.js        # Loader, language switch, counters, ball FX, form
│   └── img/               # logo, founder, facility, youth, training, ball.svg
└── README.md
```

> **Production-ready by design.** Shared chrome lives in `/includes`, content sits in
> PHP arrays (`config.php`), and copy is keyed for translation — so converting this
> concept into a full CMS/DB-backed site is a straight path, not a rebuild.

---

## 6 · Deploying to Hostinger (Client Review)

The demo runs on **plain PHP** — no database, no build step. Any Hostinger shared plan works.

**Option A — File Manager (fastest)**
1. Log in to **hPanel → Files → File Manager**.
2. Open `public_html` (or a subfolder, e.g. `public_html/demo`).
3. Zip this project locally, **Upload** the zip, then **Extract** it in place.
4. Ensure `index.php` sits at the folder root.
5. Visit `https://yourdomain.com/` (or `/demo`). Done.

**Option B — FTP (FileZilla)**
1. hPanel → **Files → FTP Accounts**, copy host / username / password.
2. Connect in FileZilla and upload the whole folder into `public_html`.
3. Browse to your domain.

**Notes**
- PHP **7.4+** or **8.x** (Hostinger default) is fine.
- Keep the `/assets` and `/includes` folders alongside the PHP pages (relative paths).
- No environment variables or composer install required.
- The contact form is a **demo** (front-end simulated). For production we'll wire it to
  email/CRM via a small PHP handler.

**Local preview**
```bash
php -S localhost:8000
# open http://localhost:8000
```

---

## 7 · Notes on Content & Assets

- **Reused from the original site:** founder photo, facility, youth and training images,
  academy crest/logo.
- **Rewritten:** the founder's message — same meaning, elevated to a professional,
  emotional, inspiring tone.
- **Placeholder:** coach names, statistics and a few captions are illustrative for the
  concept and will be confirmed with the client before the production build.

---

*Prepared as a premium concept presentation for client approval prior to full
development.*
