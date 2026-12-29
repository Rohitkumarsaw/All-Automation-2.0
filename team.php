<?php
// Load config if available so header/footer helpers (e(), getSetting(), etc.) work without fatal errors
foreach (['config/config.php', 'config/db.php', 'includes/config.php', 'includes/functions.php'] as $inc) {
    if (file_exists($inc)) {
        require_once $inc;
    }
}
$pageTitle = 'Our Team Members | All Automation';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <meta name="description" content="Meet the team behind All Automation (allautomation.in), led by Founder Raju Mehra, building custom software, mobile apps, and AI workflow automation.">
  <link rel="canonical" href="https://allautomation.in/team.php">
  <script src="https://cdn.tailwindcss.com"></script>
  <?php if (file_exists('assets/css/aa-master-theme.css')): ?>
    <link rel="stylesheet" href="/assets/css/aa-master-theme.css?v=91">
  <?php endif; ?>
  <script>
    tailwind.config = { darkMode: 'class' };
    (function() {
      const saved = localStorage.getItem('aa_theme') || localStorage.getItem('theme') || 'light';
      document.documentElement.setAttribute('data-theme', saved);
      if (saved === 'dark') document.documentElement.classList.add('dark');
      else document.documentElement.classList.remove('dark');
    })();
  </script>
  <link rel="icon" type="image/png" href="/assets/img/favicon.png?v=emblem1">
  <link rel="shortcut icon" type="image/png" href="/assets/img/favicon.png?v=emblem1">
  <link rel="apple-touch-icon" href="/assets/img/favicon.png?v=emblem1">
</head>
<body class="bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 min-h-screen flex flex-col">

<?php
if (file_exists('includes/header.php')) {
    include 'includes/header.php';
} elseif (file_exists('header.php')) {
    include 'header.php';
}
?>

<main class="flex-1 py-20 px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto w-full">
  <div class="text-center max-w-2xl mx-auto mb-14">
    <span class="inline-block px-4 py-1.5 rounded-full text-xs font-semibold tracking-wide uppercase bg-cyan-500/10 text-cyan-700 dark:text-cyan-400 border border-cyan-500/20 mb-4">
      Core Principals &amp; Engineering Crew
    </span>
    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight mb-4 text-slate-900 dark:text-white">
      Meet Our Team Members
    </h1>
    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300">
      We build practical websites, custom PHP/MySQL portals, and workflow automation for growing businesses and institutions in India.
    </p>
  </div>

  <?php
  $teamMembers = [
      [
          'name' => 'Raju Mehra',
          'role' => 'CO & Founder',
          'initials' => 'RM',
          'bio' => 'Leads company vision, client partnerships, and business strategy for All Automation in Patna and across India.',
          'badge' => 'Leadership',
          'gradient' => 'from-cyan-500 to-blue-600',
      ],
      [
          'name' => 'Piyush Kumar',
          'role' => 'Manager',
          'initials' => 'PK',
          'bio' => 'Manages project timelines, client coordination, quality checks, and smooth delivery across every engagement.',
          'badge' => 'Operations',
          'gradient' => 'from-purple-500 to-indigo-600',
      ],
      [
          'name' => 'Rohit Kumar',
          'role' => 'Full-Stack Developer',
          'initials' => 'RK',
          'bio' => 'Architects and develops custom web applications, PHP/MySQL portals, mobile apps, and automation workflows.',
          'badge' => 'Engineering',
          'gradient' => 'from-emerald-500 to-cyan-600',
      ],
  ];
  ?>

  <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <?php foreach ($teamMembers as $member): ?>
      <div class="liquid-glass rounded-3xl p-6 sm:p-8 border border-slate-200 dark:border-white/10 bg-white/80 dark:bg-slate-900/60 backdrop-blur-xl shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col items-center text-center">
        <div class="h-20 w-20 rounded-2xl bg-gradient-to-br <?= $member['gradient'] ?> flex items-center justify-center text-white text-2xl font-bold shadow-md mb-5">
          <?= htmlspecialchars($member['initials']) ?>
        </div>
        <span class="inline-block px-3 py-1 rounded-full text-[11px] font-medium bg-slate-100 text-slate-700 dark:bg-white/10 dark:text-cyan-300 mb-3">
          <?= htmlspecialchars($member['badge']) ?>
        </span>
        <h2 class="text-xl font-bold mb-1 text-slate-900 dark:text-white"><?= htmlspecialchars($member['name']) ?></h2>
        <p class="text-sm font-semibold text-cyan-700 dark:text-cyan-400 mb-3"><?= htmlspecialchars($member['role']) ?></p>
        <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
          <?= htmlspecialchars($member['bio']) ?>
        </p>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="mt-14 text-center">
    <a href="/index.php" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold bg-slate-900 text-white dark:bg-cyan-500 dark:text-slate-950 hover:opacity-90 transition">
      ← Back to Home
    </a>
  </div>
</main>

<?php
if (file_exists('includes/footer.php')) {
    include 'includes/footer.php';
} elseif (file_exists('footer.php')) {
    include 'footer.php';
}
?>
</body>
</html>
