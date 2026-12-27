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
    <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=emblem1">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=emblem1">
<link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=<?= @filemtime(__DIR__ . "/../assets/css/aa-master-theme.css") ?: time() ?>">
<script src="/assets/js/star-rain.js?v=<?= @filemtime(__DIR__ . "/../assets/js/star-rain.js") ?: time() ?>" defer></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Noto+Sans+Devanagari:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen flex flex-col has-bottom-dock">

<?php if ($currentAdminPage !== 'login.php'): ?>
<header class="sticky top-0 z-50 px-3 sm:px-6 pt-3">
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
      <a href="/admin/invoices.php" class="<?= $currentAdminPage==='invoices.php'?'text-white':'' ?> hover:opacity-80">Invoices</a>
      <a href="/admin/services.php" class="block py-1.5">Services</a>
    <a href="/admin/faqs.php" class="block py-1.5">FAQs</a>
      <a href="/admin/tickets.php" class="<?= $currentAdminPage==='tickets.php'?'text-white':'' ?> hover:opacity-80">Tickets</a>
      <a href="/admin/domain-orders.php" class="px-3 py-1.5 rounded-xl transition hover:bg-white/20 <?= basename($_SERVER["PHP_SELF"])==="domain-orders.php" ? "bg-white/40 font-semibold" : "" ?>">Domain Orders</a>
      <a href="/admin/settings.php" class="<?= $currentAdminPage==='settings.php'?'text-white':'' ?> hover:opacity-80">Settings</a>
      <a href="/admin/database.php" class="<?= $currentAdminPage==='database.php'?'text-white':'' ?> hover:opacity-80">Database</a>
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

  <div id="mobileNav" class="hidden md:hidden max-w-7xl mx-auto mt-2 liquid-glass rounded-2xl p-4 space-y-2 text-xs font-semibold">
    <a href="/admin/works.php" onclick="window.aaToggleMobileMenu()" class="block py-2 px-3 rounded-xl hover:bg-white/10 transition">Our Works</a>
    <a href="/admin/dashboard.php" class="block py-1.5">Dashboard</a>
    <a href="/admin/leads.php" class="block py-1.5">Leads</a>
    <a href="/admin/messages.php" class="block py-1.5">Messages</a>
    <a href="/admin/projects.php" class="block py-1.5">Projects</a>
    <a href="/admin/invoices.php" class="block py-1.5">Invoices</a>
    <a href="/admin/services.php" class="block py-1.5">Services</a>
    <a href="/admin/faqs.php" class="block py-1.5">FAQs</a>
      <a href="/admin/tickets.php" class="block py-1.5">Tickets</a>
    <a href="/admin/domain-orders.php" class="block py-1.5">Domain Orders</a>
    <a href="/admin/settings.php" class="block py-1.5">Settings</a>
        <a href="/admin/database.php" class="block py-1.5">Database</a>
    <a href="/admin/logout.php" class="block py-1.5 text-red-400">Logout</a>
  </div>
</header>
<?php endif; ?>

<main class="flex-1">

<script id="aaAdminMobileMenuInit">
window.aaToggleMobileMenu = function() {
  var nav = document.getElementById("mobileNav") || document.getElementById("adminMobileNav");
  if (!nav) return;
  var willOpen = !nav.classList.contains("is-open");
  if (willOpen) {
    nav.classList.remove("hidden");
    nav.classList.add("is-open");
    nav.style.setProperty("display", "block", "important");
    nav.style.setProperty("pointer-events", "auto", "important");
  } else {
    nav.classList.remove("is-open");
    nav.classList.add("hidden");
    nav.style.setProperty("display", "none", "important");
  }
};
window.toggleMobileNav = window.aaToggleMobileMenu;
</script>
