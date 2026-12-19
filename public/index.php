<?php
require __DIR__ . '/api/index.php';
include 'include/header.php';
?>
<main id="main" class="wrap">
  <div class="hero-split">
    <div class="hero-copy">
      <p class="kicker">War &amp; the Everyday · A Participatory Memory Archive</p>
      <h1 class="hero">The Empty Place<span class="stop">.</span></h1>
      <p class="hero-sub">A place to keep the everyday life that left.</p>
      <p class="lead">A cup, a road home, a letter never sent.<br>Here you can write down the everyday life that war interrupted, or leave the details you cannot yet pin down.</p>
      <div class="hero-actions">
        <a class="btn-accent" href="page/write.php">Record a memory <span aria-hidden="true">↗</span></a>
        <a class="btn-outline" href="page/before-share.php">Before You Share</a>
      </div>
    </div>
    <figure class="hero-photo">
      <img src="assets/images/hero-kitchen.jpg" alt="An old kitchen at dawn; on the table only a faint ring marks where the cup once stood">
      <?php if ($featured): ?>
        <a class="photo-chip" href="page/story.php?s=<?= $featured['memory_id'] ?>">
          <?= escape($featured['title']) ?> · Read this memory →
        </a>
      <?php endif ?>
    </figure>
  </div>

  <section class="collection" id="stories">
    <div class="collection-head d-flex flex-wrap align-items-end justify-content-between gap-3">
      <div>
        <p class="eyebrow">READING ROOM</p>
        <h2>Start from one small, everyday thing</h2>
      </div>
      <form class="filters" action="#stories" aria-label="Filter by theme">
        <button class="btn btn-sm rounded-pill" name="theme" value="0" aria-pressed="<?= $theme_id === 0 ? 'true' : 'false' ?>">All</button>
        <?php foreach ($themes as $theme): ?>
          <button class="btn btn-sm rounded-pill" name="theme" value="<?= $theme['theme_id'] ?>"
                  aria-pressed="<?= $theme_id == $theme['theme_id'] ? 'true' : 'false' ?>"><?= escape($theme['name']) ?></button>
        <?php endforeach ?>
        <a class="btn-ghost ms-2" href="page/explore.php">Explore the archive →</a>
      </form>
    </div>
    <div id="story-list">
      <?php foreach ($stories as $story): ?>
        <a class="story-row" href="page/story.php?s=<?= $story['memory_id'] ?>">
          <span class="row-theme"><?= escape($story['theme']) ?></span>
          <span class="row-title"><?= escape($story['title']) ?></span>
          <span class="row-meta"><?= $sources[$story['memory_source']] ?> · <?= $statuses[$story['object_status']] ?></span>
          <span class="row-arrow" aria-hidden="true">↗</span>
        </a>
      <?php endforeach ?>
      <?php if (!$stories): ?><p class="privacy">No public memories here yet.</p><?php endif ?>
    </div>
  </section>

  <section class="invitation inv-photo-grid">
    <figure class="inv-photo">
      <img src="assets/images/notebook.jpg" alt="An open notebook by the window, a pencil resting beside the spine" loading="lazy">
    </figure>
    <div class="inv-text">
      <p class="eyebrow">PRIVATE NOTEBOOK</p>
      <h2>Remember a little, write a little.</h2>
      <p>No photo needed. Learn the boundaries of sharing first, write a private draft for yourself, and choose to publish it only when you are ready.</p>
      <div class="actions">
        <a class="btn-ghost" href="page/before-share.php">Read the guide first</a>
        <a class="solid" href="page/write.php">Write a private draft <span aria-hidden="true">↗</span></a>
      </div>
    </div>
  </section>

  <figure class="dusk-band" aria-label="A windowsill at dusk, curtain shadows on the wall">
    <img src="assets/images/dusk-window.jpg" alt="A windowsill at dusk, sheer curtain shadows on the wall" loading="lazy">
  </figure>
</main>

<!-- 开场动画（index.js 控制，可点 Skip 跳过） -->
<div class="ep-intro" id="epIntro" hidden>
  <div class="ep-stage play" id="epStage">
    <svg class="ep-logo" viewBox="0 0 44 52" aria-hidden="true">
      <path class="ep-frame" d="M42 2 H2 V50 H42"/>
      <path class="ep-flap" d="M28 9 L41 4.5 V47 L28 51.5 Z"/>
    </svg>
    <p class="ep-cn">The Empty Place<span class="ep-stop">.</span></p>
    <p class="ep-tag">A cup, a road home, a letter never sent.</p>
  </div>
  <button class="ep-skip" id="epSkip" type="button">Skip →</button>
</div>
<?php include 'include/footer.php'; ?>
