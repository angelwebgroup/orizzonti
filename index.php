<?php
declare(strict_types=1);

$pageTitle       = '';
$pageDescription = 'Orizzonti Design — Manufacturers, exporters, and wholesalers of luxury silk, linen, modal & woollen scarves, waxed canvas bags, leather bags, cushion covers, carpets, and rugs.';
$currentPage     = 'home';

require __DIR__ . '/includes/layout-top.php';

$catalog     = catalogData();
$heroSlides  = $catalog['hero_slides'];
$collections = $catalog['collections_overview'];
?>

<!-- Hero Carousel -->
<section class="hero" data-hero-slider aria-label="Featured Collections">
  <div class="hero__slides">
    <?php foreach ($heroSlides as $idx => $slide): ?>
      <article class="hero__slide <?= $idx === 0 ? 'is-active' : '' ?>" aria-hidden="<?= $idx === 0 ? 'false' : 'true' ?>">
        <img
          class="hero__bg"
          src="<?= e(assetUrl($slide['image'])) ?>"
          alt="<?= e($slide['title']) ?>"
          <?= $idx === 0 ? 'fetchpriority="high"' : 'loading="lazy"' ?>
        >
        <div class="hero__scrim"></div>
        <div class="container">
          <div class="hero__content">
            <span class="eyebrow"><?= e($slide['eyebrow']) ?></span>
            <?php if ($idx === 0): ?>
              <h1><?= e($slide['title']) ?></h1>
            <?php else: ?>
              <h2 style="font-size:clamp(2.15rem, 4.2vw, 3.5rem); color:#fff; margin-bottom:1rem;"><?= e($slide['title']) ?></h2>
            <?php endif; ?>
            <p><?= e($slide['subtitle']) ?></p>
            <div class="hero__actions">
              <a href="<?= e($slide['cta_href']) ?>" class="btn btn--primary"><?= e($slide['cta_text']) ?></a>
              <a href="enquiry.php" class="btn btn--light">Wholesale Enquiry</a>
            </div>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
  </div>

  <div class="hero__controls">
    <div class="container hero__controls-inner">
      <div class="hero__dots" role="tablist" aria-label="Slide pagination">
        <?php foreach ($heroSlides as $idx => $slide): ?>
          <button
            type="button"
            class="hero__dot <?= $idx === 0 ? 'is-active' : '' ?>"
            aria-label="Go to slide <?= $idx + 1 ?>"
            aria-current="<?= $idx === 0 ? 'true' : 'false' ?>"
          ></button>
        <?php endforeach; ?>
      </div>
      <div class="hero__arrows">
        <button type="button" class="hero__arrow" data-hero-prev aria-label="Previous slide">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <button type="button" class="hero__arrow" data-hero-next aria-label="Next slide">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
        </button>
      </div>
    </div>
  </div>
</section>

<!-- Collections Showcase -->
<section class="section">
  <div class="container">
    <header class="section-header">
      <span class="eyebrow">Our Collections</span>
      <h2>Crafted Textiles &amp; Timeless Accessories</h2>
      <p>Explore our curated wholesale ranges spanning hand-finished scarves, waxed heavy canvas &amp; full-grain leather bags, and artisanal home textiles.</p>
    </header>

    <div class="collections-grid">
      <?php foreach ($collections as $col): ?>
        <a class="collection-card" href="<?= e($col['href']) ?>">
          <div class="collection-card__media">
            <img src="<?= e(assetUrl($col['image'])) ?>" alt="<?= e($col['title']) ?>" loading="lazy" width="600" height="450">
            <span class="collection-card__badge"><?= e($col['count']) ?></span>
          </div>
          <div class="collection-card__body">
            <h3><?= e($col['title']) ?></h3>
            <p><?= e($col['description']) ?></p>
            <span class="collection-card__link">
              Explore Collection
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M5 12h14M13 5l7 7-7 7"/></svg>
            </span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Brand Story Split Section -->
