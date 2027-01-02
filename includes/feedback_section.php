<?php
$csrfToken = function_exists('csrfToken') ? csrfToken() : (string)($_SESSION['csrf_token'] ?? '');
?>
<section id="feedback" class="max-w-5xl mx-auto px-4 sm:px-6 py-14" aria-labelledby="feedback-heading">
  <div class="liquid-glass rounded-3xl p-6 sm:p-8 border border-white/10 space-y-6">
    <div>
      <span class="inline-block text-xs font-semibold uppercase tracking-wider px-3 py-1 rounded-full bg-cyan-500/15 text-cyan-400 mb-2">
        Product Roadmap Input
      </span>
      <h2 id="feedback-heading" class="text-2xl sm:text-3xl font-bold tracking-tight">
        Feedback &amp; Feature Suggestions
      </h2>
      <p class="text-sm opacity-80 mt-1 max-w-2xl">
        Share your experience, workflow ideas, or improvement requests. Every entry goes directly to our Admin Panel for upcoming updates.
      </p>
    </div>

    <form id="aa-feedback-form" method="POST" action="/api/submit_feedback.php" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
      <input type="text" name="website_hp" value="" tabindex="-1" autocomplete="off" class="hidden" aria-hidden="true">

      <div>
        <label for="fb-name" class="block text-xs font-semibold mb-1.5 opacity-85">Your Name *</label>
        <input id="fb-name" name="name" type="text" required minlength="2" maxlength="120"
               placeholder="e.g. Amit Kumar" class="input-glass w-full rounded-xl px-4 py-2.5 text-sm">
      </div>

      <div>
        <label for="fb-email" class="block text-xs font-semibold mb-1.5 opacity-85">Email (Optional)</label>
        <input id="fb-email" name="email" type="email" maxlength="160"
               placeholder="you@example.com" class="input-glass w-full rounded-xl px-4 py-2.5 text-sm">
      </div>

      <div>
        <label for="fb-type" class="block text-xs font-semibold mb-1.5 opacity-85">Type</label>
        <select id="fb-type" name="type" class="input-glass w-full rounded-xl px-4 py-2.5 text-sm">
          <option value="suggestion">Improvement Suggestion</option>
          <option value="feature_request">New Feature Request</option>
          <option value="feedback">General Feedback</option>
          <option value="bug_report">Bug / UI Issue</option>
        </select>
      </div>

      <div>
        <label for="fb-rating" class="block text-xs font-semibold mb-1.5 opacity-85">Rating</label>
        <select id="fb-rating" name="rating" class="input-glass w-full rounded-xl px-4 py-2.5 text-sm">
          <option value="5" selected>5 ★ — Excellent</option>
          <option value="4">4 ★ — Good</option>
          <option value="3">3 ★ — Average</option>
          <option value="2">2 ★ — Needs Work</option>
          <option value="1">1 ★ — Poor</option>
        </select>
      </div>

      <div class="sm:col-span-2">
        <label for="fb-message" class="block text-xs font-semibold mb-1.5 opacity-85">Feedback / Suggestion *</label>
        <textarea id="fb-message" name="message" rows="4" required minlength="10" maxlength="3000"
                  placeholder="Tell us what we should improve or build next..."
                  class="input-glass w-full rounded-xl px-4 py-2.5 text-sm"></textarea>
      </div>

      <div class="sm:col-span-2 flex flex-wrap items-center justify-between gap-3">
        <p id="fb-status" class="text-sm opacity-85" role="status" aria-live="polite"></p>
        <button type="submit" id="fb-submit-btn" class="btn-primary px-6 py-2.5 rounded-xl text-sm font-semibold">
          Submit Feedback
        </button>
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
