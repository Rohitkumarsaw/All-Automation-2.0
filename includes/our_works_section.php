<?php
$worksItems = [];
$totalWorks = 0;
$perPage = 3;
$currentPage = max(1, (int)($_GET['works_page'] ?? 1));
$totalPages = 1;

if (isset($pdo) && $pdo instanceof PDO) {
    try {
        $totalWorks = (int)$pdo->query("SELECT COUNT(*) FROM our_works")->fetchColumn();
        $totalPages = max(1, (int)ceil($totalWorks / $perPage));
        if ($currentPage > $totalPages) {
            $currentPage = $totalPages;
        }
        $offset = ($currentPage - 1) * $perPage;

        $stmt = $pdo->prepare(
            "SELECT id, title, category, project_type, status, description, image_url, demo_url, is_featured, sort_order
             FROM our_works
             ORDER BY is_featured DESC, sort_order ASC, id DESC
             LIMIT :limit OFFSET :offset"
        );
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $worksItems = $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    } catch (Throwable $e) {
        $worksItems = [];
        $totalWorks = 0;
        $totalPages = 1;
    }
}

$esc = static fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');

$buildWorksUrl = static function (int $page): string {
    $params = $_GET;
    $params['works_page'] = $page;
    $query = http_build_query($params);
    $path = strtok((string)($_SERVER['REQUEST_URI'] ?? '/'), '?') ?: '/';
    return htmlspecialchars($path . ($query ? '?' . $query : '') . '#our-works', ENT_QUOTES, 'UTF-8');
};
?>
<section id="our-works" class="aa-works-section">
  <style>
    .aa-works-section{max-width:1160px;margin:0 auto;padding:44px 16px;color:#f4f6fb;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
    .aa-works-head{text-align:center;margin-bottom:24px}
    .aa-works-head h2{margin:0 0 6px;font-size:clamp(1.35rem,2.2vw,1.85rem);font-weight:700;letter-spacing:-0.02em;color:#fff}
    .aa-works-head p{margin:0 auto;max-width:580px;font-size:0.86rem;color:rgba(244,246,251,0.72)}
    .aa-works-grid{display:grid;grid-template-columns:1fr;gap:14px}
    @media (min-width:900px){.aa-works-grid{grid-template-columns:repeat(3,minmax(0,1fr));gap:16px}}
    .aa-work-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.12);border-radius:14px;overflow:hidden;display:flex;flex-direction:column;min-width:0}
    .aa-work-media{position:relative;width:100%;aspect-ratio:16/9;height:156px;background:#0d1017;overflow:hidden;display:flex;align-items:center;justify-content:center}
    .aa-work-media img{width:100%;height:100%;object-fit:cover;display:block}
    .aa-work-body{padding:12px 14px;display:flex;flex-direction:column;justify-content:space-between;gap:8px;flex:1}
    .aa-work-meta{display:flex;flex-wrap:wrap;gap:5px;font-size:0.7rem;color:#9fb0c8}
    .aa-work-title{margin:0;font-size:0.96rem;font-weight:600;color:#fff;line-height:1.3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
    .aa-work-desc{margin:0;font-size:0.8rem;color:rgba(244,246,251,0.76);line-height:1.42;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden}
    .aa-work-link{font-size:0.78rem;font-weight:600;color:#67e8f9;text-decoration:none}
    .aa-work-link:hover{text-decoration:underline}
    .aa-works-pager{display:flex;align-items:center;justify-content:center;gap:10px;margin-top:22px}
    .aa-page-btn{display:inline-flex;align-items:center;justify-content:center;height:36px;padding:0 14px;border-radius:10px;border:1px solid rgba(255,255,255,0.16);background:rgba(255,255,255,0.06);color:#f4f6fb;font-size:0.82rem;font-weight:600;text-decoration:none}
    .aa-page-btn.is-disabled{opacity:0.38;pointer-events:none}
    .aa-page-info{font-size:0.8rem;color:rgba(244,246,251,0.78);padding:0 4px}
  </style>

  <div class="aa-works-head">
    <h2 id="our-works-heading">Selected Work &amp; Case Studies</h2>
    <p>Recent builds and interactive demos managed from the ALL AUTOMATION admin panel.</p>
  </div>

  <?php if (!empty($worksItems)): ?>
    <div class="aa-works-grid">
      <?php foreach ($worksItems as $w): ?>
        <?php
          $title = $esc($w['title'] ?? 'Untitled Project');
          $category = $esc($w['category'] ?? '');
          $ptype = $esc($w['project_type'] ?? '');
          $status = $esc($w['status'] ?? '');
          $desc = $esc($w['description'] ?? '');
          $imgUrl = trim((string)($w['image_url'] ?? ''));
          $demoUrl = trim((string)($w['demo_url'] ?? ''));
        ?>
        <article class="aa-work-card">
          <div class="aa-work-media">
            <?php if ($imgUrl !== ''): ?>
              <img src="<?= $esc($imgUrl) ?>" alt="<?= $title ?>" loading="lazy">
            <?php endif; ?>
          </div>
          <div class="aa-work-body">
            <div>
              <div class="aa-work-meta">
                <?php if ($category !== ''): ?><span><?= $category ?></span><?php endif; ?>
                <?php if ($ptype !== ''): ?><span>· <?= $ptype ?></span><?php endif; ?>
                <?php if ($status !== ''): ?><span>· <?= $status ?></span><?php endif; ?>
              </div>
              <h3 class="aa-work-title"><?= $title ?></h3>
              <?php if ($desc !== ''): ?>
                <p class="aa-work-desc"><?= $desc ?></p>
              <?php endif; ?>
            </div>
            <?php if ($demoUrl !== ''): ?>
              <a href="<?= $esc($demoUrl) ?>" target="_blank" rel="noopener noreferrer" class="aa-work-link">
                View Demo →
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <?php if ($totalPages > 1): ?>
      <nav class="aa-works-pager" aria-label="Our Works pagination">
        <a class="aa-page-btn <?= $currentPage <= 1 ? 'is-disabled' : '' ?>" href="<?= $buildWorksUrl(max(1, $currentPage - 1)) ?>">Previous</a>
        <span class="aa-page-info">Page <?= $currentPage ?> of <?= $totalPages ?></span>
        <a class="aa-page-btn <?= $currentPage >= $totalPages ? 'is-disabled' : '' ?>" href="<?= $buildWorksUrl(min($totalPages, $currentPage + 1)) ?>">Next</a>
      </nav>
    <?php endif; ?>
  <?php endif; ?>
</section>
