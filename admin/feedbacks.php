<?php
declare(strict_types=1);
require_once __DIR__ . '/../config/config.php';
requireAdmin();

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
    } else {
        $action = (string)($_POST['action'] ?? '');
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0 && $action === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM feedbacks WHERE id = ?");
            $stmt->execute([$id]);
            $msg = 'Feedback deleted.';
        } elseif ($id > 0 && $action === 'update') {
            $status = (string)($_POST['status'] ?? 'new');
            $allowed = ['new', 'reviewed', 'planned', 'done'];
            if (!in_array($status, $allowed, true)) {
                $status = 'new';
            }
            $note = trim((string)($_POST['admin_note'] ?? ''));
            $stmt = $pdo->prepare("UPDATE feedbacks SET status = ?, admin_note = ? WHERE id = ?");
            $stmt->execute([$status, $note !== '' ? $note : null, $id]);
            $msg = 'Feedback updated.';
        }
    }
}

$filterStatus = (string)($_GET['status'] ?? 'all');
$allowedFilter = ['all', 'new', 'reviewed', 'planned', 'done'];
if (!in_array($filterStatus, $allowedFilter, true)) {
    $filterStatus = 'all';
}

if ($filterStatus === 'all') {
    $rows = $pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
} else {
    $stmt = $pdo->prepare("SELECT * FROM feedbacks WHERE status = ? ORDER BY created_at DESC, id DESC");
    $stmt->execute([$filterStatus]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$csrfToken = function_exists('csrfToken') ? csrfToken() : (string)($_SESSION['csrf_token'] ?? '');
$PAGE_TITLE = 'Customer Feedback — ' . $SITE_NAME;
require_once __DIR__ . '/../includes/admin_header.php';
?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 py-10 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-4">
    <div>
      <h1 class="text-2xl sm:text-3xl font-bold tracking-tight">Customer Feedback &amp; Suggestions</h1>
      <p class="text-sm text-muted mt-1">Review incoming suggestions, track roadmap status, and add internal notes.</p>
    </div>
    <div class="flex flex-wrap gap-2 text-xs">
      <?php foreach ($allowedFilter as $st): ?>
        <a href="?status=<?= urlencode($st) ?>" class="px-3 py-1.5 rounded-full <?= $filterStatus === $st ? 'btn-primary' : 'liquid-glass' ?>">
          <?= ucfirst($st) ?>
        </a>
      <?php endforeach; ?>
    </div>
  </div>

  <?php if ($msg !== ''): ?>
    <div class="liquid-glass rounded-2xl px-4 py-3 text-sm font-medium border border-cyan-500/40">
      <?= htmlspecialchars($msg, ENT_QUOTES, 'UTF-8') ?>
    </div>
  <?php endif; ?>

  <?php if (empty($rows)): ?>
    <div class="liquid-glass rounded-2xl p-8 text-center text-sm text-muted">
      No feedback entries in this filter yet.
    </div>
  <?php else: ?>
    <div class="space-y-4">
      <?php foreach ($rows as $r): ?>
        <article class="liquid-glass rounded-2xl p-5 border border-white/10 space-y-3">
          <div class="flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="flex flex-wrap items-center gap-2">
              <span class="font-bold text-sm"><?= htmlspecialchars((string)$r['name'], ENT_QUOTES, 'UTF-8') ?></span>
              <?php if (!empty($r['email'])): ?>
                <span class="text-muted">· <?= htmlspecialchars((string)$r['email'], ENT_QUOTES, 'UTF-8') ?></span>
              <?php endif; ?>
              <span class="px-2 py-0.5 rounded bg-cyan-500/15 text-cyan-400 font-semibold">
                <?= htmlspecialchars((string)$r['type'], ENT_QUOTES, 'UTF-8') ?>
              </span>
              <span class="px-2 py-0.5 rounded bg-amber-500/15 text-amber-400 font-semibold">
                <?= (int)$r['rating'] ?> ★
              </span>
            </div>
            <span class="text-muted"><?= htmlspecialchars((string)$r['created_at'], ENT_QUOTES, 'UTF-8') ?></span>
          </div>

          <p class="text-sm leading-relaxed whitespace-pre-line"><?= htmlspecialchars((string)$r['message'], ENT_QUOTES, 'UTF-8') ?></p>

          <form method="POST" class="flex flex-col sm:flex-row gap-2 pt-2 border-t border-white/10">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <select name="status" class="input-glass rounded-xl px-3 py-2 text-xs">
              <?php foreach (['new', 'reviewed', 'planned', 'done'] as $st): ?>
                <option value="<?= $st ?>" <?= $r['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
              <?php endforeach; ?>
            </select>
            <input type="text" name="admin_note" value="<?= htmlspecialchars((string)($r['admin_note'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
                   placeholder="Internal roadmap / improvement note..."
                   class="input-glass flex-1 rounded-xl px-3 py-2 text-xs">
            <button type="submit" name="action" value="update" class="btn-primary px-4 py-2 rounded-xl text-xs font-semibold">Save</button>
            <button type="submit" name="action" value="delete" onclick="return confirm('Delete this feedback?')"
                    class="px-4 py-2 rounded-xl text-xs font-semibold bg-rose-500/20 text-rose-300 border border-rose-500/30">Delete</button>
          </form>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
