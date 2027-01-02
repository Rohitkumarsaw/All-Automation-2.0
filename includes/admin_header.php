<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
if (!isset($PAGE_TITLE)) $PAGE_TITLE = 'Admin Panel — ' . $SITE_NAME;
$currentAdminPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($PAGE_TITLE) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>tailwind.config = { darkMode: 'class' };</script>
  <link rel="stylesheet" href="/assets/css/style.css?v=<?= @filemtime(__DIR__ . "/../assets/css/style.css") ?: time() ?>">
  <link rel="icon" type="image/x-icon" href="/favicon.ico">
  <link rel="icon" type="image/png" sizes="48x48" href="/favicon-48x48.png">
  <link rel="icon" type="image/png" sizes="192x192" href="/favicon-192x192.png">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=<?= @filemtime(__DIR__ . "/../assets/css/aa-master-theme.css") ?: time() ?>">
<script src="/assets/js/star-rain.js?v=<?= @filemtime(__DIR__ . "/../assets/js/star-rain.js") ?: time() ?>" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen flex flex-col has-bottom-dock">

<?php if ($currentAdminPage !== 'login.php'): ?>
<header class="fixed top-0 left-0 right-0 z-50 px-3 sm:px-6 pt-3">
  <div class="max-w-7xl mx-auto liquid-glass rounded-2xl px-4 sm:px-6 py-3 flex items-center justify-between gap-4">
    <a href="/admin/dashboard.php" class="flex items-center gap-2.5 font-bold text-base tracking-tight"><img src="/assets/img/logo.png?v=emblem1" alt="Logo" class="h-7 w-7 rounded-lg object-contain inline-block mr-2 align-middle">
      <span class="flex flex-col leading-tight">
        <span class="flex items-center gap-1.5"><?= e($SITE_NAME) ?> <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400">Admin</span></span>
        <span class="text-[11.5px] font-medium tracking-wide text-slate-500 dark:text-slate-400 mt-0.5">Your Vision Our Technology</span>
      </span>
    </a>

    <nav class="hidden md:flex items-center gap-5 text-xs font-semibold text-muted aa-pill-nav">
      <a href="/admin/dashboard.php" class="<?= $currentAdminPage==='dashboard.php'?'text-white':'' ?> hover:opacity-80">Dashboard</a>
      <a href="/admin/leads.php" class="<?= $currentAdminPage==='leads.php'?'text-white':'' ?> hover:opacity-80">Leads</a>
      <a href="/admin/messages.php" class="<?= $currentAdminPage==='messages.php'?'text-white':'' ?> hover:opacity-80">Messages</a>
      <a href="/admin/projects.php" class="<?= $currentAdminPage==='projects.php'?'text-white':'' ?> hover:opacity-80">Projects</a>
      <a href="/admin/works.php">Our Works</a>
      <a href="/admin/feedbacks.php" class="<?= $currentAdminPage==='feedbacks.php'?'text-white':'' ?> hover:opacity-80">Feedbacks</a>
      <a href="/admin/invoices.php" class="<?= $currentAdminPage==='invoices.php'?'text-white':'' ?> hover:opacity-80">Invoices</a>
      <a href="/admin/services.php" class="block py-1.5">Services</a>
    <a href="/admin/faqs.php" class="block py-1.5">FAQs</a>
      <a href="/admin/tickets.php" class="<?= $currentAdminPage==='tickets.php'?'text-white':'' ?> hover:opacity-80">Tickets</a>
      <a href="/admin/domain-orders.php" class="px-3 py-1.5 rounded-xl transition hover:bg-white/20 <?= basename($_SERVER["PHP_SELF"])==="domain-orders.php" ? "bg-white/40 font-semibold" : "" ?>">Domain Orders</a>
      <a href="/admin/about.php" class="<?= $currentAdminPage==='about.php'?'text-white':'' ?> hover:opacity-80">About</a>
      <a href="/admin/settings.php" class="<?= $currentAdminPage==='settings.php'?'text-white':'' ?> hover:opacity-80">Settings</a>
      <a href="/admin/database.php" class="<?= $currentAdminPage==='database.php'?'text-white':'' ?> hover:opacity-80">Database</a>
      <a href="/admin/updates.php" class="<?= $currentAdminPage==='updates.php'?'text-white':'' ?> hover:opacity-80">Updates</a>
    </nav>

    <div class="flex items-center gap-2 shrink-0">
      <button type="button" onclick="toggleTheme()" class="liquid-glass rounded-xl px-2.5 py-2 text-xs cursor-pointer" title="Toggle Theme">
        <span class="theme-icon-sun hidden">☀️</span>
        <span class="theme-icon-moon">🌙</span>
      </button>
      <a href="/admin/logout.php" class="hidden md:inline-flex liquid-glass text-xs font-semibold text-red-400 px-3.5 py-2 rounded-xl shrink-0">Logout</a>
      <button type="button" onclick="window.aaToggleMobileMenu()" class="md:hidden liquid-glass rounded-xl px-3 py-2 text-xs cursor-pointer">☰</button>
    </div>
  </div>

