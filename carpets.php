<?php
declare(strict_types=1);

$pageTitle       = 'Carpets Collection';
$pageDescription = 'Browse Orizzonti Design handwoven carpets for export and wholesale interiors. Click any carpet for a full-resolution preview.';
$currentPage     = 'carpets';
$hasLightbox     = true;

require __DIR__ . '/includes/layout-top.php';

$items = catalogData()['carpets'];
?>

<section class="page-banner">
  <div class="container page-banner__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Collections</span> <span>/</span> <span>Carpets</span>
    </nav>
    <span class="eyebrow">Floor Furnishings</span>
    <h1>Handwoven Carpets</h1>
    <p>Artisanal woven carpets combining enduring craftsmanship, rich patterns, and export-grade quality control.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="product-grid product-grid--3">
      <?php foreach ($items as $item): ?>
        <?php
          $thumb = 'assets/images/products/carpets/thumbs/' . $item['slug'] . '.webp';
          $full  = 'assets/images/products/carpets/' . $item['slug'] . '.webp';
        ?>
        <article class="product-card">
          <div
            class="product-card__media product-card__media--square"
            data-lightbox-trigger
            data-full="<?= e(assetUrl($full)) ?>"
            data-code="<?= e($item['code']) ?>"
            data-title="<?= e($item['name']) ?>"
            data-meta="Handwoven Carpet — Custom Sizes Available on Bulk Orders"
          >
            <img src="<?= e(assetUrl($thumb)) ?>" alt="<?= e($item['name']) ?>" loading="lazy" width="600" height="450">
            <span class="product-card__zoom-hint" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
            </span>
          </div>
          <div class="product-card__body">
            <span class="product-card__code"><?= e($item['code']) ?></span>
            <h3 class="product-card__title"><?= e($item['name']) ?></h3>
            <div class="product-card__footer">
              <a class="product-card__action" href="<?= e(enquireUrl($item['code'] . ' - ' . $item['name'])) ?>">Enquire Style &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
