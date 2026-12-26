<?php
require_once __DIR__ . '/../config/config.php';

requireAdmin();

$msg = '';
$err = '';

// --- EXPORT DATABASE (.sql) ---
if (isset($_GET['action']) && $_GET['action'] === 'export') {
    $dbName = $pdo->query("SELECT DATABASE()")->fetchColumn() ?: 'database';
    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $dbName) . '_' . date('Y-m-d_H-i-s') . '.sql';

    header('Content-Type: application/sql; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Pragma: no-cache');
    header('Expires: 0');

    echo "-- Database Backup: {$dbName}\n";
    echo "-- Generated: " . date('Y-m-d H:i:s') . "\n";
    echo "SET SQL_MODE = \"NO_AUTO_VALUE_ON_ZERO\";\n";
    echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $table) {
        $create = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(PDO::FETCH_NUM);
        echo "-- --------------------------------------------------------\n";
        echo "-- Table structure for `{$table}`\n";
        echo "-- --------------------------------------------------------\n";
        echo "DROP TABLE IF EXISTS `{$table}`;\n";
        echo $create[1] . ";\n\n";

        $rows = $pdo->query("SELECT * FROM `{$table}`")->fetchAll(PDO::FETCH_ASSOC);
        if (!empty($rows)) {
            $cols = '`' . implode('`, `', array_keys($rows[0])) . '`';
            foreach ($rows as $row) {
                $vals = array_map(function ($v) use ($pdo) {
                    return $v === null ? 'NULL' : $pdo->quote($v);
                }, array_values($row));
                echo "INSERT INTO `{$table}` ({$cols}) VALUES (" . implode(', ', $vals) . ");\n";
            }
            echo "\n";
        }
    }

    echo "SET FOREIGN_KEY_CHECKS = 1;\n";
    exit;
}

// --- IMPORT DATABASE (.sql) [FAST STREAM + TRANSACTION] ---
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["sql_file"])) {
    @set_time_limit(0);
    @ini_set("max_execution_time", "0");
    @ini_set("memory_limit", "512M");

    if ($_FILES["sql_file"]["error"] !== UPLOAD_ERR_OK) {
        $uploadErrs = [
            UPLOAD_ERR_INI_SIZE   => "File PHP upload_max_filesize limit se badi hai.",
            UPLOAD_ERR_FORM_SIZE  => "File form limit se badi hai.",
            UPLOAD_ERR_PARTIAL    => "File poori upload nahi hui. Dobara try karein.",
            UPLOAD_ERR_NO_FILE    => "Koi file select nahi hui.",
        ];
        $err = $uploadErrs[$_FILES["sql_file"]["error"]] ?? "File upload fail hua (Code: " . $_FILES["sql_file"]["error"] . ").";
    } else {
        $ext = strtolower(pathinfo($_FILES["sql_file"]["name"], PATHINFO_EXTENSION));
        if ($ext !== "sql") {
            $err = "Sirf .sql file upload karein.";
        } else {
            $handle = @fopen($_FILES["sql_file"]["tmp_name"], "r");
            if (!$handle) {
                $err = "Uploaded .sql file read nahi ho saki.";
            } else {
                try {
                    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
                    $pdo->exec("SET UNIQUE_CHECKS = 0;");
                    $pdo->exec("SET AUTOCOMMIT = 0;");
                    $pdo->beginTransaction();

                    $query = "";
                    $executed = 0;

                    while (($line = fgets($handle)) !== false) {
                        $trimmed = trim($line);
                        if ($trimmed === "" || strpos($trimmed, "--") === 0 || strpos($trimmed, "#") === 0 || strpos($trimmed, "/*!") === 0) {
                            continue;
                        }
                        $query .= $line;
                        if (substr(rtrim($trimmed), -1) === ";") {
                            $pdo->exec($query);
                            $query = "";
                            $executed++;
                            if ($executed % 500 === 0) {
                                $pdo->commit();
                                $pdo->beginTransaction();
                            }
                        }
                    }
                    if (trim($query) !== "") {
                        $pdo->exec($query);
                        $executed++;
                    }
                    fclose($handle);

                    if ($pdo->inTransaction()) {
                        $pdo->commit();
                    }
                    $pdo->exec("SET AUTOCOMMIT = 1;");
                    $pdo->exec("SET UNIQUE_CHECKS = 1;");
                    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
                    $msg = "Database fast import ho gaya! ({$executed} SQL queries execute hui.)";
                } catch (Throwable $e) {
                    if (is_resource($handle)) fclose($handle);
                    if ($pdo->inTransaction()) $pdo->rollBack();
                    $pdo->exec("SET AUTOCOMMIT = 1;");
                    $pdo->exec("SET UNIQUE_CHECKS = 1;");
                    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
                    $err = "Import error: " . $e->getMessage();
                }
            }
        }
    }
}

// --- TABLE STATS ---
$tableStats = [];
try {
    $tables = $pdo->query("SHOW TABLES")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($tables as $t) {
        $cnt = (int)$pdo->query("SELECT COUNT(*) FROM `{$t}`")->fetchColumn();
        $tableStats[] = ['name' => $t, 'rows' => $cnt];
    }
} catch (Throwable $e) {
    $err = $err ?: ('Table list error: ' . $e->getMessage());
}

