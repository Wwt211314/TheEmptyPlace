<?php
require __DIR__ . '/../api/explore.php';
$no_matches = !$stories && ($keyword !== '' || $status !== '' || $theme !== '');
include '../include/header.php';
?>
<main id="main" class="wrap">
  <div class="page-head">
    <p class="kicker"><i></i> EXPLORE THE ARCHIVE</p>
    <h1>Explore the Archive</h1>
    <p class="sub">Records with and without photos appear side by side. Absence itself is a record.</p>
  </div>
  <form class="explore<?= $no_matches ? ' shake' : '' ?>" method="get">
    <div class="exp-form">
      <div class="fld">
        <label for="q">Keyword (title or any passage)</label>
        <input id="q" name="q" value="<?= escape($keyword) ?>" maxlength="120" placeholder="e.g. cup, knock, letter">
      </div>
      <div class="fld">
        <label for="status">Object status</label>
        <select id="status" name="status">
          <option value="">All statuses</option>
          <?php foreach ($statuses as $key => $label): ?>
            <option value="<?= $key ?>" <?= $key === $status ? 'selected' : '' ?>><?= $label ?></option>
          <?php endforeach ?>
        </select>
      </div>
      <div class="fld">
        <label for="theme">Theme</label>
        <input id="theme" name="theme" value="<?= escape($theme) ?>" maxlength="30" placeholder="e.g. table">
      </div>
      <button class="solid" name="sort" value="<?= $oldest ? 'old' : 'new' ?>">Search</button>
    </div>
    <p class="exp-sort">Sort
      <button name="sort" value="new" aria-pressed="<?= $oldest ? 'false' : 'true' ?>">Newest</button>
      <button name="sort" value="old" aria-pressed="<?= $oldest ? 'true' : 'false' ?>">Oldest</button>
      <a class="link" href="explore.php">Clear filters</a>
    </p>
  </form>
  <p class="muted exp-found">Public records found · <b><?= count($stories) ?></b></p>
  <?php if (!$stories): ?>
    <p class="privacy" role="status"><?= $no_matches ? 'No matching public records. Try another keyword or theme.' : 'No public records yet.' ?></p>
  <?php endif ?>
  <div class="cards">
    <?php foreach ($stories as $story): ?>
      <a class="card" href="story.php?s=<?= $story['memory_id'] ?>">
        <span class="absence-mini">
          <?php if (photo_url($story)): ?><img src="<?= escape(photo_url($story)) ?>" alt="" loading="lazy">
          <?php else: ?>An empty frame · No photograph<?php endif ?>
        </span>
        <span class="card-body">
          <span class="row-theme"><?= escape($story['theme']) ?> · <?= escape($story['display_name']) ?></span>
          <span class="card-title"><?= escape($story['title']) ?></span>
          <span class="card-snippet"><?= excerpt($story) ?></span>
          <span class="card-foot"><?php include '../include/tags.php' ?></span>
        </span>
      </a>
    <?php endforeach ?>
  </div>
</main>
<?php include '../include/footer.php' ?>
