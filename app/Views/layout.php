<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="A field journal for curious ants, careful keepers, and the small worlds they build.">
  <title>ChrisAntics</title>
  <link rel="icon" type="image/png" href="<?= base_url('images/ChrisAntics%20Ant%20Emblem%20Logo.png') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/site.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/hobby.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/custom.css?v=4') ?>">
  <script src="<?= base_url('assets/site.js') ?>" defer></script>
</head>
<body>
<header class="site-header">
 <a class="wordmark" href="<?= site_url('/') ?>" aria-label="ChrisAntics home"><img class="brand-logo" src="<?= base_url('images/ChrisAntics%20Ant%20Emblem%20Logo.png') ?>" alt="ChrisAntics ant emblem"><span>ChrisAntics<small>Antkeeping in the Philippines</small></span></a>
 <nav aria-label="Main navigation"><a href="<?= site_url('/') ?>#story">My story</a><a href="<?= site_url('antkeeping') ?>">Field guide</a><a class="nav-queen" href="<?= site_url('queen-spotting') ?>">Spot a queen</a><a href="<?= site_url('species') ?>">My ants</a><a href="<?= site_url('gallery') ?>">Camera roll</a><a class="header-cta" href="https://www.youtube.com/@chrisantskeeping" target="_blank" rel="noopener noreferrer">Watch on YouTube</a></nav>
</header>
<main>
    <div class="site-decor" aria-hidden="true">
        <img class="site-decor-plant" src="<?= base_url('images/plantt.png') ?>" alt="">
        <img class="site-decor-ants" src="<?= base_url('images/antsmarching.png') ?>" alt="">
    </div>
    <?= $this->renderSection('content') ?>
</main>
<footer>
    <span>&copy; <?= date('Y') ?> ChrisAntics. Personal antkeeping journal.</span>
    <a href="<?= site_url('antkeeping') ?>">A keeper's notes</a>
    <a class="subscribe-button" href="https://www.youtube.com/@chrisantskeeping" target="_blank" rel="noopener noreferrer">Subscribe on YouTube</a>
</footer>
<dialog class="photo-lightbox" id="photo-lightbox" aria-label="Photo viewer">
    <button class="lightbox-close" type="button" aria-label="Close photo">&times;</button>
    <button class="lightbox-previous" type="button" aria-label="Previous photo">&larr;</button>
    <img src="" alt="">
    <p></p>
    <button class="lightbox-next" type="button" aria-label="Next photo">&rarr;</button>
</dialog>
</body></html>
