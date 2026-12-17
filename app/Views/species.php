<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<section class="page-head">
    <p class="eyebrow">My antkeeping journal</p>
    <h1>Meet my colonies.</h1>
    <p class="lead">These are the ants that sparked my curiosity. I’m adding photos and notes as I learn more about each colony.</p>
</section>

<div class="species-list">
    <article>
        <span class="species-index">01</span>
        <div>
            <h2><i>Solenopsis geminata</i></h2>
            <p>I keep two colonies from a seller in the Philippines. This species has small workers and larger, broad-headed majors. I’m watching how both sizes move around the nest and respond to food.</p>
        </div>
        <img loading="lazy" src="<?= base_url('images/solenopsis.png') ?>" alt="My Solenopsis geminata colonies and their setup">
    </article>
    <article>
        <span class="species-index">02</span>
        <div>
            <h2><i>Odontomachus infandus</i></h2>
            <p>I found this trap-jaw queen on a towel on November 12. Seeing her powerful jaws and careful movements made me want to learn more about ants and start keeping them.</p>
        </div>
        <img loading="lazy" src="<?= base_url('images/odontomachus.png') ?>" alt="My Odontomachus infandus ant">
    </article>
    <article>
        <span class="species-index">03</span>
        <div>
            <h2><i>Carebara diversa</i></h2>
            <p>I got this colony from a seller in the Philippines. Carebara diversa is known for its range of worker sizes, from tiny minors to much larger majors. I’m keeping an eye on its growth and making sure the setup stays secure.</p>
        </div>
        <img loading="lazy" src="<?= base_url('images/careb.PNG') ?>" alt="My Carebara diversa colony">
    </article>
    <article>
        <span class="species-index">04</span>
        <div>
            <h2><i>Pheidole noda</i></h2>
            <p>This is my newest colony, pictured in its founding tube. Pheidole noda has small minor workers and larger, broad-headed majors. I’m adding notes as I watch this colony develop.</p>
        </div>
        <img loading="lazy" src="<?= base_url('images/pheidolenoda.JPG') ?>" alt="My Pheidole noda colony in its founding tube">
    </article>
</div>

<section class="note-panel">
    <p class="eyebrow">Still learning</p>
    <h2>Every colony teaches me something new.</h2>
    <p>I use this journal to keep the moments I notice and the questions I’m still working out. For general care notes, visit my <a href="<?= site_url('antkeeping') ?>">beginner’s field guide</a>.</p>
</section>

<?= $this->endSection() ?>
