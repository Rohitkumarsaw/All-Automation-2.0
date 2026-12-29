/**
 * All Automation — Privacy-Safe Conversion Tracking (GA4)
 * Strictly NO PII (no names, emails, phone numbers, or message text).
 */
(function () {
  function trackEvent(eventName, params) {
    if (typeof window.gtag === 'function') {
      window.gtag('event', eventName, Object.assign({
        page_path: window.location.pathname
      }, params || {}));
    }
  }

  // 1. Click tracking: WhatsApp, tel:, Demo & Consultation CTAs
  document.addEventListener('click', function (e) {
    var link = e.target.closest('a, button');
    if (!link) return;

    var href = (link.getAttribute('href') || '').toLowerCase();
    var customTrack = link.getAttribute('data-track') || '';

    if (customTrack === 'demo_request' || customTrack === 'consultation_booking') {
      trackEvent(customTrack, { element_type: link.tagName.toLowerCase() });
      return;
    }

    if (href.indexOf('wa.me/') !== -1 || href.indexOf('api.whatsapp.com') !== -1) {
      trackEvent('whatsapp_click', { link_domain: 'whatsapp' });
      return;
    }

    if (href.indexOf('tel:') === 0) {
      trackEvent('tel_click', { link_type: 'phone' });
      return;
    }
  }, { passive: true });

  // 2. Server-confirmed contact form submission (URL param or success toast)
  document.addEventListener('DOMContentLoaded', function () {
    var params = new URLSearchParams(window.location.search);
    if (params.get('contact') === 'success' || params.get('status') === 'sent') {
      trackEvent('contact_form_submit_success', { source: 'url_confirm' });
    }

    var toast = document.getElementById('aaContactToast');
    if (toast && toast.textContent && toast.textContent.toLowerCase().indexOf('success') !== -1) {
      trackEvent('contact_form_submit_success', { source: 'toast_confirm' });
    }
  });
})();
