<?php
require_once __DIR__ . '/../config/config.php';
requireAdmin();

if (!function_exists('get_setting')) {
    function get_setting(string $key, string $default = ''): string {
        global $pdo;
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                $stmt = $pdo->query("SELECT setting_key, setting_value FROM site_settings");
                foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $row) {
                    $cache[$row['setting_key']] = (string)$row['setting_value'];
                }
            } catch (Throwable $e) {
                $cache = [];
            }
        }
        return (array_key_exists($key, $cache) && $cache[$key] !== '') ? $cache[$key] : $default;
    }
}

// Ensure contact_messages table exists
$pdo->exec("
    CREATE TABLE IF NOT EXISTS contact_messages (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(150) NOT NULL,
        email VARCHAR(190) NOT NULL,
        service VARCHAR(160) DEFAULT '',
        message TEXT NOT NULL,
        is_read TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$msg = isset($_GET['saved']) ? 'Contact section details & member numbers updated successfully!' : '';
$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'] ?? '')) {
        $err = 'Security token mismatch. Please refresh the page.';
    } else {
        $action = $_POST['action'] ?? '';

        if ($action === 'save_contact_details') {
            $keys = [
                'contact_badge',
                'contact_title',
                'contact_subtitle',
                'business_email',
                'contact_sla',
                'social_instagram_handle',
                'contact_call_text'
            ];
            $stmt = $pdo->prepare("INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
            foreach ($keys as $k) {
                if (array_key_exists($k, $_POST)) {
                    $stmt->execute([$k, trim($_POST[$k])]);
                }
            }
            if (isset($_POST['member_name']) && is_array($_POST['member_name'])) {
                $membersOut = [];
                foreach ($_POST['member_name'] as $i => $mName) {
                    $mName = trim((string)$mName);
                    $mRole = trim((string)($_POST['member_role'][$i] ?? ''));
                    $mPhone = trim((string)($_POST['member_phone'][$i] ?? ''));
                    if ($mName !== '' || $mPhone !== '') {
                        $membersOut[] = [
                            'name' => $mName,
                            'role' => $mRole,
                            'phone' => $mPhone,
                        ];
                    }
                }
                $stmt->execute(['contact_members_json', json_encode($membersOut, JSON_UNESCAPED_UNICODE)]);
            }
            unset($GLOBALS["_AA_SETTINGS_CACHE"]);
            header("Location: messages.php?saved=1");
            exit;
        } elseif ($action === 'toggle_read') {
            $id = (int)($_POST['id'] ?? 0);
            $newState = (int)($_POST['is_read'] ?? 1);
            if ($id > 0) {
                $stmt = $pdo->prepare("UPDATE contact_messages SET is_read = ? WHERE id = ?");
                $stmt->execute([$newState, $id]);
                $msg = $newState ? 'Message marked as read.' : 'Message marked as unread.';
            }
        } elseif ($action === 'delete_message') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE id = ?");
                $stmt->execute([$id]);
                $msg = 'Message deleted.';
            }
        }
    }
}

// Direct fresh fetch from site_settings (no stale cache)
// Fetch messages
$messages = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
$unreadCount = 0;
foreach ($messages as $m) {
    if (!(int)$m['is_read']) $unreadCount++;
}

$PAGE_TITLE = 'Contact Messages & Details — ' . $SITE_NAME;
include __DIR__ . '/../includes/admin_header.php';
?>


<style id="aaAdminInputFix">
  /* LIGHT MODE: Pure black text on white input */
  html:not(.dark) body main section.liquid-glass form input[type="text"],
  html:not(.dark) body main section.liquid-glass form input[type="email"],
  html:not(.dark) body main section.liquid-glass form textarea,
  html:not(.dark) body main section form input[type="text"],
  html:not(.dark) body main section form input[type="email"],
  html:not(.dark) body main section form textarea {
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
    background-color: #FFFFFF !important;
    border: 1px solid rgba(0, 0, 0, 0.22) !important;
    caret-color: #000000 !important;
    opacity: 1 !important;
  }

  /* DARK MODE: Pure white text on dark input */
  html.dark body main section.liquid-glass form input[type="text"],
  html.dark body main section.liquid-glass form input[type="email"],
  html.dark body main section.liquid-glass form textarea,
  html.dark body main section form input[type="text"],
  html.dark body main section form input[type="email"],
  html.dark body main section form textarea {
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    background-color: #0A0A0A !important;
    border: 1px solid rgba(255, 255, 255, 0.24) !important;
    caret-color: #FFFFFF !important;
    opacity: 1 !important;
  }

  html:not(.dark) body main section form input:focus,
  html:not(.dark) body main section form textarea:focus,
  html.dark body main section form input:focus,
  html.dark body main section form textarea:focus {
    border-color: #F59E0B !important;
    outline: none !important;
  }

  html:not(.dark) body textarea#aaSubtitleField,
  html:not(.dark) textarea#aaSubtitleField {
    color: #000000 !important;
    -webkit-text-fill-color: #000000 !important;
    background-color: #FFFFFF !important;
    border: 1px solid rgba(0, 0, 0, 0.22) !important;
    caret-color: #000000 !important;
    opacity: 1 !important;
  }
  html.dark body textarea#aaSubtitleField,
  html.dark textarea#aaSubtitleField {
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    background-color: #0A0A0A !important;
    border: 1px solid rgba(255, 255, 255, 0.24) !important;
    caret-color: #FFFFFF !important;
    opacity: 1 !important;
  }
