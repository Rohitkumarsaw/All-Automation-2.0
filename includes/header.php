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
$seo_email     = function_exists("get_setting") ? get_setting("business_email", "contact@allautomation.in") : "contact@allautomation.in";
$seo_phone     = function_exists("get_setting") ? get_setting("whatsapp_number", "919257796174") : "919257796174";
$seo_location  = function_exists("get_setting") ? get_setting("location", "Patna, Bihar, India") : "Patna, Bihar, India";
?>
  <meta name="robots" content="<?= e($seo_robots) ?>">
  <meta name="theme-color" content="#0A0A0A">
  <link rel="canonical" href="<?= e($seo_canonical) ?>">

  <!-- JSON-LD Structured Data (Organization + LocalBusiness + WebSite) -->
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@graph": [
      {
        "@type": "Organization",
        "@id": "https://allautomation.in/#organization",
        "founder": { "@type": "Person", "name": "Raju Mehra" },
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
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
  <!-- Open Graph / WhatsApp Link Preview -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="All Automation">
  <meta property="og:title" content="All Automation | Websites, PHP/MySQL Portals &amp; Workflow Automation">
  <meta property="og:description" content="Fast, reliable websites, custom PHP/MySQL portals, and workflow automation built for growing businesses and institutions in India.">
  <meta property="og:url" content="https://allautomation.in/">
  <meta property="og:image" content="https://allautomation.in/assets/img/og-banner.jpg?v=1">
  <meta property="og:image:secure_url" content="https://allautomation.in/assets/img/og-banner.jpg?v=1">
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  <meta property="og:image:alt" content="All Automation - Your Vision Our Technology">
  <!-- Twitter / X Large Card -->
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="All Automation | Websites &amp; Workflow Automation">
  <meta name="twitter:description" content="Fast, reliable websites, custom PHP/MySQL portals, and workflow automation for Indian businesses.">
  <meta name="twitter:image" content="https://allautomation.in/assets/img/og-banner.jpg?v=1">
</head>
<body class="min-h-screen flex flex-col has-bottom-dock">

<header class="fixed top-0 left-0 right-0 z-50 px-3 sm:px-6 pt-3">
  <div class="max-w-7xl mx-auto liquid-glass rounded-2xl px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
    <a href="/index.php" class="flex items-center gap-2.5 font-bold text-lg tracking-tight"><img src="/assets/img/logo.png?v=emblem1" alt="All Automation Logo" width="28" height="28" decoding="async" class="h-7 w-7 rounded-lg object-contain inline-block mr-2 align-middle">
      <span class="flex flex-col leading-tight">
        <span><?= e($SITE_NAME) ?></span>
        <span class="text-[11.5px] font-medium tracking-wide text-slate-500 dark:text-slate-400 mt-0.5">Your Vision Our Technology</span>
      </span>
    </a>

    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-muted aa-pill-nav">
      <a href="/index.php#home" class="aa-nav-home is-active">Home</a>
          <a href="/index.php#services" class="hover:opacity-80">Services</a>
        <a href="/index.php#our-works">Our Works</a>
      <a href="/ai-calling.php" class="hover:opacity-80">AI Calling <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-500 font-semibold">Soon</span></a>
      <a href="/domains.php" class="hover:opacity-80">Domains <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-500 font-semibold">Soon</span></a>
  <a href="/#comparison" class="text-sm font-medium hover:text-cyan-500 transition">Why Us</a>

      <a href="/roi.php" class="hover:opacity-80">ROI Calculator</a>
      <a href="/index.php#faq" class="hover:opacity-80">FAQ</a>
      <a href="/about.php" class="hover:opacity-80">About</a>
      <a href="/index.php#contact" class="hover:opacity-80">Contact</a>
    </nav>

    <div class="flex items-center gap-2">
      <button type="button" onclick="toggleTheme()" class="liquid-glass rounded-xl px-2.5 py-2 text-xs cursor-pointer" title="Toggle Dark / Light Theme" aria-label="Toggle Theme">
        <span class="theme-icon-sun hidden">☀️</span>
        <span class="theme-icon-moon">🌙</span>
      </button>

      <?php if (isLoggedIn()): ?>
        <a href="<?= isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php' ?>" class="hidden sm:inline-block btn-primary text-xs px-4 py-2 rounded-xl"><span style="color:#ffffff !important;">Dashboard</span></a>
      <?php else: ?>
        <a href="/login.php" class="hidden sm:inline-block liquid-glass text-xs font-semibold px-4 py-2 rounded-xl">Login</a>
      <?php endif; ?>

      <button type="button" id="mobileMenuBtn" aria-controls="mobileNav" aria-expanded="false" onclick="window.aaToggleMobileMenu()" class="md:hidden liquid-glass rounded-xl px-3 py-2 text-xs cursor-pointer" aria-label="Menu">☰</button>
    </div>
  </div>
</header>

<!-- Bulletproof Mobile Menu -->
<div id="mobileNav" onclick="if(event.target === this) window.aaToggleMobileMenu();" style="display:none;position:fixed;inset:0;width:100vw;height:100vh;z-index:2147483647;background:rgba(15,23,42,0.5);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);align-items:center;justify-content:center;padding:16px;box-sizing:border-box;">
  <div id="mobileNavCard" style="width:100%;max-width:340px;max-height:85vh;overflow-y:auto;background:#ffffff;color:#0f172a;border-radius:24px;padding:20px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.4);box-sizing:border-box;border:1px solid rgba(226,232,240,0.9);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:12px;margin-bottom:8px;border-bottom:1px solid #e2e8f0;">
      <span style="font-size:15px;font-weight:700;">Menu</span>
      <button type="button" onclick="window.aaToggleMobileMenu()" aria-label="Close Menu" style="width:32px;height:32px;border-radius:50%;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;font-size:18px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <nav style="display:flex;flex-direction:column;gap:4px;text-align:center;font-size:14px;font-weight:500;">
      <a href="/index.php#home" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">Home</a>
      <a href="/index.php#services" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">Services</a>
      <a href="/index.php#our-works" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">Our Works</a>
      <a href="/ai-calling.php" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px;">AI Calling <span style="font-size:10px;padding:2px 6px;border-radius:4px;background:rgba(245,158,11,0.2);color:#d97706;font-weight:600;">Soon</span></a>
      <a href="/domains.php" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px;">Domains <span style="font-size:10px;padding:2px 6px;border-radius:4px;background:rgba(245,158,11,0.2);color:#d97706;font-weight:600;">Soon</span></a>
      <a href="/#comparison" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">Why Us</a>
      <a href="/roi.php" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">ROI Calculator</a>
      <a href="/index.php#faq" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">FAQ</a>
      <a href="/about.php" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">About</a>
      <a href="/index.php#contact" onclick="window.aaToggleMobileMenu()" style="padding:10px;border-radius:10px;text-decoration:none;display:block;">Contact</a>
    </nav>
    <div style="padding-top:12px;margin-top:8px;border-top:1px solid #e2e8f0;">
      <?php if (isLoggedIn()): ?>
        <a href="<?= isAdmin() ? '/admin/dashboard.php' : '/user/dashboard.php' ?>" style="display:block;width:100%;text-align:center;padding:10px;border-radius:12px;background:#0f172a !important;color:#ffffff !important;font-size:13px;font-weight:600;text-decoration:none;"><span style="color:#ffffff !important;">Dashboard</span></a>
      <?php else: ?>
        <a href="/login.php" style="display:block;width:100%;text-align:center;padding:10px;border-radius:12px;background:#0f172a !important;color:#ffffff !important;font-size:13px;font-weight:600;text-decoration:none;"><span style="color:#ffffff !important;">Client / Admin Login</span></a>
      <?php endif; ?>
    </div>
  </div>
</div>

<script id="aaMobileMenuInit">
window.aaToggleMobileMenu = function() {
  var wrap = document.getElementById("mobileNav");
  var card = document.getElementById("mobileNavCard");
  if (!wrap || !card) return;
  if (wrap.parentElement !== document.body) document.body.appendChild(wrap);
  var isDark = document.documentElement.classList.contains("dark") || document.documentElement.getAttribute("data-theme") === "dark";
  card.style.background = isDark ? "#0f172a" : "#ffffff";
  card.style.color = isDark ? "#f8fafc" : "#0f172a";
  card.style.borderColor = isDark ? "rgba(255,255,255,0.15)" : "rgba(226,232,240,0.9)";
  card.querySelectorAll("nav a").forEach(function(a) {
    a.style.color = isDark ? "#f8fafc" : "#0f172a";
  });
  var willOpen = (wrap.style.display === "none" || wrap.style.display === "");
  wrap.style.display = willOpen ? "flex" : "none";
  document.body.style.overflow = willOpen ? "hidden" : "";
};
window.toggleMobileNav = window.aaToggleMobileMenu;
</script>



<main class="flex-1 pt-24">
