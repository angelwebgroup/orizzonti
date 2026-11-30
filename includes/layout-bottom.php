  </main>

  <?php if (!empty($hasLightbox)): ?>
  <!-- Global Product Lightbox -->
  <div class="lightbox" data-lightbox aria-hidden="true" role="dialog" aria-modal="true" aria-label="Product Preview">
    <div class="lightbox__dialog">
      <button type="button" class="lightbox__close" data-lb-close aria-label="Close preview">&times;</button>
      <div class="lightbox__stage">
        <button type="button" class="lightbox__nav lightbox__nav--prev" data-lb-prev aria-label="Previous item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m15 18-6-6 6-6"/></svg>
        </button>
        <img src="" alt="" data-lb-img>
        <button type="button" class="lightbox__nav lightbox__nav--next" data-lb-next aria-label="Next item">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m9 18 6-6-6-6"/></svg>
        </button>
      </div>
      <div class="lightbox__info">
        <span class="product-card__code" data-lb-code></span>
        <h3 data-lb-title style="margin-bottom:0;"></h3>
        <p data-lb-meta style="font-size:0.92rem; margin-bottom:0.5rem;"></p>

        <div class="lightbox__view-switch" data-lb-switch hidden>
          <button type="button" class="filter-pill is-active" data-lb-front>Front View</button>
          <button type="button" class="filter-pill" data-lb-back>Back / Detail View</button>
        </div>

        <div style="margin-top:0.75rem; display:flex; flex-wrap:wrap; gap:0.65rem;">
          <a href="enquiry.php" class="btn btn--primary btn--sm" data-lb-enquire>Enquire About Style</a>
        </div>
      </div>
    </div>
  </div>
  <?php endif; ?>

  <!-- Site Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a class="footer-logo-box" href="index.php">
            <img src="<?= e(assetUrl($site['brand']['logo'])) ?>" alt="<?= e($site['brand']['name']) ?>" width="148" height="40">
          </a>
          <p>Manufacturers, exporters, and wholesalers of fine scarves, waxed heavy canvas &amp; leather bags, and home textiles serving leading retailers across Europe, the UK, and the Middle East.</p>
        </div>

        <div>
          <h4>Collections</h4>
          <ul class="footer-links">
            <li><a href="plain-scarves.php">Scarves &amp; Stoles</a></li>
            <li><a href="canvas-bag.php">Waxed Canvas Bags</a></li>
            <li><a href="leather-bag.php">Heavy Leather Bags</a></li>
            <li><a href="cushion_cover.php">Cushion Covers</a></li>
            <li><a href="carpets.php">Carpets</a></li>
            <li><a href="rugs.php">Rugs</a></li>
          </ul>
        </div>

        <div>
          <h4>Terms &amp; Policies</h4>
          <ul class="footer-links">
            <?php foreach ($site['terms'] as $term): ?>
              <li><?= e($term) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>

        <div>
          <h4>Contact Us</h4>
          <ul class="footer-links">
            <li><?= e($site['contact']['offices']['india']['lines'][0]) ?>, <?= e($site['contact']['offices']['india']['lines'][1]) ?></li>
            <li>
              <a href="<?= e($site['contact']['phones'][0]['href']) ?>"><?= e($site['contact']['phones'][0]['display']) ?></a> /
              <a href="<?= e($site['contact']['phones'][1]['href']) ?>"><?= e($site['contact']['phones'][1]['display']) ?></a>
            </li>
            <li><a href="mailto:<?= e($site['contact']['emails'][0]) ?>"><?= e($site['contact']['emails'][0]) ?></a></li>
            <li><a href="mailto:<?= e($site['contact']['emails'][1]) ?>"><?= e($site['contact']['emails'][1]) ?></a></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <div>&copy; <?= date('Y') ?> <?= e($site['brand']['name']) ?>. All rights reserved.</div>
        <div style="display:flex; gap:1.25rem; flex-wrap:wrap;">
          <a href="index.php">Home</a>
          <a href="about-us.php">About Us</a>
          <a href="plain-scarves.php">Products</a>
          <a href="enquiry.php">Enquiry</a>
          <a href="contact-us.php">Contact</a>
        </div>
      </div>
    </div>
  </footer>

  <button type="button" class="back-to-top" aria-label="Back to top">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m18 15-6-6-6 6"/></svg>
  </button>

  <script src="<?= e(assetUrl('assets/js/main.js')) ?>" defer></script>
</body>
</html>
