<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$currentVersion = 'v2.2.0';
$releaseDate = '2 January 2027';

$changelog = [
    [
        'version' => 'v2.2.1',
        'date' => '2 January 2027',
        'tag' => 'Latest',
        'title' => 'Customer Feedback Section, All-Device Nav & Read-Only Admin Inbox',
        'changes' => [
            'Added homepage Feedback & Feature Suggestions section (#feedback) above Contact Us with pure white card styling and no visible honeypot field.',
            'Added api/submit_feedback.php with CSRF verification, validation, and MySQL feedbacks table persistence.',
            'Added Feedback link in desktop header and mobile navigation across public and admin layouts.',
            'Added simplified read-only admin/feedbacks.php inbox with delete support and no overflow.'
        ]
    ],
    [
        'version' => 'v2.2.0',
        'date' => '1 January 2027',
        'tag' => 'Release',
        'title' => 'SEO Schema, DB-Driven Our Works Grid & Navigation Order',
        'changes' => [
            'Removed stray ">" character leaking above the header and cleaned duplicate id="hero" on the home section.',
            'Rebuilt includes/our_works_section.php to read dynamically from the our_works table (no hardcoded cards) with compact 3-column desktop / 1-column mobile layout and Previous/Next pagination (works_page).',
            'Removed the empty-state notice message from Our Works when no projects are published.',
            'Moved services-comparison-block.php and voice-answers-block.php above Contact Us and removed the duplicate faq-block.php include.',
            'Synced desktop/mobile navigation order and clean URLs in header.php and footer.php (/about, /team, /privacy, /terms).',
            'Verified HTTP 200 status and zero broken internal links across all 8 routes and 28 unique internal URLs (commit af046a0).'
        ]
    ],
    [
        'version' => 'v2.1.0',
        'date' => '30 December 2026',
        'tag' => 'Release',
        'title' => 'InfinityFree Caching Fix, Dynamic Contacts & Clean DB',
        'changes' => [
            'Added dynamic "Call Our Team" contact section powered by site_settings (contact_members_json) and editable from Admin → Messages.',
            'Fixed about.php "Explore Our Services" button to match the site-wide btn-primary dark/light theme.',
            'Added ob_start() and strict no-cache headers in config/config.php and .htaccess to prevent stale data and redirect issues on InfinityFree.',
            'Cleaned all test data tables (leads, projects, invoices, tickets, messages, works, testimonials) for a fresh zero-data client handover.',
            'Added this read-only About & Updates changelog section in the Admin Panel.'
        ]
    ],
    [
        'version' => 'v2.0.0',
        'date' => '29 December 2026',
        'tag' => 'Major',
        'title' => 'Liquid-Glass Redesign & Works Portfolio Upgrade',
        'changes' => [
            'Refined aa-master-theme.css with consistent dark/light theme variables and liquid-glass UI components.',
            'Enhanced admin/works.php with category filtering and custom display ordering.',
            'Updated admin/about.php and site settings management for dynamic branding content.'
        ]
    ],
    [
        'version' => 'v1.5.0',
        'date' => '28 December 2026',
        'tag' => 'Feature',
        'title' => 'Admin Portal, Client Tools & API Integrations',
        'changes' => [
            'Added complete Admin Panel modules: Dashboard, Leads, Projects, Invoices, Tickets, Services, FAQs, Testimonials, Domain Orders, and Database Manager.',
            'Integrated Razorpay payment settings and ResellerClub domain lookup/registration APIs in admin/settings.php.',
            'Added CSRF token protection, secure admin session handling, and dynamic XML sitemap generation (sitemap.php).'
        ]
    ],
    [
        'version' => 'v1.0.0',
        'date' => '25 December 2026',
        'tag' => 'Initial',
        'title' => 'Initial Platform Launch',
        'changes' => [
            'Core PHP 8, MySQL (PDO), and Tailwind CSS architecture initialized.',
            'Launched public landing page (index.php), services showcase, about page, and contact workflow.',
            'Configured local/live auto-switching database connection in config/db.php.'
        ]
    ]
];

$PAGE_TITLE = 'About & Updates — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>

<section class="max-w-5xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">About &amp; Updates</h1>
      <p class="text-sm text-muted mt-1">Official system version and complete release history of this website.</p>
    </div>
    <div class="flex items-center gap-2">
      <span class="px-3.5 py-1.5 rounded-full text-xs font-semibold border border-cyan-400/40 bg-cyan-500/10 text-cyan-500">
        Version <?= htmlspecialchars($currentVersion) ?>
      </span>
      <a href="/admin/dashboard.php" class="px-4 py-1.5 rounded-xl text-xs font-semibold border border-slate-400/30 bg-white/10 hover:bg-white/20 transition">
        &larr; Dashboard
      </a>
    </div>
  </div>

  <!-- Read-Only System Notice -->
  <div class="p-4 rounded-2xl border border-amber-400/30 bg-amber-500/10 text-sm">
    <strong>Read-Only System Log:</strong> This version history is locked in the source code. It cannot be edited, deleted, or added from the admin panel or frontend.
  </div>

  <!-- System Summary Cards -->
  <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="p-5 rounded-2xl border border-slate-400/20 bg-white/5">
      <p class="text-xs text-muted uppercase tracking-wider">Current Version</p>
      <p class="text-xl font-bold mt-1"><?= htmlspecialchars($currentVersion) ?></p>
    </div>
    <div class="p-5 rounded-2xl border border-slate-400/20 bg-white/5">
      <p class="text-xs text-muted uppercase tracking-wider">Last Updated</p>
      <p class="text-xl font-bold mt-1"><?= htmlspecialchars($releaseDate) ?></p>
    </div>
    <div class="p-5 rounded-2xl border border-slate-400/20 bg-white/5">
      <p class="text-xs text-muted uppercase tracking-wider">Platform Status</p>
      <p class="text-xl font-bold mt-1">Production Ready</p>
    </div>
  </div>

  <!-- Changelog Timeline -->
  <div class="space-y-4">
    <?php foreach ($changelog as $entry): ?>
      <div class="p-6 rounded-2xl border border-slate-400/20 bg-white/5">
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
          <div class="flex items-center gap-2.5">
            <span class="px-2.5 py-1 rounded-lg text-xs font-bold border border-slate-400/30 bg-white/10">
              <?= htmlspecialchars($entry['version']) ?>
            </span>
            <h2 class="text-lg font-semibold"><?= htmlspecialchars($entry['title']) ?></h2>
          </div>
          <div class="flex items-center gap-2 text-xs text-muted">
            <span class="px-2 py-0.5 rounded-full border border-slate-400/25"><?= htmlspecialchars($entry['tag']) ?></span>
            <span><?= htmlspecialchars($entry['date']) ?></span>
          </div>
        </div>
        <ul class="list-disc pl-5 space-y-1.5 text-sm text-muted">
          <?php foreach ($entry['changes'] as $change): ?>
            <li><?= htmlspecialchars($change) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