$PAGE_TITLE = 'Database Backup & Restore — Admin';
require_once __DIR__ . '/../includes/admin_header.php';
?>

<style id="aaDbPageFix">
  html:not(.dark) main input[type="file"] {
    color: #0F172A !important;
    -webkit-text-fill-color: #0F172A !important;
    background-color: #F8FAFC !important;
    border: 1px solid #CBD5E1 !important;
  }
  html:not(.dark) main input[type="file"]::file-selector-button,
  html:not(.dark) main input[type="file"]::-webkit-file-upload-button {
    background: #0F172A !important;
    color: #FFFFFF !important;
    -webkit-text-fill-color: #FFFFFF !important;
    border: none !important;
    border-radius: 0.5rem !important;
    padding: 0.45rem 0.85rem !important;
    margin-right: 0.75rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
  }
  html.dark main input[type="file"] {
    color: #F8FAFC !important;
    -webkit-text-fill-color: #F8FAFC !important;
    background-color: rgba(15, 23, 42, 0.75) !important;
    border: 1px solid rgba(255, 255, 255, 0.2) !important;
  }
  html.dark main input[type="file"]::file-selector-button,
  html.dark main input[type="file"]::-webkit-file-upload-button {
    background: #F8FAFC !important;
    color: #0F172A !important;
    -webkit-text-fill-color: #0F172A !important;
    border: none !important;
    border-radius: 0.5rem !important;
    padding: 0.45rem 0.85rem !important;
    margin-right: 0.75rem !important;
    font-weight: 600 !important;
    cursor: pointer !important;
  }
</style>

<main class="max-w-5xl mx-auto w-full px-4 py-8 space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-3">
    <div>
      <h1 class="text-2xl font-bold tracking-tight">Database Import &amp; Export</h1>
      <p class="text-xs text-muted mt-1">One-click SQL backup download aur .sql file se database restore.</p>
    </div>
    <a href="/admin/index.php" class="liquid-glass px-4 py-2 rounded-xl text-xs font-semibold">&larr; Dashboard</a>
  </div>

  <?php if ($msg): ?>
    <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/10 text-emerald-500 px-4 py-3 text-sm font-medium">
      <?= e($msg) ?>
    </div>
  <?php endif; ?>

  <?php if ($err): ?>
    <div class="rounded-xl border border-red-500/40 bg-red-500/10 text-red-500 px-4 py-3 text-sm font-medium">
      <?= e($err) ?>
    </div>
  <?php endif; ?>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <!-- Export Card -->
    <section class="liquid-glass rounded-2xl p-6 space-y-4">
      <div>
        <h2 class="text-base font-bold">Export Database (.sql)</h2>
        <p class="text-xs text-muted mt-1">Saari tables aur records ka fresh SQL backup download karein.</p>
      </div>
      <a href="/admin/database.php?action=export" class="btn-primary inline-flex items-center justify-center px-5 py-2.5 rounded-xl text-xs font-semibold">
        Download SQL Backup
      </a>
    </section>

    <!-- Import Card -->
    <section class="liquid-glass rounded-2xl p-6 space-y-4">
      <div>
        <h2 class="text-base font-bold">Import Database (.sql)</h2>
        <p class="text-xs text-muted mt-1">Warning: Import karne se existing matching tables replace/update ho sakti hain.</p>
      </div>
      <form method="POST" enctype="multipart/form-data" class="space-y-3" onsubmit="return confirm('Kya aap sure hain ki is .sql file ko import karna chahte hain?');">
        <div class="flex flex-wrap items-center gap-3 rounded-xl border border-black/15 dark:border-white/20 p-2.5 bg-white/50 dark:bg-white/5">
  <label for="aaSqlFile" class="cursor-pointer px-4 py-2 rounded-lg text-xs font-semibold bg-slate-900 text-white dark:bg-white dark:text-slate-900 hover:opacity-90 transition">
    Choose .sql File
  </label>
  <span id="aaSqlFileName" class="text-xs text-muted truncate max-w-[220px]">No file chosen</span>
  <input id="aaSqlFile" type="file" name="sql_file" accept=".sql" required class="hidden" onchange="document.getElementById('aaSqlFileName').textContent = this.files[0] ? this.files[0].name : 'No file chosen';">
</div>
        <button type="submit" class="btn-primary px-5 py-2.5 rounded-xl text-xs font-semibold cursor-pointer">
          Upload &amp; Import SQL
        </button>
      </form>
    </section>
  </div>

  <!-- Table Overview -->
  <section class="liquid-glass rounded-2xl p-6 space-y-4">
    <h2 class="text-base font-bold">Tables Overview (<?= count($tableStats) ?>)</h2>
    <div class="overflow-x-auto">
      <table class="w-full text-xs text-left">
        <thead>
          <tr class="border-b border-black/10 dark:border-white/10 text-muted">
            <th class="py-2 pr-4 font-semibold">Table Name</th>
            <th class="py-2 font-semibold text-right">Rows</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($tableStats as $t): ?>
            <tr class="border-b border-black/5 dark:border-white/5">
              <td class="py-2 pr-4 font-mono"><?= e($t['name']) ?></td>
              <td class="py-2 text-right font-semibold"><?= $t['rows'] ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</main>

<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
