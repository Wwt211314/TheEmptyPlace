<?php
require __DIR__ . '/../api/themes.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
<div class="ex-hero">
  <div class="wrap ex-hero-grid">
    <div>
      <p class="ex-kicker">THE EXHIBITION</p>
      <h1>Exhibition</h1>
      <p class="ex-sub">Begin from the scenes of everyday life and read the ordinary moments
         that war interrupted — moments that now live only in memory.</p>
    </div>
    <figure class="ex-collage">
      <img class="ph ph-a" src="../assets/images/hero-kitchen.jpg" alt="An old kitchen at dawn, kept as an archive print">
      <img class="ph ph-b" src="../assets/images/story-cup-ring.jpg" alt="A table where only the ring of a cup remains">
    </figure>
  </div>
</div>

<section>
  <div class="ex-sec-head">
    <div class="ex-bar">
      <h2>Enter memory through everyday scenes</h2>
      <p class="ex-eyebrow">Explore by theme</p>
    </div>
    <a class="ex-more" href="explore.php">View all themes
      <span aria-hidden="true">&#8594;</span>
    </a>
  </div>

  <div class="theme-cards" id="themeCards">
    <?php foreach ($themes as $theme): ?>
      <a class="theme-card" href="explore.php?theme=<?= urlencode($theme['name']) ?>">
        <img src="../assets/images/<?= $images[$theme['name']] ?? 'notebook' ?>.jpg" alt="" loading="lazy">
        <span class="tc-body">
          <span class="tc-title"><?= escape($theme['name']) ?></span>
          <span class="tc-desc"><?= escape(mb_strimwidth($theme['description'] ?? '', 0, 105, '…')) ?></span>
        </span>
        <span class="tc-arrow" aria-hidden="true">→</span>
      </a>
    <?php endforeach ?>
    <?php if (!$themes): ?><p class="privacy">No themes yet.</p><?php endif ?>
  </div>
</section>
<section>
  <div class="ex-sec-head">
    <div class="ex-bar">
      <h2>Featured records</h2>
      <p class="ex-eyebrow">The latest public memories</p>
    </div>
  </div>
  <div class="feat-row">
    <?php foreach ($stories as $story): ?>
      <a class="feat-card" href="story.php?s=<?= $story['memory_id'] ?>">
        <span class="fc-img">
          <?php if (photo_url($story)): ?><img src="<?= escape(photo_url($story)) ?>" alt="">
          <?php else: ?>No photograph<?php endif ?>
        </span>
        <span class="fc-body">
          <span class="fc-title"><?= escape($story['title']) ?></span>
          <span class="fc-snippet"><?= excerpt($story) ?></span>
          <span class="fc-pills"><?php include '../include/tags.php' ?></span>
        </span>
      </a>
    <?php endforeach ?>
    <?php if (!$stories): ?><p class="privacy">No public memories yet.</p><?php endif ?>
  </div>
</section>
<figure class="ex-quote">
  <img src="../assets/images/dusk-window.jpg" alt="" aria-hidden="true">
  <div class="wrap">
    <span class="q-mark" aria-hidden="true">&#8220;</span>
    <blockquote>
      Some things are already gone &#8212; but the empty places they left
      still point toward a life.
    </blockquote>
    <cite>The Empty Place</cite>
  </div>
</figure>
</main>
<?php include '../include/footer.php'; ?>
