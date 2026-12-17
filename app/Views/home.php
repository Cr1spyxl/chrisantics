<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow">Welcome to my ant world</p>
        <h1>Small ants.<br><em>Big adventures.</em></h1>
        <p class="lead">Meet my colonies and see what they get up to.</p>
        <a class="button" href="<?= site_url('species') ?>">
            Meet the ants
        </a>
    </div>
    <div class="hero-photo">
        <img src="<?= base_url('images/carebcol.png') ?>" alt="Carebara diversa ants">
        <span>BUSY DAYS IN THE NEST</span>
    </div>
</section>

<section class="intro">
    <p class="eyebrow">A hobby of tiny details</p>
    <h2>Look closely. There is always something happening.</h2>
    <p>Follow a trail, watch the workers, and discover how each colony lives.</p>
</section>

<a class="queen-spotlight" href="<?= site_url('queen-spotting') ?>">
    <span class="queen-spotlight-art" aria-hidden="true">01</span>
    <span class="queen-spotlight-copy"><span class="eyebrow">New keeper? Start here</span><strong>How to spot an ant queen</strong><span class="queen-spotlight-description">Learn the key clues: body shape, wings, and what to check after a mating flight.</span></span>
    <span class="queen-spotlight-arrow" aria-hidden="true">&#8599;</span>
</a>

<section class="section keeper-story" id="story">
    <div class="story-copy">
        <p class="eyebrow">How the hobby began</p>
        <h2>One queen started it all.</h2>
        <p>A trap-jaw ant queen first made me want to learn antkeeping. Watching her powerful jaws and careful movements turned my curiosity into a hobby.</p>
        <p>On November 12, I found an <em>Odontomachus infandus</em> queen on a towel. My <em>Carebara diversa</em> colony and two <em>Solenopsis geminata</em> colonies came from sellers in the Philippines. Each one gives me something new to observe.</p>
        <a class="text-link" href="<?= site_url('antkeeping') ?>">Explore the beginner's field guide</a>
    </div>
    <img loading="lazy" src="<?= base_url('images/IMG_3394.PNG') ?>" alt="A trap-jaw queen on a yellow towel">
</section>

<section class="section ant-carousel-section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">From my camera roll</p>
            <h2>Colony moments</h2>
        </div>
    </div>

    <div class="photo-carousel" id="ant-photos">
        <?php foreach ($photos as $photo): ?>
            <figure>
                <button class="gallery-zoom" type="button" data-full-image="<?= base_url('images/' . rawurlencode($photo['file'])) ?>" data-caption="<?= esc($photo['title'], 'attr') ?>" aria-label="Open photo: <?= esc($photo['title'], 'attr') ?>">
                    <img loading="lazy" src="<?= base_url('images/' . rawurlencode($photo['file'])) ?>" alt="<?= esc($photo['title'], 'attr') ?>">
                    <span class="zoom-hint">Open photo</span>
                </button>
                <figcaption><?= esc($photo['title']) ?></figcaption>
            </figure>
        <?php endforeach; ?>
    </div>
    <a class="button camera-roll-link" href="<?= site_url('gallery') ?>">See all photos</a>
</section>

<section class="section photo-feature">
    <div>
        <p class="eyebrow">A little antkeeping</p>
        <h2>Care, patience, curiosity.</h2>
        <p class="lead">
            I am learning as I go. Here are simple notes about queens, workers,
            and caring for a colony.
        </p>
        <a class="text-link" href="<?= site_url('antkeeping') ?>">Read the simple guide</a>
    </div>
    <img
        loading="lazy"
        src="<?= base_url('images/odontomachusfeeding.png') ?>"
        alt="Odontomachus ants feeding"
    >
</section>

<?= $this->endSection() ?>
