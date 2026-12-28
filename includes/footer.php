</main>

<?php
$ft_site_name  = function_exists('get_setting') ? get_setting('site_name', $SITE_NAME ?? 'All Automation') : ($SITE_NAME ?? 'All Automation');
$ft_email      = function_exists('get_setting') ? get_setting('business_email', '') : '';
$ft_whatsapp   = function_exists('get_setting') ? preg_replace('/\D+/', '', get_setting('whatsapp_number', $WHATSAPP_NUM ?? '')) : preg_replace('/\D+/', '', $WHATSAPP_NUM ?? '');
$ft_phone      = function_exists('get_setting') ? get_setting('contact_phone', '') : '';
$ft_location   = function_exists('get_setting') ? get_setting('location', '') : '';
$ft_hours      = function_exists('get_setting') ? get_setting('office_hours', '') : '';
$ft_gstin      = function_exists('get_setting') ? get_setting('gstin_udyam', '') : '';
$ft_tagline    = function_exists('get_setting') ? get_setting('footer_tagline', 'Practical websites, custom PHP/MySQL portals, and workflow automation for growing businesses and institutions in India.') : 'Practical websites, custom PHP/MySQL portals, and workflow automation for growing businesses and institutions in India.';
$ft_note       = function_exists('get_setting') ? get_setting('footer_note', '') : '';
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
// Agar WhatsApp channel URL khali ho par WhatsApp number ho, to direct wa.me link dikhao
if ($ft_socials['WhatsApp'] === '' && $ft_whatsapp !== '') {
    $ft_socials['WhatsApp'] = 'https://wa.me/' . $ft_whatsapp;
}
$ft_socials = array_filter($ft_socials, fn($url) => $url !== '' && $url !== '#');
?>

<footer class="w-full mt-16 px-3 sm:px-6 pb-8">
  <div class="liquid-glass rounded-3xl p-6 sm:p-10 space-y-8">
    <!-- Top Mini CTA Strip -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-6 border-b border-black/10 dark:border-white/10">
      <div>
        <h3 class="text-lg sm:text-xl font-bold tracking-tight">Ready to automate your workflow?</h3>
        <p class="text-xs sm:text-sm text-muted mt-1">Fast, reliable websites, custom PHP/MySQL portals &amp; automation built for Indian teams.</p>
      </div>
      <div class="flex flex-wrap gap-3">
        <a href="/index.php#contact" class="btn-primary px-5 py-2.5 rounded-xl text-xs font-semibold">Book Free Consultation</a>
        <?php if ($ft_whatsapp !== ''): ?>
          <a href="https://wa.me/<?= e($ft_whatsapp) ?>?text=Hi%20<?= rawurlencode($ft_site_name) ?>%2C%20I%20would%20like%20to%20discuss%20a%20project." target="_blank" rel="noopener" class="liquid-glass px-5 py-2.5 rounded-xl text-xs font-semibold">WhatsApp Us</a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Main 4-Column Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 text-sm">
      <!-- Brand -->
      <div class="space-y-3">
        <a href="/index.php" class="text-lg font-extrabold tracking-tight inline-block"><?= e($ft_site_name) ?></a>
        <?php if ($ft_tagline !== ''): ?>
          <p class="text-xs text-muted leading-relaxed"><?= e($ft_tagline) ?></p>
        <?php endif; ?>
        <?php if ($ft_location !== '' || $ft_hours !== '' || ($ft_gstin !== '' && stripos($ft_gstin, 'Add GSTIN') === false)): ?>
          <div class="text-xs text-muted space-y-1 pt-1">
            <?php if ($ft_location !== ''): ?>
              <div><?= e($ft_location) ?></div>
            <?php endif; ?>
            <?php if ($ft_hours !== ''): ?>
              <div><?= e($ft_hours) ?></div>
            <?php endif; ?>
            <?php if ($ft_gstin !== '' && stripos($ft_gstin, 'Add GSTIN') === false): ?>
              <div>GSTIN / Udyam: <?= e($ft_gstin) ?></div>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Quick Links -->
      <div class="space-y-3">
        <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Quick Links</h4>
        <ul class="space-y-2 text-xs">
          <li><a href="/index.php#services" class="hover:underline">Services &amp; Starter Plans</a></li>
          <li><a href="/ai-calling.php" class="hover:underline inline-flex items-center gap-1.5">AI Calling <span class="text-[10px] px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-500 font-semibold">Soon</span></a></li>
          <li><a href="/roi.php" class="hover:underline">ROI Calculator (Illustrative)</a></li>
          <li><a href="/playground.php" class="hover:underline">Demo Workflow Preview</a></li>
          <li><a href="/team.php" class="hover:underline">Our Team Members</a></li>
          <li><a href="/login.php" class="hover:underline">Client Portal Login</a></li>
          <li><a href="/admin/login.php" class="hover:underline">Admin Login</a></li>
