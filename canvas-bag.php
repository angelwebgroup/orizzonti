<?php
declare(strict_types=1);

$pageTitle       = 'Waxed Heavy Canvas Bags';
$pageDescription = 'Explore Orizzonti Design waxed heavy canvas bags with genuine leather trims — totes, backpacks, messengers, and weekenders. Hover or tap to flip front and back views.';
$currentPage     = 'canvas-bags';
$hasLightbox     = true;

require __DIR__ . '/includes/layout-top.php';

$bags = catalogData()['canvas_bags'];
?>

<section class="page-banner">
  <div class="container page-banner__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Collections</span> <span>/</span> <span>Canvas Bags</span>
    </nav>
    <span class="eyebrow">Signature Carryalls</span>
    <h1>Waxed Heavy Canvas Bags</h1>
    <p>Durable heavy-gauge waxed canvas paired with genuine leather trims. Hover over any dual-view style (or tap Flip) to inspect the reverse view, and click to zoom.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="product-grid">
      <?php foreach ($bags as $bag): ?>
        <?php
          $frontThumb = 'assets/images/products/canvas-bags/thumbs/' . $bag['front'] . '.webp';
          $frontFull  = 'assets/images/products/canvas-bags/' . $bag['front'] . '.webp';
          $hasBack    = !empty($bag['back']);
          $backThumb  = $hasBack ? 'assets/images/products/canvas-bags/thumbs/' . $bag['back'] . '.webp' : '';
          $backFull   = $hasBack ? 'assets/images/products/canvas-bags/' . $bag['back'] . '.webp' : '';
        ?>
        <article class="product-card">
          <div
            class="flip-stage <?= $hasBack ? 'has-back' : '' ?>"
            data-lightbox-trigger
            data-full="<?= e(assetUrl($frontFull)) ?>"
            data-back="<?= $hasBack ? e(assetUrl($backFull)) : '' ?>"
            data-code="<?= e($bag['code']) ?>"
            data-title="<?= e($bag['name']) ?>"
            data-meta="Waxed Heavy Canvas with Genuine Leather Trims"
          >
            <?php if ($hasBack): ?>
              <span class="flip-badge">Front / Back</span>
            <?php endif; ?>

            <div class="flip-inner">
              <div class="flip-face flip-face--front">
                <img src="<?= e(assetUrl($frontThumb)) ?>" alt="<?= e($bag['name']) ?> — Front view" loading="lazy" width="480" height="600">
              </div>
              <?php if ($hasBack): ?>
                <div class="flip-face flip-face--back">
                  <img src="<?= e(assetUrl($backThumb)) ?>" alt="<?= e($bag['name']) ?> — Back view" loading="lazy" width="480" height="600">
                </div>
              <?php endif; ?>
            </div>

            <?php if ($hasBack): ?>
              <button type="button" class="flip-toggle-btn" data-flip-toggle aria-pressed="false" aria-label="Flip <?= e($bag['name']) ?>">
                Flip View
              </button>
            <?php endif; ?>
          </div>

          <div class="product-card__body">
            <span class="product-card__code"><?= e($bag['code']) ?></span>
            <h3 class="product-card__title"><?= e($bag['name']) ?></h3>
            <div class="product-card__footer">
              <a class="product-card__action" href="<?= e(enquireUrl($bag['code'] . ' - ' . $bag['name'])) ?>">Enquire Style &rarr;</a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