<section class="section section--white">
  <div class="container split-grid">
    <div>
      <span class="eyebrow">Welcome to Orizzonti</span>
      <h2>Over Two Decades of Export Excellence</h2>
      <p>Orizzonti Design is a trusted manufacturer, exporter, and wholesaler of fine scarves, bags, and accessories. Our textural array extends from silk, viscose, jacquard, handloom, and modal to woollen scarves and luxury blends such as modal-silk and silk-cashmere — alongside our signature waxed canvas bags with genuine leather trims.</p>
      <p>The scarf is a versatile accessory that effortlessly elevates any wardrobe. While silhouettes and palettes evolve with global fashion, natural craftsmanship remains timeless. Our vibrant design team bridges Indian textile heritage with European trends for discerning retailers across the EU, UK, and Middle East.</p>
      <p>All yarns are environmentally responsible and certified AZO- and PCB-free, undergoing stringent quality checks so every shipment delivers dependable value and punctual delivery.</p>

      <div style="margin-top:1.5rem; display:flex; flex-wrap:wrap; gap:0.85rem;">
        <a href="about-us.php" class="btn btn--primary">Our Company Profile</a>
        <a href="contact-us.php" class="btn btn--outline">Meet Our Offices</a>
      </div>

      <div class="story-stats">
        <div>
          <div class="stat__num">25+</div>
          <div class="stat__label">Years of Heritage</div>
        </div>
        <div>
          <div class="stat__num">100%</div>
          <div class="stat__label">AZO &amp; PCB Free Yarns</div>
        </div>
        <div>
          <div class="stat__num">EU &amp; UK</div>
          <div class="stat__label">Primary Export Markets</div>
        </div>
      </div>
    </div>

    <div class="story-media">
      <img src="<?= e(assetUrl('assets/images/about/about-orizzonti.webp')) ?>" alt="Orizzonti Design luxury scarf styling" loading="lazy" width="600" height="750">
    </div>
  </div>
</section>

<!-- Why Orizzonti Pillars -->
<section class="section section--alt">
  <div class="container">
    <header class="section-header">
      <span class="eyebrow">Why Partner With Us</span>
      <h2>Built for International Retail Buyers</h2>
    </header>

    <div class="pillars-grid">
      <article class="pillar-card">
        <div class="pillar-card__icon" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        </div>
        <h3>Stringent Quality Control</h3>
        <p>Every scarf, bag, and home textile undergoes multi-stage inspection before dispatch to meet European retail standards.</p>
      </article>

      <article class="pillar-card">
        <div class="pillar-card__icon" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M11 20A7 7 0 0 1 9.8 6.1C15.5 5 17 4.48 19 2c1 2 2 4.18 2 8 0 5.5-4.78 10-10 10z"/><path d="M2 21c0-3 1.85-5.36 5.08-6C9.5 14.52 12 13 13 12"/></svg>
        </div>
        <h3>Eco-Conscious Materials</h3>
        <p>All yarns and dyes used across our collections are environmentally friendly and strictly AZO- and PCB-free.</p>
      </article>

      <article class="pillar-card">
        <div class="pillar-card__icon" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
        </div>
        <h3>Trend-Forward Design</h3>
        <p>Amalgamating national artistry with Milan and London fashion forecasts for fresh seasonal collections.</p>
      </article>

      <article class="pillar-card">
        <div class="pillar-card__icon" aria-hidden="true">
          <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <h3>Punctual Global Delivery</h3>
        <p>Competitive factory-direct pricing paired with our commitment to timely delivery and lasting buyer relationships.</p>
      </article>
    </div>

    <div style="margin-top:2.75rem;">
      <div class="hubs-strip" aria-label="Global Presence">
        <span class="hubs-strip__city">Delhi</span>
        <span class="hubs-strip__dot" aria-hidden="true"></span>
        <span class="hubs-strip__city">Dubai</span>
        <span class="hubs-strip__dot" aria-hidden="true"></span>
        <span class="hubs-strip__city">London</span>
        <span class="hubs-strip__dot" aria-hidden="true"></span>
        <span class="hubs-strip__city">Milan</span>
      </div>
    </div>
  </div>
</section>

<!-- Wholesale CTA -->
<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <span class="eyebrow" style="color:#f4c8d0;">B2B &amp; Wholesale Export</span>
        <h2>Looking for a Reliable Textile &amp; Accessories Partner?</h2>
        <p>Request our latest seasonal lookbook, custom private-label sampling, or wholesale pricing directly from our India or UK desk.</p>
      </div>
      <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
        <a href="enquiry.php" class="btn btn--light">Request a Quote</a>
        <a href="contact-us.php" class="btn btn--outline" style="border-color:rgba(255,255,255,0.5); color:#fff;">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