</ul>
      </div>

      <!-- Contact -->
      <div class="space-y-3">
        <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Contact</h4>
        <ul class="space-y-2 text-xs text-muted">
          <?php if ($ft_email !== ''): ?>
            <li>Email: <a href="mailto:<?= e($ft_email) ?>" class="hover:underline text-current font-medium"><?= e($ft_email) ?></a></li>
          <?php endif; ?>
          <?php if ($ft_phone !== ''): ?>
            <li>Phone: <a href="tel:<?= e(preg_replace('/\s+/', '', $ft_phone)) ?>" class="hover:underline text-current font-medium"><?= e($ft_phone) ?></a></li>
          <?php endif; ?>
          <?php if ($ft_whatsapp !== ''): ?>
            <li>WhatsApp: <a href="https://wa.me/<?= e($ft_whatsapp) ?>" target="_blank" rel="noopener" class="hover:underline text-current font-medium">+<?= e($ft_whatsapp) ?></a></li>
          <?php endif; ?>
          <?php if ($ft_note !== ''): ?>
            <li class="pt-1 text-[11px] leading-relaxed"><?= e($ft_note) ?></li>
          <?php endif; ?>
        </ul>
      </div>

      <!-- Social Links -->
      <?php if (!empty($ft_socials)): ?>
        <div class="space-y-3">
          <h4 class="text-xs font-bold uppercase tracking-widest text-muted">Connect</h4>
          <div class="flex flex-wrap gap-2">
            <?php foreach ($ft_socials as $label => $url): ?>
              <a href="<?= e($url) ?>" target="_blank" rel="noopener" class="liquid-glass px-3 py-1.5 rounded-lg text-[11px] font-medium"><?= e($label) ?></a>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endif; ?>
    </div>

    <!-- Bottom Copyright Bar -->
    <div class="pt-5 border-t border-black/10 dark:border-white/10 flex flex-col sm:flex-row items-center justify-between gap-2 text-[11px] text-muted">
      <div><?= e($ft_copyright) ?></div>
      <div class="flex items-center gap-4"><a href="/privacy.php" class="hover:underline">Privacy Policy</a><a href="/terms.php" class="hover:underline">Terms of Service</a></div>
    </div>
  </div>
</footer>

<script src="/assets/js/main.js?v=17" defer></script>
<?php require_once __DIR__ . '/bottom_nav.php'; ?>
<script type="module" src="/assets/js/light-aurora.js?v=6"></script>
<script type="module" src="/assets/js/dark-3d-engine.js?v=6"></script>
<!-- Back to Top Button -->
<button id="aa-back-to-top" type="button" aria-label="Back to top" title="Back to top"
  class="fixed bottom-6 right-6 z-50 hidden h-11 w-11 items-center justify-center rounded-full border border-slate-300/60 bg-white/80 text-slate-800 shadow-lg backdrop-blur-md transition-all duration-300 hover:-translate-y-1 hover:bg-cyan-500 hover:text-white dark:border-white/20 dark:bg-slate-900/80 dark:text-cyan-400 dark:hover:bg-cyan-400 dark:hover:text-slate-950 cursor-pointer">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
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
</body>
</html>