</style>
<main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 py-8 space-y-8">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Contact Messages & Details</h1>
      <p class="text-sm text-muted mt-1">Update the homepage #contact section details and manage form submissions.</p>
    </div>
    <div class="flex items-center gap-3">
      <span class="liquid-glass rounded-full px-4 py-1.5 text-xs font-semibold">
        Total: <?= count($messages) ?>
      </span>
      <span class="liquid-glass rounded-full px-4 py-1.5 text-xs font-semibold <?= $unreadCount > 0 ? 'text-amber-400' : '' ?>">
        Unread: <?= $unreadCount ?>
      </span>
    </div>
  </div>

  <?php if ($msg): ?>
    <div class="liquid-glass rounded-2xl px-4 py-3 text-sm font-semibold text-emerald-400 border border-emerald-500/30">
      <?= e($msg) ?>
    </div>
  <?php endif; ?>
  <?php if ($err): ?>
    <div class="liquid-glass rounded-2xl px-4 py-3 text-sm font-semibold text-red-400 border border-red-500/30">
      <?= e($err) ?>
    </div>
  <?php endif; ?>

  <!-- Section 1: Edit Contact Section Details -->
  <section class="liquid-glass rounded-3xl p-6 sm:p-7">
    <h2 class="text-lg font-bold mb-4">Edit #contact Section Details</h2>
    

