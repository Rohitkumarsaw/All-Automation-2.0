<?php
$aaWorks = [];
$aaTotalProjects = 0;
if (isset($pdo)) {
    try {
        $pdo->exec("
          CREATE TABLE IF NOT EXISTS our_works (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(180) NOT NULL,
            category VARCHAR(80) NOT NULL DEFAULT 'Website',
            project_type ENUM('real','demo') NOT NULL DEFAULT 'demo',
            status ENUM('pending','in_progress','completed') NOT NULL DEFAULT 'completed',
            description TEXT,
            image_url VARCHAR(500) DEFAULT '',
            demo_url VARCHAR(500) DEFAULT '',
            is_featured TINYINT(1) NOT NULL DEFAULT 0,
            sort_order INT NOT NULL DEFAULT 0,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
          ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
        ");
        $hasStatus = $pdo->query("SHOW COLUMNS FROM our_works LIKE 'status'")->fetch();
        if (!$hasStatus) {
            $pdo->exec("ALTER TABLE our_works ADD COLUMN status ENUM('pending','in_progress','completed') NOT NULL DEFAULT 'completed' AFTER project_type");
        }
        $aaTotalProjects = (int)$pdo->query("SELECT COUNT(*) FROM our_works WHERE status = 'completed'")->fetchColumn();
        $aaWorks = $pdo->query("SELECT * FROM our_works WHERE status = 'completed' ORDER BY is_featured DESC, sort_order ASC, id DESC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {
        $aaWorks = [];
        $aaTotalProjects = 0;
    }
}
?>
<style>
  #our-works { overflow-x: clip; }
  #our-works .work-media { aspect-ratio: 16 / 10; width: 100%; }
  #our-works .work-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
  #worksPagination { width: 100%; max-width: 100%; }
</style>

<section id="our-works" class="max-w-7xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
  <div class="text-center max-w-2xl mx-auto mb-8 sm:mb-10">
    <h2 class="text-2xl sm:text-4xl font-extrabold tracking-tight">Our Works &amp; Live Demos</h2>
    <p class="text-sm sm:text-base text-muted mt-3">Explore real client projects and interactive demos built by All Automation.</p>

    <div class="mt-4">
      <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full liquid-glass text-xs font-semibold">
        <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
        Total Projects: <?= $aaTotalProjects ?>
      </span>
    </div>

    <div class="inline-flex flex-wrap items-center justify-center gap-1.5 sm:gap-2 p-1.5 rounded-full liquid-glass mt-6 max-w-full" id="worksFilterBar">
      <button type="button" data-filter="all" class="works-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold btn-primary transition">All</button>
      <button type="button" data-filter="real" class="works-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-white/10 transition">Real Client</button>
      <button type="button" data-filter="demo" class="works-filter-btn px-4 py-1.5 rounded-full text-xs font-semibold hover:bg-white/10 transition">Demo</button>
    </div>
  </div>

  <?php if (empty($aaWorks)): ?>
    <div class="liquid-glass rounded-3xl p-8 sm:p-10 text-center max-w-xl mx-auto">
      <p class="text-sm text-muted">New projects and live demos are coming soon. Stay tuned!</p>
    </div>
  <?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6 items-stretch" id="worksGrid">
      <?php foreach ($aaWorks as $w): ?>
        <?php $isReal = ($w['project_type'] ?? 'demo') === 'real'; ?>
        <article class="work-card liquid-glass rounded-3xl overflow-hidden flex flex-col h-full hover:-translate-y-1 transition duration-200" data-type="<?= htmlspecialchars($w['project_type']) ?>">
          <div class="work-media relative overflow-hidden bg-black/5 dark:bg-white/5 shrink-0">
            <?php if (!empty($w['image_url'])): ?>
              <img src="<?= htmlspecialchars($w['image_url']) ?>" alt="<?= htmlspecialchars($w['title']) ?>" loading="lazy" decoding="async">
            <?php else: ?>
              <div class="w-full h-full flex flex-col items-center justify-center text-muted gap-1.5 p-4 text-center">
                <span class="text-2xl opacity-60">🖼️</span>
                <span class="text-[11px] font-semibold uppercase tracking-wider opacity-75">No Preview Image</span>
              </div>
            <?php endif; ?>
            <span class="absolute top-3 left-3 text-[10px] font-bold uppercase px-2.5 py-1 rounded-full backdrop-blur-md <?= $isReal ? 'bg-emerald-500/85 text-white' : 'bg-sky-500/85 text-white' ?>">
              <?= $isReal ? 'Real Client' : 'Demo' ?>
            </span>
          </div>

          <div class="p-4 sm:p-5 flex-1 flex flex-col">
            <div class="flex items-center justify-between gap-2 mb-2">
              <span class="text-[11px] font-semibold uppercase tracking-wider text-muted truncate"><?= htmlspecialchars($w['category']) ?></span>
              <?php if (!empty($w['is_featured'])): ?>
                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500/20 text-amber-500 shrink-0">★ Featured</span>
              <?php endif; ?>
            </div>
            <h3 class="text-base sm:text-lg font-bold mb-1.5 leading-snug"><?= htmlspecialchars($w['title']) ?></h3>
            <p class="text-xs sm:text-sm text-muted flex-1 mb-4 break-words"><?= htmlspecialchars($w['description']) ?></p>
            <?php if (!empty($w['demo_url'])): ?>
              <a href="<?= htmlspecialchars($w['demo_url']) ?>" target="_blank" rel="noopener" class="btn-primary mt-auto inline-flex items-center justify-center gap-1.5 w-full py-2.5 rounded-xl text-xs font-semibold">
                View Live Project ↗
              </a>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>

  <div id="worksPagination" class="flex flex-wrap items-center justify-center gap-2 mt-8 sm:mt-10"></div>
</section>

<script>
(function() {
  const PER_PAGE = 3;
  let currentFilter = 'all';
  let currentPage = 1;

  const grid = document.getElementById('worksGrid');
  const pagBox = document.getElementById('worksPagination');
  const filterBtns = document.querySelectorAll('#worksFilterBar .works-filter-btn');
  if (!grid || !pagBox) return;

  const cards = Array.from(grid.querySelectorAll('.work-card'));

  function getFiltered() {
    return cards.filter(card => currentFilter === 'all' || (card.dataset.type || '') === currentFilter);
  }

  function render() {
    const filtered = getFiltered();
    const totalPages = Math.max(1, Math.ceil(filtered.length / PER_PAGE));
    if (currentPage > totalPages) currentPage = totalPages;

    cards.forEach(c => { c.style.display = 'none'; });
    const start = (currentPage - 1) * PER_PAGE;
    filtered.slice(start, start + PER_PAGE).forEach(c => { c.style.display = ''; });

    pagBox.innerHTML = '';
    if (totalPages <= 1) return;

    const makeBtn = (label, page, active, disabled) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = label;
      b.disabled = disabled;
      b.className = active
        ? 'px-3.5 py-1.5 rounded-full text-xs font-semibold btn-primary transition'
        : 'px-3.5 py-1.5 rounded-full text-xs font-semibold liquid-glass hover:bg-white/10 transition disabled:opacity-40 disabled:cursor-not-allowed';
      b.addEventListener('click', () => {
        if (disabled || page === currentPage) return;
        currentPage = page;
        render();
        document.getElementById('our-works')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
      });
      return b;
    };

    pagBox.appendChild(makeBtn('Prev', currentPage - 1, false, currentPage === 1));
    for (let i = 1; i <= totalPages; i++) {
      pagBox.appendChild(makeBtn(String(i), i, i === currentPage, false));
    }
    pagBox.appendChild(makeBtn('Next', currentPage + 1, false, currentPage === totalPages));
  }

  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      currentFilter = btn.dataset.filter || 'all';
      currentPage = 1;
      filterBtns.forEach(b => b.classList.remove('btn-primary'));
      btn.classList.add('btn-primary');
      render();
    });
  });

  render();
})();
</script>
