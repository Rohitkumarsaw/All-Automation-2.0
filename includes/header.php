<?php
if (!isset($PAGE_TITLE)) $PAGE_TITLE = $SITE_NAME . ' — Automation & Custom Web Systems';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE) ?></title>
  <meta name="description" content="<?= e(isset($PAGE_DESC) && $PAGE_DESC !== "" ? $PAGE_DESC : "Custom websites, PHP/MySQL portals, workflow automation, AI calling agents, and business dashboards for growing businesses and institutions in India.") ?>">
<?php
// === aaSeoBlock: Next-Level Dynamic SEO ===
$seo_site_name = function_exists("get_setting") ? get_setting("site_name", "All Automation") : "All Automation";
$seo_desc      = isset($PAGE_DESC) && $PAGE_DESC !== "" ? $PAGE_DESC : "Custom websites, PHP/MySQL portals, workflow automation, AI calling agents, and business dashboards for growing businesses and institutions in India.";
$seo_script    = basename($_SERVER["SCRIPT_NAME"] ?? "index.php");
$seo_canonical = "https://allautomation.in/" . ($seo_script === "index.php" ? "" : $seo_script);
$seo_noindex   = in_array($seo_script, ["login.php", "register.php", "forgot-password.php", "reset-password.php", "logout.php", "invoice_pdf.php", "clean_sandbox.php"], true);
$seo_robots    = $seo_noindex ? "noindex, nofollow" : "index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1";
$seo_image     = "https://allautomation.in/assets/img/favicon.png";
$seo_email     = function_exists("get_setting") ? get_setting("business_email", "info@allautomation.in") : "info@allautomation.in";
$seo_phone     = function_exists("get_setting") ? get_setting("whatsapp_number", "919257796174") : "919257796174";
$seo_location  = function_exists("get_setting") ? get_setting("location", "Patna, Bihar, India") : "Patna, Bihar, India";
?>
  <meta name="robots" content="<?= e($seo_robots) ?>">
  <meta name="theme-color" content="#0A0A0A">
  <link rel="canonical" href="<?= e($seo_canonical) ?>">

  <!-- Open Graph / WhatsApp / LinkedIn Preview -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($seo_site_name) ?>">
  <meta property="og:locale" content="en_IN">
  <meta property="og:title" content="<?= e($PAGE_TITLE) ?>">
  <meta property="og:description" content="<?= e($seo_desc) ?>">
  <meta property="og:url" content="<?= e($seo_canonical) ?>">
  <meta property="og:image" content="<?= e($seo_image) ?>">

  <!-- Twitter / X Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($PAGE_TITLE) ?>">
  <meta name="twitter:description" content="<?= e($seo_desc) ?>">
  <meta name="twitter:image" content="<?= e($seo_image) ?>">

  <!-- JSON-LD Structured Data (Organization + LocalBusiness + WebSite) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": "https://allautomation.in/#organization",
        "name": <?= json_encode($seo_site_name) ?>,
        "url": "https://allautomation.in/",
        "logo": <?= json_encode($seo_image) ?>,
        "email": <?= json_encode($seo_email) ?>,
        "telephone": <?= json_encode("+" . ltrim(preg_replace("/\D+/", "", $seo_phone), "+")) ?>,
        "address": {
          "@type": "PostalAddress",
          "addressLocality": <?= json_encode($seo_location) ?>,
          "addressCountry": "IN"
        }
      },
      {
        "@type": "WebSite",
        "@id": "https://allautomation.in/#website",
        "url": "https://allautomation.in/",
        "name": <?= json_encode($seo_site_name) ?>,
        "publisher": { "@id": "https://allautomation.in/#organization" },
        "inLanguage": "en-IN"
      }
    ]
  }
  </script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = { darkMode: 'class' };
  </script>
  <link rel="stylesheet" href="/assets/css/style.css?v=1797664087">
    <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=emblem1">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=emblem1">
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=91">
<script src="/assets/js/star-rain.js?v=36" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen flex flex-col has-bottom-dock">

