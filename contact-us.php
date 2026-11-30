<?php
declare(strict_types=1);

$pageTitle       = 'Contact Us';
$pageDescription = 'Contact Orizzonti Design offices in Gurugram (India) and the United Kingdom for wholesale scarves, bags, and home textile exports.';
$currentPage     = 'contact';

require __DIR__ . '/includes/layout-top.php';

$site    = siteConfig();
$india   = $site['contact']['offices']['india'];
$uk      = $site['contact']['offices']['uk'];
$mapUrl  = 'https://maps.google.com/maps?q=' . rawurlencode($india['map_query']) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
?>

<section class="page-banner">
  <div class="container page-banner__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Contact Us</span>
    </nav>
    <span class="eyebrow">Get In Touch</span>
    <h1>Contact Orizzonti</h1>
    <p>Reach our India headquarters or United Kingdom office for wholesale catalogues, custom sampling, and export partnerships.</p>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div class="card-panel">
      <h2 style="margin-bottom:0.35rem;">Send Us a Message</h2>
      <p style="margin-bottom:1.5rem;">Complete the form below and a member of our export team will get back to you promptly.</p>
      <?php require __DIR__ . '/includes/enquiry-form.php'; ?>
    </div>

    <div class="office-stack">
      <article class="office-card">
        <h3><?= e($india['title']) ?></h3>
        <ul class="office-card__list">
          <li><strong><?= e($india['company']) ?></strong></li>
          <?php foreach ($india['lines'] as $line): ?>
            <li><?= e($line) ?></li>
          <?php endforeach; ?>
          <li><strong>Tel:</strong>
            <a href="<?= e($site['contact']['phones'][0]['href']) ?>"><?= e($india['phones'][0]) ?></a>,
            <a href="<?= e($site['contact']['phones'][1]['href']) ?>"><?= e($india['phones'][1]) ?></a>
          </li>
          <li><strong>Email:</strong>
            <a href="mailto:<?= e($india['emails'][0]) ?>"><?= e($india['emails'][0]) ?></a><br>
            <a href="mailto:<?= e($india['emails'][1]) ?>"><?= e($india['emails'][1]) ?></a>
          </li>
          <li style="padding-top:0.35rem; font-weight:600; color:var(--color-ink);">
            <?= e(implode('  •  ', $india['hubs'])) ?>
          </li>
        </ul>
      </article>

      <article class="office-card">
        <h3><?= e($uk['title']) ?></h3>
        <ul class="office-card__list">
          <li><strong><?= e($uk['company']) ?></strong></li>
          <?php foreach ($uk['lines'] as $line): ?>
            <li><?= e($line) ?></li>
          <?php endforeach; ?>
          <li><strong>Tel:</strong> <a href="tel:+447887950197"><?= e($uk['phones'][0]) ?></a></li>
          <li><strong>Email:</strong> <a href="mailto:<?= e($uk['emails'][0]) ?>"><?= e($uk['emails'][0]) ?></a></li>
          <li style="padding-top:0.35rem; font-weight:600; color:var(--color-ink);">
            <?= e(implode('  •  ', $uk['hubs'])) ?>
          </li>
        </ul>
      </article>
    </div>
  </div>
</section>

<section class="section section--white" style="padding-top:2.5rem;">
  <div class="container">
    <header class="section-header" style="margin-bottom:1.75rem;">
      <span class="eyebrow">Location</span>
      <h2>Locate Our India Office</h2>
      <p><?= e($india['lines'][0] . ', ' . $india['lines'][1]) ?></p>
    </header>
    <div class="card-panel" style="padding:0.75rem;">
      <iframe
        class="map-frame"
        title="Orizzonti Design India Office Location"
        src="<?= e($mapUrl) ?>"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen
      ></iframe>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
