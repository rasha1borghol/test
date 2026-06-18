<?php
/**
 * PowerPlay XI — Concept Demo
 * Central configuration & shared data.
 * Production-ready structure: swap arrays for a CMS/DB layer later.
 */

$SITE = [
  'name'      => 'PowerPlay XI',
  'tagline'   => 'Train. Play. Grow. Succeed.',
  'email'     => 'info@powerplayxi.com',
  'founded'   => '2026',
  'logo'      => 'assets/img/logo.webp',
];

/* Navigation — label uses an i18n key resolved client-side */
$NAV = [
  ['file' => 'index.php',    'key' => 'nav.home',     'en' => 'Home'],
  ['file' => 'about.php',    'key' => 'nav.about',    'en' => 'About'],
  ['file' => 'programs.php', 'key' => 'nav.programs', 'en' => 'Programs'],
  ['file' => 'coaches.php',  'key' => 'nav.coaches',  'en' => 'Coaches'],
  ['file' => 'founder.php',  'key' => 'nav.founder',  'en' => 'Founder'],
  ['file' => 'gallery.php',  'key' => 'nav.gallery',  'en' => 'Gallery'],
  ['file' => 'contact.php',  'key' => 'nav.contact',  'en' => 'Contact'],
];

/* Current page filename for active-state highlighting */
$CURRENT = basename($_SERVER['PHP_SELF']);

/* Helper: render a page <head> + opening chrome */
function ppxi_head($title) {
  global $SITE;
  ?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="PowerPlay XI Football Academy — elite player development across the UAE. Concept demo.">
  <title><?= htmlspecialchars($title) ?> · <?= $SITE['name'] ?></title>
  <link rel="icon" type="image/webp" href="assets/img/logo.webp">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@300;400;500;600;700&family=Inter:wght@400;500;600;700&family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<?php }