<header class="sticky top-0 z-50 px-3 sm:px-6 pt-3">
  <div class="max-w-7xl mx-auto liquid-glass rounded-2xl px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
    <a href="/index.php" class="flex items-center gap-2.5 font-bold text-lg tracking-tight"><img src="/assets/img/logo.png?v=emblem1" alt="Logo" class="h-7 w-7 rounded-lg object-contain inline-block mr-2 align-middle">
      <span class="flex flex-col leading-tight">
        <span><?= e($SITE_NAME) ?></span>
        <span class="text-[11.5px] font-medium tracking-wide text-slate-500 dark:text-slate-400 mt-0.5">Your Vision Our Technology</span>
      </span>
    </a>

    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-muted aa-pill-nav">
      <a href="/index.php#home" class="aa-nav-home is-active">Home</a>
          <a href="/index.php#services" class="hover:opacity-80">Services</a>
        <a href="/index.php#our-works">Our Works</a>
      <a href="/ai-calling.php" class="hover:opacity-80">AI Calling</a>
      <a href="/domains.php" class="hover:opacity-80">Domains</a>
  <a href="/#comparison" class="text-sm font-medium hover:text-cyan-500 transition">Why Us</a>

      <a href="/roi.php" class="hover:opacity-80">ROI Calculator</a>
      <a href="/index.php#faq" class="hover:opacity-80">FAQ</a>
      <a href="/index.php#contact" class="hover:opacity-80">Contact</a>
    </nav>

    <div class="flex items-center gap-2">
      <button type="button" onclick="toggleTheme()" class="liquid-glass rounded-xl px-2.5 py-2 text-xs cursor-pointer" title="Toggle Dark / Light Theme" aria-label="Toggle Theme">
        <span class="theme-icon-sun hidden">☀️</span>
        <span class="theme-icon-moon">🌙</span>
      </button>

      <?php if (isLoggedIn()): ?>
        <a href="<?= isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php' ?>" class="hidden sm:inline-block btn-primary text-xs px-4 py-2 rounded-xl">Dashboard</a>
      <?php else: ?>
        <a href="/login.php" class="hidden sm:inline-block liquid-glass text-xs font-semibold px-4 py-2 rounded-xl">Login</a>
      <?php endif; ?>

      <button type="button" id="mobileMenuBtn" aria-controls="mobileNav" aria-expanded="false" onclick="window.aaToggleMobileMenu()" class="md:hidden liquid-glass rounded-xl px-3 py-2 text-xs cursor-pointer" aria-label="Menu">☰</button>
    </div>
  </div>

  <div id="mobileNav" class="hidden md:hidden max-w-7xl mx-auto mt-2 liquid-glass rounded-2xl p-4 space-y-2 text-sm font-medium">
    <a href="/index.php#home" onclick="window.aaToggleMobileMenu()" class="block py-1.5">Home</a>
    <a href="/index.php#services" onclick="window.aaToggleMobileMenu()" class="block py-1.5">Services</a>
      <a href="/ai-calling.php" class="hover:opacity-80">AI Calling</a>
    <a href="/domains.php" class="block py-1.5">Domains</a>
    <a href="/#comparison" class="block py-1.5">Why Us</a>

    <a href="/roi.php" class="block py-1.5">ROI Calculator</a>
    <a href="/index.php#faq" onclick="window.aaToggleMobileMenu()" class="block py-1.5">FAQ</a>
    <a href="/index.php#contact" onclick="window.aaToggleMobileMenu()" class="block py-1.5">Contact</a>
    <div class="pt-2 border-t border-white/10">
    <a href="/index.php#our-works" onclick="window.aaToggleMobileMenu()" class="block py-2 px-3 rounded-xl hover:bg-white/10 transition">Our Works</a>
      <?php if (isLoggedIn()): ?>
        <a href="<?= isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php' ?>" class="block text-center btn-primary py-2 rounded-xl text-xs">Dashboard</a>
      <?php else: ?>
        <a href="/login.php" class="block text-center btn-primary py-2 rounded-xl text-xs">Client / Admin Login</a>
      <?php endif; ?>
    </div>
  </div>
</header>

<main class="flex-1">

<script id="aaMobileMenuInit">
window.aaToggleMobileMenu = function() {
  var nav = document.getElementById("mobileNav");
  var btn = document.getElementById("mobileMenuBtn");
  if (!nav) return;
  var willOpen = !nav.classList.contains("is-open");
  if (willOpen) {
    nav.classList.remove("hidden");
    nav.classList.add("is-open");
    nav.style.setProperty("display", "block", "important");
    nav.style.setProperty("pointer-events", "auto", "important");
    if (btn) btn.setAttribute("aria-expanded", "true");
  } else {
    nav.classList.remove("is-open");
    nav.classList.add("hidden");
    nav.style.setProperty("display", "none", "important");
    if (btn) btn.setAttribute("aria-expanded", "false");
  }
};
window.toggleMobileNav = window.aaToggleMobileMenu;
</script>
