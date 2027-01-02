<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
requireAdmin();

$currentAdminPage = 'feedbacks.php';

$pdo->exec("
    CREATE TABLE IF NOT EXISTS feedbacks (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(120) NOT NULL,
        email VARCHAR(160) DEFAULT NULL,
        type VARCHAR(32) NOT NULL DEFAULT 'suggestion',
        rating TINYINT NOT NULL DEFAULT 5,
        message TEXT NOT NULL,
        status VARCHAR(24) NOT NULL DEFAULT 'new',
        admin_note TEXT DEFAULT NULL,
        ip_hash VARCHAR(64) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        INDEX idx_status_created (status, created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
");

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (function_exists('verifyCsrfToken') && !verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $msg = 'Invalid CSRF token.';
    } elseif (($_POST['action'] ?? '') === 'delete') {
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $stmt = $pdo->prepare("DELETE FROM feedbacks WHERE id = ?");
            $stmt->execute([$id]);
            $msg = 'Feedback deleted.';
        }
    }
}

$rows = $pdo->query("SELECT id, name, email, type, rating, message, created_at FROM feedbacks ORDER BY created_at DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);

$csrfToken = function_exists('csrfToken') ? csrfToken() : (string)($_SESSION['csrf_token'] ?? '');
$PAGE_TITLE = 'Customer Feedback — ' . ($SITE_NAME ?? 'All Automation');
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section style="max-width:1120px;margin:0 auto;padding:36px 16px;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif;">
  <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:20px;">
    <div>
      <h1 style="margin:0;font-size:28px;font-weight:700;">Customer Feedback &amp; Suggestions</h1>
      <p style="margin:4px 0 0;font-size:14px;opacity:0.75;">Read-only inbox of incoming suggestions and feedback.</p>
    </div>
    <span style="font-size:13px;padding:6px 12px;border-radius:999px;border:1px solid rgba(15,23,42,0.15);">
      Total: <?= count($rows) ?>
    </span>
  </div>

  <?php if ($msg !== ''): ?>
    <div style="margin-bottom:16px;padding:12px 16px;border-radius:14px;border:1px solid rgba(8,145,178,0.35);font-size:14px;">
      <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <?php if (empty($rows)): ?>
    <div style="padding:32px;border-radius:20px;border:1px solid rgba(15,23,42,0.14);text-align:center;opacity:0.75;">
      No feedback entries yet.
    </div>
  <?php else: ?>
    <div style="display:flex;flex-direction:column;gap:14px;">
      <?php foreach ($rows as $r): ?>
        <article style="padding:20px;border-radius:20px;border:1px solid rgba(15,23,42,0.14);background:#ffffff;color:#0f172a;">
          <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:10px;font-size:13px;">
            <div style="display:flex;flex-wrap:wrap;align-items:center;gap:8px;">
              <strong style="font-size:15px;"><?= htmlspecialchars((string)$r['name'], ENT_QUOTES, 'UTF-8') ?></strong>
              <?php if (!empty($r['email'])): ?>
                <span style="opacity:0.7;">&middot; <?= htmlspecialchars((string)$r['email'], ENT_QUOTES, 'UTF-8') ?></span>
              <?php endif; ?>
              <span style="padding:2px 8px;border-radius:999px;background:rgba(8,145,178,0.12);color:#0e7490;font-weight:600;">
                <?= htmlspecialchars((string)$r['type'], ENT_QUOTES, 'UTF-8') ?>
              </span>
              <span style="padding:2px 8px;border-radius:999px;background:rgba(245,158,11,0.15);color:#b45309;font-weight:600;">
                <?= (int)$r['rating'] ?> &#9733;
              </span>
            </div>
            <span style="opacity:0.7;"><?= htmlspecialchars((string)$r['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <p style="margin:0 0 14px;font-size:14px;line-height:1.6;white-space:pre-line;">
            <?= htmlspecialchars((string)$r['message'], ENT_QUOTES, 'UTF-8') ?>
          </p>

          <form method="POST" style="margin:0;display:flex;justify-content:flex-end;">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button type="submit" name="action" value="delete" onclick="return confirm('Delete this feedback?')"
                    style="padding:7px 14px;border-radius:10px;border:1px solid rgba(225,29,72,0.3);background:rgba(225,29,72,0.1);color:#be123c;font-size:12px;font-weight:600;cursor:pointer;">
              Delete
            </button>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
