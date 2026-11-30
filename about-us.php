<?php
declare(strict_types=1);

$pageTitle       = 'About Us';
$pageDescription = 'Learn about Orizzonti Design — our heritage as an exporter and wholesaler of luxury scarves, waxed canvas bags, leather bags, and home textiles for EU and UK retailers.';
$currentPage     = 'about';

require __DIR__ . '/includes/layout-top.php';
?>

<section class="page-banner">
  <div class="container page-banner__inner">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>About Us</span>
    </nav>
    <span class="eyebrow">Company Profile</span>
    <h1>About Orizzonti Design</h1>
    <p>Bridging artisanal Indian craftsmanship with contemporary European fashion for global retail partners.</p>
  </div>
</section>

<section class="section section--white">
  <div class="container split-grid">
    <div>
      <span class="eyebrow">Our Story</span>
      <h2>Craftsmanship, Quality &amp; Lasting Partnerships</h2>
      <p>Orizzonti Design has been a dedicated manufacturer, exporter, and wholesaler of scarves and fashion accessories for over two decades. Our textural array extends from silk, viscose, jacquard, handloom, and modal to woollen scarves and refined blends like modal-silk and silk-cashmere. Alongside our textiles, our waxed heavy canvas bags with leather trims stand out as favourites in international markets.</p>
      <p>The scarf is a versatile accessory that brightens and transforms any ensemble — from a tailored formal silhouette to an effortless everyday look. While colours and patterns evolve with each season, authentic natural fabrics retain a timeless appeal. Bringing together national and international styles is at the heart of what we create.</p>
      <p>Our team is young, vibrant, and closely attuned to emerging seasonal trends. Serving reputable retailers primarily across the European Union and United Kingdom, every piece undergoes a stringent and comprehensive quality check prior to export.</p>
      <p>All yarns used in our collections are environmentally friendly and completely AZO- and PCB-free. Despite the meticulous detailing and skilled handwork invested in every product, we maintain competitive factory-direct pricing and stand firmly behind our policy of timely delivery.</p>
    </div>

    <div class="story-media">
      <img src="<?= e(assetUrl('assets/images/about/about-orizzonti.webp')) ?>" alt="Orizzonti Design craftsmanship showcase" width="600" height="750">
    </div>
  </div>
</section>

<section class="section section--alt">
  <div class="container">
    <header class="section-header">
      <span class="eyebrow">Our Standards</span>
      <h2>What Sets Orizzonti Apart</h2>
    </header>
    <div class="pillars-grid">
      <article class="pillar-card">
        <h3>Natural &amp; Blended Fabrics</h3>
        <p>Silk, linen, modal, viscose, jacquard, handloom, fine cotton, wool, and cashmere blends sourced with care.</p>
      </article>
      <article class="pillar-card">
        <h3>AZO &amp; PCB Free</h3>
        <p>Environmentally conscious yarns and dyeing processes compliant with European textile safety standards.</p>
      </article>
      <article class="pillar-card">
        <h3>Comprehensive QC</h3>
        <p>Every order passes thorough weave, colour-fastness, stitching, and finishing inspection prior to shipment.</p>
      </article>
      <article class="pillar-card">
        <h3>On-Time Delivery</h3>
        <p>Dependable production schedules designed around seasonal retail calendars in London, Milan, Delhi, and Dubai.</p>
      </article>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Ready to Explore Our Collections?</h2>
        <p>Browse our latest scarves, waxed canvas bags, leather bags, and home textiles or connect with our export team.</p>
      </div>
      <div style="display:flex; gap:0.85rem; flex-wrap:wrap;">
        <a href="plain-scarves.php" class="btn btn--light">View Scarves</a>
        <a href="enquiry.php" class="btn btn--outline" style="border-color:rgba(255,255,255,0.5); color:#fff;">Send Enquiry</a>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/layout-bottom.php'; ?>
