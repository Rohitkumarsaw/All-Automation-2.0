<?php
require_once __DIR__ . '/config/config.php';

$brandName   = getSetting('about_brand_name', 'ALL AUTOMATION');
$tagline     = getSetting('about_tagline', 'Your Vision, Our Technology');
$intro       = getSetting('about_intro', 'All Automation is an AI-first software, custom web/app development, and business automation agency headquartered in Patna, Bihar, India — serving businesses across India and globally.');
$mission     = getSetting('about_mission', 'We help growing businesses replace repetitive manual work with fast custom websites, PHP/MySQL portals, Android mobile apps, AI calling agents, and WhatsApp workflow automation.');
$founderName = getSetting('about_founder_name', 'Raju Mehra');
$founderRole = getSetting('about_founder_role', 'Founder');
$founderBio  = getSetting('about_founder_bio', 'Leading product architecture, automation systems, and client solutions at All Automation.');
$website     = getSetting('about_website', 'https://allautomation.in');
$email       = getSetting('about_email', 'contact@allautomation.in');
$phone       = getSetting('about_phone', '');
$location    = getSetting('about_location', 'Patna, Bihar, India');
$serviceArea = getSetting('about_service_area', 'Patna, Bihar, India & Global');

$PAGE_TITLE = 'About ' . $brandName . ' | Custom Web, Apps & AI Automation';
$PAGE_DESC  = $intro;
include __DIR__ . '/includes/header.php';
?>
<main class="max-w-5xl mx-auto px-4 sm:px-6 pt-32 pb-20">
  <section class="liquid-glass rounded-3xl p-8 sm:p-12 mb-8">
    <p class="text-xs font-semibold uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2"><?= htmlspecialchars($tagline) ?></p>
    <h1 class="text-3xl sm:text-5xl font-bold tracking-tight mb-5">About <?= htmlspecialchars($brandName) ?></h1>
    <p class="text-base sm:text-lg text-slate-700 dark:text-slate-300 leading-relaxed mb-4"><?= nl2br(htmlspecialchars($intro)) ?></p>
    <p class="text-sm sm:text-base text-slate-600 dark:text-slate-400 leading-relaxed"><?= nl2br(htmlspecialchars($mission)) ?></p>
  </section>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <section class="liquid-glass rounded-2xl p-6 sm:p-8">
      <h2 class="text-xl font-semibold mb-3">Leadership</h2>
      <p class="text-lg font-bold"><?= htmlspecialchars($founderName) ?></p>
      <p class="text-sm text-slate-500 dark:text-slate-400 mb-3"><?= htmlspecialchars($founderRole) ?> &mdash; <?= htmlspecialchars($brandName) ?></p>
      <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed"><?= nl2br(htmlspecialchars($founderBio)) ?></p>
    </section>

    <section class="liquid-glass rounded-2xl p-6 sm:p-8">
      <h2 class="text-xl font-semibold mb-3">Verified Contact Information</h2>
      <ul class="space-y-2 text-sm text-slate-600 dark:text-slate-300">
        <li><strong>Brand:</strong> <?= htmlspecialchars($brandName) ?></li>
        <li><strong>Website:</strong> <a href="<?= htmlspecialchars($website) ?>" class="underline hover:opacity-80"><?= htmlspecialchars($website) ?></a></li>
        <li><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($email) ?>" class="underline hover:opacity-80"><?= htmlspecialchars($email) ?></a></li>
        <?php if (!empty($phone) && $phone !== '+91'): ?>
          <li><strong>Phone:</strong> <a href="tel:<?= htmlspecialchars(preg_replace('/\s+/', '', $phone)) ?>" class="underline hover:opacity-80"><?= htmlspecialchars($phone) ?></a></li>
        <?php endif; ?>
        <li><strong>Location:</strong> <?= htmlspecialchars($location) ?></li>
        <li><strong>Service Area:</strong> <?= htmlspecialchars($serviceArea) ?></li>
      </ul>
    </section>
  </div>

  <div class="flex flex-wrap gap-3">
    <a href="/services.php" class="btn-primary px-5 py-2.5 rounded-xl text-sm font-semibold inline-block transition hover:opacity-90" style="text-decoration:none;">Explore Our Services &rarr;</a>
    <a href="/index.php#contact" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-white/20 text-sm font-medium">Contact Us</a>
  </div>
</main>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://allautomation.in/" },
        { "@type": "ListItem", "position": 2, "name": "About", "item": "https://allautomation.in/about.php" }
      ]
    },
    {
      "@type": "Person",
      "name": <?= json_encode($founderName) ?>,
      "jobTitle": <?= json_encode($founderRole) ?>,
      "worksFor": { "@id": "https://allautomation.in/#organization" }
    }
  ]
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
