<?php
declare(strict_types=1);

require_once __DIR__ . '/helpers.php';
sendSecurityHeaders();

$site        = siteConfig();
$pageTitle   = isset($pageTitle) && $pageTitle !== '' ? $pageTitle . ' | ' . $site['brand']['name'] : $site['seo']['default_title'];
$pageDesc    = $pageDescription ?? $site['seo']['default_description'];
$currentPage = $currentPage ?? 'home';
$hasLightbox = $hasLightbox ?? false;
?><!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>">
  <meta name="theme-color" content="#8f4b5a">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($site['brand']['name']) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDesc) ?>">

  <link rel="icon" href="<?= e(assetUrl($site['brand']['favicon'])) ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(assetUrl('assets/css/main.css')) ?>">
</head>
<body>
  <!-- Top Contact Bar -->
  <div class="topbar">
    <div class="container topbar__inner">
      <div class="topbar__group">
        <a class="topbar__link" href="<?= e($site['contact']['phones'][0]['href']) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <?= e($site['contact']['phones'][0]['display']) ?>
        </a>
        <a class="topbar__link" href="mailto:<?= e($site['contact']['emails'][0]) ?>">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
          <?= e($site['contact']['emails'][0]) ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Main Navigation Header -->
  <header class="site-header">
    <div class="container site-header__inner">
      <a class="brand-logo" href="index.php" aria-label="<?= e($site['brand']['name']) ?> — Home">
        <img src="<?= e(assetUrl($site['brand']['logo'])) ?>" alt="<?= e($site['brand']['name']) ?>" width="192" height="52">
      </a>

      <nav class="nav-desktop" aria-label="Primary Navigation">
        <ul class="nav-list">
          <?php foreach ($site['nav'] as $item): ?>
            <?php
              $children = $item['children'] ?? [];
              $hasSub   = !empty($children);
              $active   = isNavActive($item['slug'], $currentPage, $children);
            ?>
            <li class="nav-item <?= $hasSub ? 'nav-item--has-dropdown' : '' ?>">
              <a class="nav-link <?= $active ? 'is-active' : '' ?>" href="<?= e($item['href']) ?>"<?= $active ? ' aria-current="page"' : '' ?>>
                <?= e($item['label']) ?>
                <?php if ($hasSub): ?>
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                <?php endif; ?>
              </a>
              <?php if ($hasSub): ?>
                <ul class="nav-dropdown">
                  <?php foreach ($children as $child): ?>
                    <?php $childActive = ($child['slug'] === $currentPage); ?>
                    <li>
                      <a href="<?= e($child['href']) ?>" class="<?= $childActive ? 'is-active' : '' ?>">
                        <?= e($child['label']) ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            </li>
          <?php endforeach; ?>
        </ul>
      </nav>

      <button class="nav-toggle" type="button" data-nav-toggle aria-label="Open menu" aria-expanded="false">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-drawer-backdrop" data-drawer-backdrop></div>
  <aside class="mobile-drawer" data-mobile-drawer aria-label="Mobile Navigation">
    <div class="mobile-drawer__head">
      <strong><?= e($site['brand']['name']) ?></strong>
      <button class="nav-toggle" type="button" data-drawer-close aria-label="Close menu" style="display:inline-flex;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M18 6 6 18M6 6l12 12"/></svg>
      </button>
    </div>
    <ul class="mobile-nav">
      <?php foreach ($site['nav'] as $item): ?>
        <?php
          $children = $item['children'] ?? [];
          $active   = isNavActive($item['slug'], $currentPage, $children);
        ?>
        <li>
          <a href="<?= e($item['href']) ?>" class="<?= $active ? 'is-active' : '' ?>"><?= e($item['label']) ?></a>
          <?php if (!empty($children)): ?>
            <ul class="mobile-nav__sub">
              <?php foreach ($children as $child): ?>
                <li>
                  <a href="<?= e($child['href']) ?>" class="<?= ($child['slug'] === $currentPage) ? 'is-active' : '' ?>">
                    <?= e($child['label']) ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
    <div style="margin-top:auto; padding-top:1rem; border-top:1px solid var(--color-border); font-size:0.86rem; color:var(--color-ink-muted);">
      <div><a href="<?= e($site['contact']['phones'][0]['href']) ?>"><?= e($site['contact']['phones'][0]['display']) ?></a></div>
      <div><a href="mailto:<?= e($site['contact']['emails'][0]) ?>"><?= e($site['contact']['emails'][0]) ?></a></div>
    </div>
  </aside>

  <main id="main-content">
