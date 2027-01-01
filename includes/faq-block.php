<?php
$faqItems = [
    [
        'q' => 'How much does a website, app, or automation project cost?',
        'a' => 'Pricing depends on scope and features—simple business websites start lower, while custom web apps and AI automation workflows are quoted transparently after a short discovery call. There are no hidden agency retainers, and we confirm the exact cost before work begins.',
    ],
    [
        'q' => 'What is the typical delivery timeline?',
        'a' => 'Standard business websites usually launch in about 1–2 weeks once content is ready. Custom web apps, mobile apps, and multi-step automation setups generally take around 2–6 weeks depending on integrations and testing.',
    ],
    [
        'q' => 'Do you set up WhatsApp automation and AI calling agents?',
        'a' => 'Yes—we configure WhatsApp Business automation (instant replies, lead capture, follow-ups) as well as AI chatbots and AI calling workflows tailored to your business script. Every setup is tested end-to-end with your CRM, sheets, or booking flow before handover.',
    ],
    [
        'q' => 'What are your support hours and how can I reach you?',
        'a' => 'You can reach ALL AUTOMATION directly at contact@allautomation.in or WhatsApp +91 9257796174. Our team handles calls and live support during standard India business hours (Mon–Sat, IST), with messages outside those hours answered on the next working day.',
    ],
];
?>
<section id="faq" class="py-16 px-4 max-w-4xl mx-auto" aria-labelledby="faq-heading">
  <h2 id="faq-heading" class="text-2xl md:text-3xl font-bold mb-8 text-center">
    Frequently Asked Questions
  </h2>
  <div class="space-y-4">
    <?php foreach ($faqItems as $idx => $item): ?>
      <details class="group rounded-xl border border-white/10 bg-white/5 p-5"<?php echo $idx === 0 ? ' open' : ''; ?>>
        <summary class="cursor-pointer font-semibold text-lg list-none flex justify-between items-center">
          <?php echo htmlspecialchars($item['q'], ENT_QUOTES, 'UTF-8'); ?>
          <span class="ml-3 text-sm opacity-70 group-open:rotate-45 transition">+</span>
        </summary>
        <p class="mt-3 text-sm leading-relaxed opacity-90">
          <?php echo htmlspecialchars($item['a'], ENT_QUOTES, 'UTF-8'); ?>
        </p>
      </details>
    <?php endforeach; ?>
  </div>
</section>
<script type="application/ld+json">
<?php echo json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    '@id' => 'https://allautomation.in/#faq-page',
    'mainEntity' => array_map(static function ($item) {
        return [
            '@type' => 'Question',
            'name' => $item['q'],
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
            ],
        ];
    }, $faqItems),
], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?>
</script>
