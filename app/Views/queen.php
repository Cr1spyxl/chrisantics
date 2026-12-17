<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<article class="queen-page">
    <header class="queen-hero">
        <div class="queen-hero-copy">
            <p class="eyebrow">Beginner's field note</p>
            <h1>How to spot an <em>ant queen</em></h1>
            <p class="lead">Look for a few clues together. A large ant alone is not enough to confirm a queen.</p>
            <a class="queen-jump-link" href="#queen-checklist">See the four clues <span aria-hidden="true">&darr;</span></a>
        </div>
        <figure class="queen-hero-photo">
            <img src="<?= base_url('images/qaueenant.png') ?>" alt="Close-up showing an ant queen's sturdy middle body and abdomen">
            <figcaption>Notice her sturdy middle body</figcaption>
        </figure>
    </header>

    <section class="queen-flight-note" aria-label="Ant nuptial flights">
        <span class="queen-note-label">After a mating flight</span>
        <p>Winged queens and males leave the nest to mate. A queen may land, shed her wings, then search for a nest site. Flights vary by species. The timing and place are helpful clues, but they are not proof.</p>
    </section>

    <section class="queen-identification" id="queen-checklist">
        <div class="queen-section-heading">
            <p class="eyebrow">Look closely</p>
            <h2>Four clues to check</h2>
        </div>
        <div class="queen-clues">
            <article>
                <span class="queen-clue-number">01 / THORAX</span>
                <h3>A strong middle</h3>
                <p>A queen's middle body, called the <strong>mesosoma</strong>, is often deep and strong. It holds the muscles that power her wings.</p>
            </article>
            <article>
                <span class="queen-clue-number">02 / WINGS</span>
                <h3>Wings or tiny scars</h3>
                <p>She may still have wings. After she sheds them, tiny marks can remain on her middle body. Never pull wings off.</p>
            </article>
            <article>
                <span class="queen-clue-number">03 / ABDOMEN</span>
                <h3>A fuller rear body</h3>
                <p>The rear body, called the <strong>gaster</strong>, may be broad. Its size varies, so a slim abdomen does not rule out a queen.</p>
            </article>
            <article>
                <span class="queen-clue-number">04 / BEHAVIOR</span>
                <h3>Flight-time context</h3>
                <p>A lone, wingless ant found after a local flight may be a queen. Large workers can look similar, so check several clues.</p>
            </article>
        </div>
        <div class="queen-visual-guide">
            <figure class="queen-diagram">
                <img loading="lazy" src="<?= base_url('images/ant_queen_male_worker.jpg') ?>" alt="Diagram comparing a winged queen, a male, and a worker ant">
                <figcaption><strong>Compare body shapes</strong><span>Queen, male, and worker ants can look quite different.</span></figcaption>
            </figure>
            <figure class="queen-pair-photo">
                <img loading="lazy" src="<?= base_url('images/queenandmale.jpg') ?>" alt="Photograph comparing a queen ant and a male ant">
                <figcaption><strong>Winged ants after a flight</strong><span>Queens often have a broader, more muscular middle body.</span></figcaption>
            </figure>
        </div>
    </section>

    <section class="queen-comparison" aria-labelledby="queen-comparison-title">
        <div class="queen-section-heading">
            <p class="eyebrow">Quick comparison</p>
            <h2 id="queen-comparison-title">Queen or look-alike?</h2>
        </div>
        <div class="queen-comparison-grid">
            <article><h3>Queen</h3><p>Often has a broad, muscular middle body. She may have wings or wing marks.</p></article>
            <article><h3>Worker</h3><p>Usually has a smaller middle body. Some large workers can still look queen-like.</p></article>
            <article><h3>Male</h3><p>Often has wings during mating season and a slimmer body than a queen.</p></article>
        </div>
        <p class="queen-caveat"><strong>Species differ.</strong> Some queens are wingless. A winged female may not have mated. Take clear photos from above and from the side to help confirm what you found.</p>
    </section>

    <aside class="queen-gentle-note">
        <strong>If you find one</strong>
        <p>Take a photo without disturbing her. Collect only where allowed. Keep her safe, shaded, and quiet while you identify her.</p>
    </aside>
</article>

<?= $this->endSection() ?>
