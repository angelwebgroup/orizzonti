<?php
declare(strict_types=1);

$pageTitle       = 'Scarves Collection';
$pageDescription = 'Browse Orizzonti Design wholesale scarves — linen digital prints, hand prints, cotton viscose, cotton modal, and signature ORZ series in 70 x 180 cm.';
$currentPage     = 'scarves';
$hasLightbox     = true;

require __DIR__ . '/includes/layout-top.php';

$catalog  = catalogData();
$featured = $catalog['scarves_featured'];
$orzList  = $catalog['scarves_orz_series'];
$lookbook = $catalog['scarves_lookbook'];
?>

<section class="page-banner">
  <div class="container page-banner__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Collections</span> <span>/</span> <span>Scarves</span>
    </nav>
    <span class="eyebrow">Textile Collection</span>
    <h1>Orizzonti Scarves</h1>
    <p>Digital and hand-printed linen, breathable cotton-viscose, and soft cotton-modal blends — crafted with AZO- &amp; PCB-free yarns.</p>
  </div>
</section>

<!-- Featured Catalog Scarves with Filter & Search -->
<section class="section">
  <div class="container">
    <div class="catalog-toolbar">
      <div class="filter-pills" role="group" aria-label="Filter scarves by fabric">
        <button type="button" class="filter-pill is-active" data-filter-btn="all">All Fabrics (<?= count($featured) ?>)</button>
        <button type="button" class="filter-pill" data-filter-btn="linen">Linen &amp; Blends</button>
        <button type="button" class="filter-pill" data-filter-btn="cotton">Cotton &amp; Viscose</button>
        <button type="button" class="filter-pill" data-filter-btn="modal">Cotton Modal</button>
      </div>
      <div class="catalog-search">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
        <input type="search" placeholder="Search style code or fabric..." aria-label="Search scarves" data-catalog-search>
      </div>
    </div>

    <div class="product-grid">
      <?php foreach ($featured as $item): ?>
        <?php
          $thumb = 'assets/images/products/scarves/thumbs/' . $item['slug'] . '.webp';
          $full  = 'assets/images/products/scarves/' . $item['slug'] . '.webp';
          $meta  = $item['material'] . ' • Size: ' . $item['size'];
        ?>
        <article
          class="product-card"
          data-filter-item
          data-category="<?= e($item['category']) ?>"
          data-search-text="<?= e($item['style'] . ' ' . $item['material'] . ' ' . $item['size']) ?>"
        >
          <div
            class="product-card__media"
            data-lightbox-trigger
            data-full="<?= e(assetUrl($full)) ?>"
            data-code="<?= e($item['style']) ?>"
            data-title="<?= e($item['material']) ?>"
            data-meta="Size: <?= e($item['size']) ?> — AZO &amp; PCB Free"
          >
            <img src="<?= e(assetUrl($thumb)) ?>" alt="<?= e($item['style'] . ' — ' . $item['material']) ?>" loading="lazy" width="450" height="600">
            <span class="product-card__zoom-hint" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
            </span>
          </div>
          <div class="product-card__body">
            <span class="product-card__code"><?= e($item['style']) ?></span>
            <h3 class="product-card__title"><?= e($item['material']) ?></h3>
            <div class="product-card__meta">Size: <?= e($item['size']) ?></div>
            <div class="product-card__footer">
              <a class="product-card__action" href="<?= e(enquireUrl('Scarf ' . $item['style'] . ' (' . $item['material'] . ')')) ?>">Enquire Style &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>

    <p data-filter-empty hidden style="text-align:center; padding:2rem 0; color:var(--color-ink-muted);">
      No featured scarf styles matched your filter. Try clearing your search or browse the ORZ Signature Series below.
    </p>
  </div>
</section>

<!-- ORZ-901 to ORZ-913 Series -->
<section class="section section--white">
  <div class="container">
    <header class="section-header">
      <span class="eyebrow">Signature Series</span>
      <h2>ORZ-901 to ORZ-913 Collection</h2>
      <p>Click any design to preview in high resolution or request wholesale specifications.</p>
    </header>

    <div class="product-grid">
      <?php foreach ($orzList as $item): ?>
        <?php
          $thumb = 'assets/images/products/scarves/thumbs/' . $item['slug'] . '.webp';
          $full  = 'assets/images/products/scarves/' . $item['slug'] . '.webp';
        ?>
        <article class="product-card">
          <div
            class="product-card__media product-card__media--square"
            data-lightbox-trigger
            data-full="<?= e(assetUrl($full)) ?>"
            data-code="<?= e($item['style']) ?>"
            data-title="<?= e($item['material']) ?>"
            data-meta="Size: <?= e($item['size']) ?>"
          >
            <img src="<?= e(assetUrl($thumb)) ?>" alt="<?= e($item['style']) ?> scarf" loading="lazy" width="600" height="450">
            <span class="product-card__zoom-hint" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
            </span>
          </div>
          <div class="product-card__body">
            <span class="product-card__code"><?= e($item['style']) ?></span>
            <div class="product-card__footer" style="padding-top:0.35rem;">
              <a class="product-card__action" href="<?= e(enquireUrl('Scarf ' . $item['style'])) ?>">Enquire &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Lookbook Archive -->
<section class="section section--alt">
  <div class="container">
    <header class="section-header">
      <span class="eyebrow">Textile Archive</span>
      <h2>Additional Scarves Lookbook</h2>
      <p>Explore our broader weave, stripe, print, and colourway archive available for bulk and private-label production.</p>
    </header>

    <div class="product-grid">
      <?php foreach ($lookbook as $item): ?>
        <?php
          $thumb = 'assets/images/products/scarves/thumbs/' . $item['slug'] . '.webp';
          $full  = 'assets/images/products/scarves/' . $item['slug'] . '.webp';
        ?>
        <article class="product-card">
          <div
            class="product-card__media product-card__media--square"
            data-lightbox-trigger
            data-full="<?= e(assetUrl($full)) ?>"
            data-code="<?= e($item['style']) ?>"
            data-title="Orizzonti Lookbook Scarf"
            data-meta="<?= e($item['material']) ?>"
          >
            <img src="<?= e(assetUrl($thumb)) ?>" alt="<?= e($item['style']) ?> lookbook scarf" loading="lazy" width="600" height="450">
            <span class="product-card__zoom-hint" aria-hidden="true">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3M11 8v6M8 11h6"/></svg>
            </span>
          </div>
          <div class="product-card__body">
            <span class="product-card__code"><?= e($item['style']) ?></span>
            <div class="product-card__footer" style="padding-top:0.35rem;">
              <a class="product-card__action" href="<?= e(enquireUrl('Scarf ' . $item['style'])) ?>">Enquire &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