</header>
<?php endif; ?>

<main class="flex-1 pt-24">


<!-- Bulletproof Admin Mobile Menu -->
<div id="mobileNav" onclick="if(event.target === this) window.aaToggleMobileMenu();" style="display:none;position:fixed;inset:0;width:100vw;height:100vh;z-index:2147483647;background:rgba(15,23,42,0.5);-webkit-backdrop-filter:blur(8px);backdrop-filter:blur(8px);align-items:center;justify-content:center;padding:16px;box-sizing:border-box;">
  <div id="mobileNavCard" style="width:100%;max-width:340px;max-height:85vh;overflow-y:auto;background:#ffffff;color:#0f172a;border-radius:24px;padding:20px;box-shadow:0 25px 50px -12px rgba(0,0,0,0.4);box-sizing:border-box;border:1px solid rgba(226,232,240,0.9);">
    <div style="display:flex;align-items:center;justify-content:space-between;padding-bottom:12px;margin-bottom:8px;border-bottom:1px solid #e2e8f0;">
      <span style="font-size:15px;font-weight:700;">Admin Menu</span>
      <button type="button" onclick="window.aaToggleMobileMenu()" aria-label="Close Menu" style="width:32px;height:32px;border-radius:50%;border:1px solid #cbd5e1;background:#f8fafc;color:#0f172a;font-size:18px;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;">&times;</button>
    </div>
    <nav style="display:flex;flex-direction:column;gap:4px;text-align:center;font-size:14px;font-weight:500;">
      <a href="/admin/dashboard.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Dashboard</a>
      <a href="/admin/leads.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Leads</a>
      <a href="/admin/messages.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Messages</a>
      <a href="/admin/projects.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Projects</a>
      <a href="/admin/works.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Our Works</a>
      <a href="/admin/feedbacks.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Feedbacks</a>
      <a href="/admin/invoices.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Invoices</a>
      <a href="/admin/services.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Services</a>
      <a href="/admin/faqs.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">FAQs</a>
      <a href="/admin/tickets.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Tickets</a>
      <a href="/admin/domain-orders.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Domain Orders</a>
      <a href="/admin/about.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">About</a>
      <a href="/admin/settings.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Settings</a>
      <a href="/admin/database.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">Database</a>
      <a href="/admin/updates.php" style="padding:9px;border-radius:10px;text-decoration:none;display:block;">About &amp; Updates</a>
    </nav>
    <div style="padding-top:12px;margin-top:8px;border-top:1px solid #e2e8f0;">
      <a href="/admin/logout.php" style="display:block;width:100%;text-align:center;padding:10px;border-radius:12px;background:#ef4444 !important;color:#ffffff !important;font-size:13px;font-weight:600;text-decoration:none;"><span style="color:#ffffff !important;">Logout</span></a>
    </div>
  </div>
</div>

<script id="aaAdminMobileMenuInit">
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
