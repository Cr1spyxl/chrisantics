<?= $this->extend('layout') ?><?= $this->section('content') ?>
<section class="page-head"><p class="eyebrow">From my camera roll</p><h1>Colony moments.</h1><p class="lead">A few things I’ve caught while checking in on my ants. I’ll add more as the colonies grow.</p></section>
<div class="photo-grid gallery-grid">
    <?php foreach ($photos as $photo): ?>
        <figure>
            <button class="gallery-zoom" type="button" data-full-image="<?= base_url('images/' . rawurlencode($photo['file'])) ?>" data-caption="<?= esc($photo['title'], 'attr') ?>" aria-label="Zoom in: <?= esc($photo['title'], 'attr') ?>">
                <img loading="lazy" src="<?= base_url('images/' . rawurlencode($photo['file'])) ?>" alt="<?= esc($photo['title'], 'attr') ?>">
                <span class="zoom-hint">Click to zoom ⤢</span>
            </button>
            <figcaption><?= esc($photo['title']) ?></figcaption>
        </figure>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
