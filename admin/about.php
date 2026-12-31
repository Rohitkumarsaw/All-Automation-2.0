<?php
require_once __DIR__ . '/../config/config.php';
if (function_exists('requireAdmin')) {
    requireAdmin();
} elseif (empty($_SESSION['admin_id']) && empty($_SESSION['is_admin'])) {
    header('Location: /admin/login.php');
    exit;
}

$fields = [
    'about_brand_name'   => ['label' => 'Official Brand Name', 'default' => 'ALL AUTOMATION', 'type' => 'text'],
    'about_tagline'      => ['label' => 'Tagline / Subtitle', 'default' => 'Your Vision, Our Technology', 'type' => 'text'],
    'about_intro'        => ['label' => 'Company Introduction', 'default' => 'All Automation is an AI-first software, custom web/app development, and business automation agency headquartered in Patna, Bihar, India — serving businesses across India and globally.', 'type' => 'textarea'],
    'about_mission'      => ['label' => 'Mission / What We Do', 'default' => 'We help growing businesses replace repetitive manual work with fast custom websites, PHP/MySQL portals, Android mobile apps, AI calling agents, and WhatsApp workflow automation.', 'type' => 'textarea'],
    'about_founder_name' => ['label' => 'Founder Name', 'default' => 'Raju Mehra', 'type' => 'text'],
    'about_founder_role' => ['label' => 'Founder Role / Title', 'default' => 'Founder', 'type' => 'text'],
    'about_founder_bio'  => ['label' => 'Founder Bio (short)', 'default' => 'Leading product architecture, automation systems, and client solutions at All Automation.', 'type' => 'textarea'],
    'about_website'      => ['label' => 'Official Website URL', 'default' => 'https://allautomation.in', 'type' => 'url'],
    'about_email'        => ['label' => 'Official Email', 'default' => 'contact@allautomation.in', 'type' => 'email'],
    'about_phone'        => ['label' => 'Official Phone / WhatsApp', 'default' => '+91', 'type' => 'text'],
    'about_location'     => ['label' => 'Headquarters / Location', 'default' => 'Patna, Bihar, India', 'type' => 'text'],
    'about_service_area' => ['label' => 'Service Area', 'default' => 'Patna, Bihar, India & Global', 'type' => 'text'],
];

$msg = '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_about'])) {
    try {
        // Detect key/value column names dynamically (supports setting_key/setting_value or `key`/`value`)
        $cols = $pdo->query("SHOW COLUMNS FROM site_settings")->fetchAll(PDO::FETCH_COLUMN);
        $kCol = in_array('setting_key', $cols) ? 'setting_key' : (in_array('key_name', $cols) ? 'key_name' : 'key');
        $vCol = in_array('setting_value', $cols) ? 'setting_value' : 'value';

        $stmt = $pdo->prepare("INSERT INTO site_settings (`{$kCol}`, `{$vCol}`) VALUES (?, ?) ON DUPLICATE KEY UPDATE `{$vCol}` = VALUES(`{$vCol}`)");
        foreach ($fields as $key => $meta) {
            $val = trim($_POST[$key] ?? '');
            $stmt->execute([$key, $val]);
        }
        $msg = 'About page details updated successfully!';
    } catch (Throwable $e) {
        $err = 'Database error: ' . $e->getMessage();
    }
}

$values = [];
foreach ($fields as $key => $meta) {
    $values[$key] = function_exists('getSetting') ? getSetting($key, $meta['default']) : $meta['default'];
    if ($values[$key] === '' && isset($meta['default'])) {
        $values[$key] = $meta['default'];
    }
}

$currentAdminPage = 'about.php';
include __DIR__ . '/../includes/admin_header.php';
?>
<main class="max-w-4xl mx-auto px-4 sm:px-6 pt-28 pb-16">
  <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">About Page Settings</h1>
      <p class="text-sm text-slate-500 dark:text-slate-400 mt-1">Update your company story, founder info, and verified contact details shown on <code>/about.php</code>.</p>
    </div>
    <a href="/about.php" target="_blank" class="liquid-glass px-4 py-2 rounded-xl text-sm font-medium hover:opacity-85">View Live Page &rarr;</a>
  </div>

  <?php if ($msg): ?>
    <div class="mb-5 p-3.5 rounded-xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-700 dark:text-emerald-300 text-sm font-medium"><?= htmlspecialchars($msg) ?></div>
  <?php endif; ?>
  <?php if ($err): ?>
    <div class="mb-5 p-3.5 rounded-xl bg-red-500/15 border border-red-500/30 text-red-700 dark:text-red-300 text-sm font-medium"><?= htmlspecialchars($err) ?></div>
  <?php endif; ?>

  <style>
  .aa-about-form input,
  .aa-about-form textarea {
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
    background-color: #FFFFFF !important;
    border: 1px solid rgba(0, 0, 0, 0.25) !important;
    caret-color: #000000 !important;
  }
  .aa-about-form label {
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
  }
  html.dark .aa-about-form input,
  html.dark .aa-about-form textarea,
  html[data-theme="dark"] .aa-about-form input,
  html[data-theme="dark"] .aa-about-form textarea {
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    background-color: #0A0A0A !important;
    border: 1px solid rgba(255, 255, 255, 0.25) !important;
    caret-color: #FFFFFF !important;
  }
  html.dark .aa-about-form label,
  html[data-theme="dark"] .aa-about-form label {
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
  }
</style>
  <form method="post" class="aa-about-form liquid-glass rounded-3xl p-6 sm:p-8 space-y-5">
    <input type="hidden" name="save_about" value="1">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
      <?php foreach ($fields as $key => $meta): ?>
        <div class="<?= $meta['type'] === 'textarea' ? 'md:col-span-2' : '' ?>">
          <label for="<?= $key ?>" class="block text-sm font-medium mb-1.5"><?= htmlspecialchars($meta['label']) ?></label>
          <?php if ($meta['type'] === 'textarea'): ?>
            <textarea id="<?= $key ?>" name="<?= $key ?>" rows="3" style="color: var(--text) !important; -webkit-text-fill-color: var(--text) !important; background-color: var(--input-bg) !important;" class="w-full rounded-xl border border-slate-300/70 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/40"><?= htmlspecialchars($values[$key]) ?></textarea>
          <?php else: ?>
            <input id="<?= $key ?>" name="<?= $key ?>" type="<?= $meta['type'] ?>" value="<?= htmlspecialchars($values[$key]) ?>" style="color: var(--text) !important; -webkit-text-fill-color: var(--text) !important; background-color: var(--input-bg) !important;" class="w-full rounded-xl border border-slate-300/70 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-cyan-500/40">
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="pt-2 flex justify-end">
      <button type="submit" class="px-6 py-2.5 rounded-xl bg-black text-white dark:bg-white dark:text-black text-sm font-semibold hover:opacity-90 transition">Save About Details</button>
    </div>
  </form>
</main>
<?php include __DIR__ . '/../includes/footer.php'; ?>
