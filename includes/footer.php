</main>

<?php
$ft_site_name  = function_exists('get_setting') ? get_setting('site_name', $SITE_NAME ?? 'All Automation') : ($SITE_NAME ?? 'All Automation');
$ft_email      = function_exists('get_setting') ? get_setting('business_email', '') : '';
$ft_whatsapp   = function_exists('get_setting') ? preg_replace('/\D+/', '', get_setting('whatsapp_number', $WHATSAPP_NUM ?? '')) : preg_replace('/\D+/', '', $WHATSAPP_NUM ?? '');
$ft_phone      = function_exists('get_setting') ? get_setting('contact_phone', '') : '';
$ft_location   = function_exists('get_setting') ? get_setting('location', '') : '';
$ft_tagline    = function_exists('get_setting') ? get_setting('footer_tagline', 'Websites, custom PHP/MySQL portals & workflow automation for Indian teams.') : 'Websites, custom PHP/MySQL portals & workflow automation for Indian teams.';
$ft_copyright  = function_exists('get_setting') ? get_setting('footer_copyright', '© ' . date('Y') . ' ' . $ft_site_name . '. All rights reserved.') : ('© ' . date('Y') . ' ' . $ft_site_name . '. All rights reserved.');

$ft_socials = [
    'Instagram' => function_exists('get_setting') ? trim(get_setting('social_instagram', '')) : '',
    'Facebook'  => function_exists('get_setting') ? trim(get_setting('social_facebook', '')) : '',
    'WhatsApp'  => function_exists('get_setting') ? trim(get_setting('social_whatsapp_link', '')) : '',
    'Telegram'  => function_exists('get_setting') ? trim(get_setting('social_telegram', '')) : '',
    'YouTube'   => function_exists('get_setting') ? trim(get_setting('social_youtube', '')) : '',
    'LinkedIn'  => function_exists('get_setting') ? trim(get_setting('social_linkedin', '')) : '',
    'Google'    => function_exists('get_setting') ? trim(get_setting('social_gbp', '')) : '',
    'X'         => function_exists('get_setting') ? trim(get_setting('social_twitter', '')) : '',
];
if ($ft_socials['WhatsApp'] === '' && $ft_whatsapp !== '') {
    $ft_socials['WhatsApp'] = 'https://wa.me/' . $ft_whatsapp;
}
$ft_socials = array_filter($ft_socials, fn($url) => $url !== '' && $url !== '#');
?>

<footer class="w-full mt-10 px-3 sm:px-6 pb-5">
  <div class="liquid-glass rounded-2xl px-6 py-6 sm:px-10 sm:py-7 w-full">
    <!-- Full-Width Spread Layout -->
    <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-8 w-full">
      
      <!-- Brand (Left) -->
      <div class="space-y-2 md:max-w-sm">
        <a href="/index.php" class="text-lg font-extrabold tracking-tight inline-block"><?= e($ft_site_name) ?></a>
        <?php if ($ft_tagline !== ''): ?>
          <p class="text-sm text-muted leading-relaxed"><?= e($ft_tagline) ?></p>
        <?php endif; ?>
        <?php if ($ft_location !== ''): ?>
          <p class="text-xs text-muted opacity-80"><?= e($ft_location) ?></p>
        <?php endif; ?>
      </div>

      <!-- Quick Links (Center) -->
      <div class="space-y-2.5">
        <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Quick Links</h4>
        <ul class="grid grid-cols-2 gap-x-8 gap-y-2 text-sm">
          <li><a href="/index.php#services" class="hover:underline">Services</a></li>
          <li><a href="/ai-calling.php" class="hover:underline inline-flex items-center gap-1.5">AI Calling <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-500 font-semibold">Soon</span></a></li>
          <li><a href="/roi.php" class="hover:underline">ROI Calculator</a></li>
          <li><a href="/team.php" class="hover:underline">Our Team</a></li>
          <li><a href="/login.php" class="hover:underline">Client Login</a></li>
          <li><a href="/admin/login.php" class="hover:underline">Admin Login</a></li>
        </ul>
      </div>

      <!-- Contact & Connect (Right Edge) -->
      <div class="space-y-2.5 md:text-right">
        <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Contact &amp; Connect</h4>
        <div class="text-sm text-muted space-y-1">
          <?php if ($ft_email !== ''): ?>
            <div>Email: <a href="mailto:<?= e($ft_email) ?>" class="hover:underline text-current font-medium"><?= e($ft_email) ?></a></div>
          <?php endif; ?>
          <?php if ($ft_phone !== ''): ?>
            <div>Phone: <a href="tel:<?= e(preg_replace('/\s+/', '', $ft_phone)) ?>" class="hover:underline text-current font-medium"><?= e($ft_phone) ?></a></div>
          <?php endif; ?>
        </div>
        <div class="flex flex-wrap items-center md:justify-end gap-2 pt-1">
          <a href="/index.php#contact" class="btn-primary px-4 py-1.5 rounded-lg text-xs font-semibold">Book Call</a>
          <?php foreach ($ft_socials as $label => $url): ?>
            <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="liquid-glass px-3.5 py-1.5 rounded-lg text-xs font-medium"><?= e($label) ?></a>
          <?php endforeach; ?>
        </div>
      </div>

    </div>

    <!-- Bottom Bar (right padding so Back to Top button doesn't overlap) -->
    <div class="mt-6 pt-4 border-t border-black/10 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-muted sm:pr-12">
      <div><?= e($ft_copyright) ?></div>
      <div class="flex items-center gap-5">
        <a href="/privacy.php" class="hover:underline">Privacy Policy</a>
        <a href="/terms.php" class="hover:underline">Terms of Service</a>
      </div>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js?v=17" defer></script>
<?php require_once __DIR__ . '/bottom_nav.php'; ?>
<script type="module" src="/assets/js/light-aurora.js?v=6"></script>
<script type="module" src="/assets/js/dark-3d-engine.js?v=6"></script>
<!-- Back to Top Button -->
<button id="aa-back-to-top" type="button" aria-label="Back to top" title="Back to top"
  class="fixed bottom-6 right-6 z-50 hidden h-10 w-10 items-center justify-center rounded-full border border-slate-300/60 bg-white/80 text-slate-800 shadow-lg backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:bg-cyan-500 hover:text-white dark:border-white/20 dark:bg-slate-900/80 dark:text-cyan-400 dark:hover:bg-cyan-400 dark:hover:text-slate-950 cursor-pointer">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
    <path stroke-linecap="round" stroke-linejoin="round" d="M5 15l7-7 7 7" />
  </svg>
</button>
<script>
(function () {
  var btn = document.getElementById('aa-back-to-top');
  if (!btn) return;
  window.addEventListener('scroll', function () {
    if (window.scrollY > 250) {
      btn.classList.remove('hidden');
      btn.classList.add('flex');
    } else {
      btn.classList.add('hidden');
      btn.classList.remove('flex');
    }
  });
  btn.addEventListener('click', function () {
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
})();
</script>
  <script src="/assets/js/aa-analytics.js?v=1" defer></script>
</body>
</html>
<div class="text-center py-3 text-xs opacity-85">
  <a href="tel:+919257796174" class="underline hover:opacity-100">Call +91-9257796174</a>
  <span class="mx-2">·</span>
  <span>Mon–Sat, 10:00–19:00 IST</span>
</div>
