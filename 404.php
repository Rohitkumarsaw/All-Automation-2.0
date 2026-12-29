<?php
http_response_code(404);
require_once __DIR__ . '/config/config.php';
$PAGE_TITLE = '404 Page Not Found | All Automation';
$PAGE_DESC  = 'The page you are looking for could not be found. Return to All Automation homepage or explore our services.';
include __DIR__ . '/includes/header.php';
?>
<main class="max-w-3xl mx-auto px-4 sm:px-6 pt-32 pb-20 text-center">
  <div class="liquid-glass rounded-3xl p-8 sm:p-12">
    <p class="text-sm font-semibold uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Error 404</p>
    <h1 class="text-4xl sm:text-5xl font-bold tracking-tight mb-4">Page Not Found</h1>
    <p class="text-base text-slate-600 dark:text-slate-300 mb-8">
      The page you requested does not exist or may have been moved.
    </p>
    <div class="flex flex-wrap justify-center gap-3">
      <a href="/index.php" class="px-5 py-2.5 rounded-xl bg-black text-white dark:bg-white dark:text-black text-sm font-semibold">Go to Homepage</a>
      <a href="/services.php" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-white/20 text-sm font-medium">View Services</a>
      <a href="/index.php#contact" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-white/20 text-sm font-medium">Contact Us</a>
    </div>
  </div>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
