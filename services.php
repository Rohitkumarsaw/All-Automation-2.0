<?php
require_once __DIR__ . '/config/config.php';
$PAGE_TITLE = 'Services | Websites, Mobile Apps, CRM/ERP & AI Automation — All Automation';
$PAGE_DESC  = 'Explore All Automation services: custom website development, PHP/MySQL portals, Android mobile apps, AI calling agents, WhatsApp automation, and custom CRM/ERP software.';
include __DIR__ . '/includes/header.php';
?>
<main class="max-w-6xl mx-auto px-4 sm:px-6 pt-28 pb-16">
  <section class="liquid-glass rounded-3xl p-6 sm:p-10 mb-8">
    <p class="text-xs uppercase tracking-widest text-slate-500 dark:text-slate-400 mb-2">Our Services</p>
    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight mb-4">Custom Software &amp; Automation Services</h1>
    <p class="text-base text-slate-600 dark:text-slate-300 max-w-3xl leading-relaxed">
      We design and deploy reliable digital systems tailored to your business workflow. Every solution is built for speed, mobile usability, and straightforward daily management.
    </p>
  </section>

  <section class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
    <article class="liquid-glass rounded-2xl p-6 flex flex-col justify-between">
      <div>
        <h2 class="text-lg font-semibold mb-2">Website &amp; Portal Development</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">Fast, mobile-first business websites, school/clinic portals, and custom PHP/MySQL dashboards with admin panels and SEO-ready structure.</p>
      </div>
      <a href="/index.php#contact" class="text-sm font-medium underline">Request Consultation →</a>
    </article>

    <article class="liquid-glass rounded-2xl p-6 flex flex-col justify-between">
      <div>
        <h2 class="text-lg font-semibold mb-2">Mobile App Development</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">Custom Android and business companion apps built to connect seamlessly with your existing website, inventory, or customer database.</p>
      </div>
      <a href="/index.php#contact" class="text-sm font-medium underline">Discuss App Scope →</a>
    </article>

    <article class="liquid-glass rounded-2xl p-6 flex flex-col justify-between">
      <div>
        <h2 class="text-lg font-semibold mb-2">AI Calling &amp; Workflow Automation</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">Automate enquiry follow-ups, WhatsApp notifications, appointment reminders, and repetitive admin tasks to save hours every week.</p>
      </div>
      <a href="/ai-calling.php" class="text-sm font-medium underline">Explore AI Calling →</a>
    </article>

    <article class="liquid-glass rounded-2xl p-6 flex flex-col justify-between">
      <div>
        <h2 class="text-lg font-semibold mb-2">Custom CRM &amp; ERP Systems</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">Lead tracking, status pipelines, invoicing, billing, and role-based dashboards designed around how your team actually works.</p>
      </div>
      <a href="/playground.php" class="text-sm font-medium underline">View Workflow Preview →</a>
    </article>

    <article class="liquid-glass rounded-2xl p-6 flex flex-col justify-between">
      <div>
        <h2 class="text-lg font-semibold mb-2">Industry-Specific Solutions</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">Digital OPD &amp; clinic workflows, school student/fee portals, hotel/restaurant booking flows, and real estate lead management.</p>
      </div>
      <a href="/index.php#contact" class="text-sm font-medium underline">Book a Demo →</a>
    </article>

    <article class="liquid-glass rounded-2xl p-6 flex flex-col justify-between">
      <div>
        <h2 class="text-lg font-semibold mb-2">Domains &amp; Technical Setup</h2>
        <p class="text-sm text-slate-600 dark:text-slate-300 mb-4">Domain search, registration guidance, DNS configuration, SSL, and clean deployment for your business web presence.</p>
      </div>
      <a href="/domains.php" class="text-sm font-medium underline">Check Domains →</a>
    </article>
  </section>

  <section class="liquid-glass rounded-2xl p-6 sm:p-8 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
    <div>
      <h2 class="text-lg font-semibold">Not sure how much time automation can save?</h2>
      <p class="text-sm text-slate-600 dark:text-slate-300">Try our free ROI calculator or send us a direct message.</p>
    </div>
    <div class="flex gap-3">
      <a href="/roi.php" class="px-4 py-2.5 rounded-xl border border-slate-300 dark:border-white/20 text-sm font-medium">ROI Calculator</a>
      <a href="/index.php#contact" class="px-5 py-2.5 rounded-xl bg-black text-white dark:bg-white dark:text-black text-sm font-semibold">Start a Project</a>
    </div>
  </section>
  <section class="liquid-glass rounded-2xl p-6 sm:p-8 mt-8">
    <h2 class="text-xl font-semibold mb-4">Frequently Asked Questions</h2>
    <div class="space-y-4 text-sm text-slate-600 dark:text-slate-300">
      <div>
        <h3 class="font-semibold text-slate-900 dark:text-white mb-1">What services does All Automation offer?</h3>
        <p>We build custom websites, PHP/MySQL portals, Android mobile apps, AI calling agents, WhatsApp workflow automation, and custom CRM/ERP systems.</p>
      </div>
      <div>
        <h3 class="font-semibold text-slate-900 dark:text-white mb-1">Do you work with businesses across India?</h3>
        <p>Yes. All Automation is headquartered in Patna, Bihar and serves businesses and institutions across India and globally.</p>
      </div>
      <div>
        <h3 class="font-semibold text-slate-900 dark:text-white mb-1">How do I get a quote for my project?</h3>
        <p>Use the Contact form on our homepage or email contact@allautomation.in with your requirements for a free roadmap and estimate.</p>
      </div>
    </div>
  </section>
</main>
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BreadcrumbList",
      "itemListElement": [
        { "@type": "ListItem", "position": 1, "name": "Home", "item": "https://allautomation.in/" },
        { "@type": "ListItem", "position": 2, "name": "Services", "item": "https://allautomation.in/services.php" }
      ]
    },
    {
      "@type": "Service",
      "serviceType": "Custom Web Development, Mobile Apps, CRM/ERP & AI Automation",
      "provider": { "@id": "https://allautomation.in/#organization" },
      "areaServed": "IN",
      "url": "https://allautomation.in/services.php"
    }
  ]
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
