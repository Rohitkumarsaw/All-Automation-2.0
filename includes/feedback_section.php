<?php
$csrfToken = function_exists('csrfToken') ? csrfToken() : (string)($_SESSION['csrf_token'] ?? '');
?>
<section id="feedback" class="aa-fb-wrap" aria-labelledby="feedback-heading">
  <style>
    .aa-fb-wrap{max-width:1120px;margin:0 auto;padding:44px 16px;font-family:system-ui,-apple-system,Segoe UI,Roboto,sans-serif}
    .aa-fb-card{background:#ffffff;border:1px solid #e5e7eb;border-radius:24px;padding:28px;color:#0f172a;box-shadow:0 1px 2px rgba(15,23,42,0.04)}
    html.dark .aa-fb-card,.dark .aa-fb-card{background:rgba(255,255,255,0.04);border-color:rgba(255,255,255,0.14);color:#f8fafc}
    .aa-fb-badge{display:inline-block;font-size:11px;font-weight:700;letter-spacing:.08em;text-transform:uppercase;padding:5px 12px;border-radius:999px;background:rgba(8,145,178,0.12);color:#0e7490;margin-bottom:10px}
    html.dark .aa-fb-badge,.dark .aa-fb-badge{background:rgba(34,211,238,0.15);color:#67e8f9}
    .aa-fb-title{margin:0 0 6px;font-size:clamp(1.5rem,2.5vw,2rem);font-weight:700;letter-spacing:-0.02em}
    .aa-fb-sub{margin:0 0 22px;font-size:0.92rem;opacity:0.78;max-width:680px}
    .aa-fb-grid{display:grid;grid-template-columns:1fr;gap:16px}
    @media (min-width:768px){.aa-fb-grid{grid-template-columns:repeat(2,minmax(0,1fr))}}
    .aa-fb-field{display:flex;flex-direction:column;gap:6px;min-width:0}
    .aa-fb-field--full{grid-column:1/-1}
    .aa-fb-label{font-size:12px;font-weight:600;opacity:0.88}
    .aa-fb-control{width:100%;box-sizing:border-box;border-radius:12px;border:1px solid #d1d5db;background:#ffffff;color:#0f172a;padding:11px 14px;font-size:14px;font-family:inherit;outline:none}
    html.dark .aa-fb-control,.dark .aa-fb-control{background:rgba(15,23,42,0.75);border-color:rgba(255,255,255,0.18);color:#f8fafc}
    .aa-fb-control:focus{border-color:#0891b2;box-shadow:0 0 0 3px rgba(8,145,178,0.16)}
    .aa-fb-textarea{min-height:120px;resize:vertical}
    .aa-fb-footer{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-top:4px}
    .aa-fb-status{margin:0;font-size:13px;opacity:0.85}
    .aa-fb-btn{border:0;border-radius:999px;padding:11px 24px;font-size:14px;font-weight:600;background:#0f172a;color:#ffffff;cursor:pointer}
    html.dark .aa-fb-btn,.dark .aa-fb-btn{background:#0891b2;color:#ffffff}
    .aa-fb-btn:disabled{opacity:0.6;cursor:not-allowed}
    .aa-fb-hp{position:absolute;left:-9999px;width:1px;height:1px;opacity:0;pointer-events:none}
  </style>

  <div class="aa-fb-card">
    <span class="aa-fb-badge">Product Roadmap Input</span>
    <h2 id="feedback-heading" class="aa-fb-title">Feedback &amp; Feature Suggestions</h2>
    <p class="aa-fb-sub">
      Share your experience, workflow ideas, or improvement requests. Every entry goes directly to our Admin Panel for upcoming updates.
    </p>

    <form id="aa-feedback-form" method="POST" action="/api/submit_feedback.php" class="aa-fb-grid">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" class="aa-fb-hp" aria-hidden="true">

      <div class="aa-fb-field">
        <label for="fb-name" class="aa-fb-label">Your Name *</label>
        <input id="fb-name" name="name" type="text" required minlength="2" maxlength="120"
               placeholder="e.g. Amit Kumar" class="aa-fb-control">
      </div>

      <div class="aa-fb-field">
        <label for="fb-email" class="aa-fb-label">Email (Optional)</label>
        <input id="fb-email" name="email" type="email" maxlength="160"
               placeholder="you@example.com" class="aa-fb-control">
      </div>

      <div class="aa-fb-field">
        <label for="fb-type" class="aa-fb-label">Type</label>
        <select id="fb-type" name="type" class="aa-fb-control">
          <option value="suggestion">Improvement Suggestion</option>
          <option value="feature_request">New Feature Request</option>
          <option value="feedback">General Feedback</option>
          <option value="bug_report">Bug / UI Issue</option>
        </select>
      </div>

      <div class="aa-fb-field">
        <label for="fb-rating" class="aa-fb-label">Rating</label>
        <select id="fb-rating" name="rating" class="aa-fb-control">
          <option value="5" selected>5 ★ — Excellent</option>
          <option value="4">4 ★ — Good</option>
          <option value="3">3 ★ — Average</option>
          <option value="2">2 ★ — Needs Work</option>
          <option value="1">1 ★ — Poor</option>
        </select>
      </div>

      <div class="aa-fb-field aa-fb-field--full">
        <label for="fb-message" class="aa-fb-label">Feedback / Suggestion *</label>
        <textarea id="fb-message" name="message" required minlength="10" maxlength="3000"
                  placeholder="Tell us what we should improve or build next..."
                  class="aa-fb-control aa-fb-textarea"></textarea>
      </div>

      <div class="aa-fb-field--full aa-fb-footer">
        <p id="fb-status" class="aa-fb-status" role="status" aria-live="polite"></p>
        <button type="submit" id="fb-submit-btn" class="aa-fb-btn">Submit Feedback</button>
      </div>
    </form>
  </div>
</section>

<script>
(() => {
  const form = document.getElementById('aa-feedback-form');
  if (!form) return;
  const statusEl = document.getElementById('fb-status');
  const btn = document.getElementById('fb-submit-btn');

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    btn.disabled = true;
    statusEl.textContent = 'Submitting...';
    try {
      const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
      const data = await res.json();
      if (!res.ok || !data.ok) {
        statusEl.textContent = data.error || 'Could not submit feedback.';
      } else {
        statusEl.textContent = data.message || 'Thank you for your feedback!';
        form.reset();
      }
    } catch (_) {
      statusEl.textContent = 'Network error. Please try again.';
    } finally {
      btn.disabled = false;
    }
  });
})();
</script>
