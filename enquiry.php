<?php
declare(strict_types=1);

$pageTitle       = 'Enquire Now';
$pageDescription = 'Submit a wholesale or export enquiry to Orizzonti Design for scarves, waxed canvas bags, leather bags, cushion covers, carpets, and rugs.';
$currentPage     = 'enquiry';

require __DIR__ . '/includes/layout-top.php';

$site = siteConfig();
?>

<section class="page-banner">
  <div class="container page-banner__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Enquire Now</span>
    </nav>
    <span class="eyebrow">Wholesale &amp; Export Desk</span>
    <h1>Send an Enquiry</h1>
    <p>Share your target styles, quantities, or private-label requirements. Our export desk typically responds within one business day.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="card-panel">
      <h2 style="margin-bottom:0.35rem;">Enquiry Information</h2>
      <p style="margin-bottom:1.5rem;">Fields marked with <span style="color:var(--color-brand);">*</span> are required.</p>
      <?php require __DIR__ . '/includes/enquiry-form.php'; ?>
    </div>

    <div class="office-stack">
      <div class="office-card">
        <h3>Direct Export Support</h3>
        <ul class="office-card__list">
          <li><strong>Phone:</strong> <a href="<?= e($site['contact']['phones'][0]['href']) ?>"><?= e($site['contact']['phones'][0]['display']) ?></a></li>
          <li><strong>Alternate:</strong> <a href="<?= e($site['contact']['phones'][1]['href']) ?>"><?= e($site['contact']['phones'][1]['display']) ?></a></li>
          <li><strong>Email:</strong> <a href="mailto:<?= e($site['contact']['emails'][0]) ?>"><?= e($site['contact']['emails'][0]) ?></a></li>
          <li><strong>Export Desk:</strong> <a href="mailto:<?= e($site['contact']['emails'][1]) ?>"><?= e($site['contact']['emails'][1]) ?></a></li>
        </ul>
      </div>

      <div class="office-card">
        <h3>Order &amp; Production Terms</h3>
        <ul class="office-card__list">
          <?php foreach ($site['terms'] as $term): ?>
            <li>&bull; <?= e($term) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="office-card">
        <h3>Global Hubs</h3>
        <p style="margin-bottom:0;">Serving retailers and fashion houses across <strong>Delhi, Dubai, London, and Milan</strong> with punctual international logistics.</p>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