<form method="POST" class="space-y-4">
      <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="action" value="save_contact_details">

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Top Badge Text</label>
          <input type="text" name="contact_badge" value="<?= e(get_setting('contact_badge', 'ALL AUTOMATION • Get In Touch')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Section Heading</label>
          <input type="text" name="contact_title" value="<?= e(get_setting('contact_title', "Let’s Build Something Smart Together")) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
      </div>

      <div>
        <label class="block text-xs font-semibold mb-1.5 text-muted">Subtitle</label>
        <textarea name="contact_subtitle" id="aaSubtitleField" rows="2" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400"><?= e(get_setting('contact_subtitle', 'Drop us a message for custom web apps, mobile apps, or AI automation workflows—we typically reply within 24 hours.')) ?></textarea>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Email Address</label>
          <input type="email" name="business_email" value="<?= e(get_setting('business_email', 'contact@allautomation.in')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Response SLA Text</label>
          <input type="text" name="contact_sla" value="<?= e(get_setting('contact_sla', 'Usually within 24 hours (Mon – Sat)')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
        <div>
          <label class="block text-xs font-semibold mb-1.5 text-muted">Instagram Handle (without @)</label>
          <input type="text" name="social_instagram_handle" value="<?= e(get_setting('social_instagram_handle', 'alpha_anylist')) ?>" class="w-full rounded-xl px-4 py-2.5 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
        </div>
      </div>

      <div>
        <div class="flex items-center justify-between mb-2">
          <label class="block text-xs font-semibold text-muted">Team Contact Numbers (shown in Contact card)</label>
          <button type="button" id="aaAddMemberBtn" class="text-xs font-semibold px-3 py-1 rounded-full bg-white/10 hover:bg-white/20 border border-white/15 cursor-pointer">+ Add Member</button>
        </div>
        <?php
          $aaMembersRaw = get_setting('contact_members_json', '[]');
          $aaMembersList = json_decode($aaMembersRaw, true);
          if (!is_array($aaMembersList) || empty($aaMembersList)) {
              $aaMembersList = [
                  ['name' => 'Raju Mehra', 'role' => 'CO & Founder', 'phone' => ''],
                  ['name' => 'Piyush Kumar', 'role' => 'Manager', 'phone' => ''],
                  ['name' => 'Rohit Kumar', 'role' => 'Developer', 'phone' => ''],
              ];
          }
        ?>
        <div id="aaMembersWrap" class="space-y-2.5">
          <?php foreach ($aaMembersList as $m): ?>
            <div class="aa-member-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-center">
              <input type="text" name="member_name[]" value="<?= e($m['name'] ?? '') ?>" placeholder="Member Name" class="sm:col-span-4 rounded-xl px-3.5 py-2 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
              <input type="text" name="member_role[]" value="<?= e($m['role'] ?? '') ?>" placeholder="Role (e.g. Founder)" class="sm:col-span-3 rounded-xl px-3.5 py-2 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
              <input type="text" name="member_phone[]" value="<?= e($m['phone'] ?? '') ?>" placeholder="+91 98XXXXXXXX" class="sm:col-span-4 rounded-xl px-3.5 py-2 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">
              <button type="button" onclick="this.closest('.aa-member-row').remove()" class="sm:col-span-1 rounded-xl px-2 py-2 text-xs font-semibold text-red-400 hover:bg-red-500/15 border border-red-500/20 cursor-pointer" title="Remove">✕</button>
            </div>
          <?php endforeach; ?>
        </div>
        <script>
          (function(){
            const btn = document.getElementById('aaAddMemberBtn');
            const wrap = document.getElementById('aaMembersWrap');
            if (!btn || !wrap) return;
            btn.addEventListener('click', function(){
              const row = document.createElement('div');
              row.className = 'aa-member-row grid grid-cols-1 sm:grid-cols-12 gap-2 items-center';
              row.innerHTML = '<input type="text" name="member_name[]" placeholder="Member Name" class="sm:col-span-4 rounded-xl px-3.5 py-2 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">' +
                '<input type="text" name="member_role[]" placeholder="Role (e.g. Manager)" class="sm:col-span-3 rounded-xl px-3.5 py-2 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">' +
                '<input type="text" name="member_phone[]" placeholder="+91 98XXXXXXXX" class="sm:col-span-4 rounded-xl px-3.5 py-2 text-sm bg-black/20 border border-white/10 focus:outline-none focus:border-amber-400">' +
                '<button type="button" onclick="this.closest(\'.aa-member-row\').remove()" class="sm:col-span-1 rounded-xl px-2 py-2 text-xs font-semibold text-red-400 hover:bg-red-500/15 border border-red-500/20 cursor-pointer" title="Remove">✕</button>';
              wrap.appendChild(row);
            });
          })();
        </script>
      </div>

      <button type="submit" class="btn-gradient rounded-full px-6 py-2.5 text-sm font-semibold cursor-pointer">
        Save Contact Details
      </button>
    </form>
  </section>

  <!-- Section 2: Inbox / Submitted Messages -->
  <section class="liquid-glass rounded-3xl p-6 sm:p-7">
    <h2 class="text-lg font-bold mb-4">Contact Form Submissions</h2>

    <?php if (empty($messages)): ?>
      <p class="text-sm text-muted py-8 text-center">No messages received yet.</p>
    <?php else: ?>
      <div class="space-y-4">
        <?php foreach ($messages as $item): ?>
          <div class="rounded-2xl p-4 sm:p-5 border <?= !(int)$item['is_read'] ? 'border-amber-400/50 bg-amber-500/5' : 'border-white/10 bg-black/15' ?>">
            <div class="flex flex-wrap items-start justify-between gap-3 mb-2">
              <div>
                <div class="flex items-center gap-2 flex-wrap">
                  <span class="font-bold text-sm"><?= e($item['name']) ?></span>
                  <?php if (!(int)$item['is_read']): ?>
                    <span class="text-[10px] uppercase tracking-wider px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-400 font-semibold">New</span>
                  <?php endif; ?>
                  <?php if (!empty($item['service'])): ?>
                    <span class="text-[11px] px-2.5 py-0.5 rounded-full bg-white/10 text-muted"><?= e($item['service']) ?></span>
                  <?php endif; ?>
                </div>
                <div class="text-xs text-muted mt-0.5">
                  <a href="mailto:<?= e($item['email']) ?>" class="hover:underline"><?= e($item['email']) ?></a>
                  <span class="mx-1.5">•</span>
                  <?= e(date('d M Y, h:i A', strtotime($item['created_at']))) ?>
                </div>
              </div>

              <div class="flex items-center gap-2">
                

<form method="POST" class="inline">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="toggle_read">
                  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                  <input type="hidden" name="is_read" value="<?= (int)$item['is_read'] ? 0 : 1 ?>">
                  <button type="submit" class="liquid-glass rounded-full px-3 py-1 text-xs font-semibold cursor-pointer">
                    <?= (int)$item['is_read'] ? 'Mark Unread' : 'Mark Read' ?>
                  </button>
                </form>

                

<form method="POST" class="inline" onsubmit="return confirm('Delete this message?');">
                  <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                  <input type="hidden" name="action" value="delete_message">
                  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                  <button type="submit" class="liquid-glass rounded-full px-3 py-1 text-xs font-semibold text-red-400 cursor-pointer">
                    Delete
                  </button>
                </form>
              </div>
            </div>

            <p class="text-sm leading-relaxed whitespace-pre-line opacity-90"><?= e($item['message']) ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </section>
</main>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
