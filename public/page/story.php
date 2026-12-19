<?php
require __DIR__ . '/../api/story.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
  <div class="page-head tight">
    <p class="kicker"><i></i> STORY · <?= escape($story['theme']) ?></p>
  </div>
  <div class="detail-grid">
    <div class="detail-side">
      <div class="gallery">
        <?php if (photo_url($story)): ?>
          <figure><img src="<?= escape(photo_url($story)) ?>" alt="Photo shared with this memory"></figure>
        <?php else: ?>
          <figure class="absence-frame">
            <span class="af-glyph" aria-hidden="true">∅</span>
            <figcaption class="af-text">No photograph was kept here.<br>The words hold its place.</figcaption>
          </figure>
        <?php endif ?>
        <div class="story-actions">
          <?php if ($public && $user): ?>
            <form method="post" action="../api/story.php?s=<?= $id ?>">
              <?php token_field() ?>
              <button class="pill-o" name="action" value="<?= $saved ? 'remove' : 'save' ?>" aria-pressed="<?= $saved ? 'true' : 'false' ?>">
                <?= $saved ? '♥ Saved · Remove' : '♡ Save this memory' ?>
              </button>
            </form>
          <?php elseif ($public): ?>
            <a class="pill-o" href="login.php?story=<?= $id ?>">♡ Log in to save</a>
          <?php endif ?>
          <?php if ($owner): ?>
            <a class="link" href="write.php?s=<?= $id ?>">Edit</a>
            <a class="link" href="notes.php?s=<?= $id ?>">Manage notes</a>
          <?php endif ?>
          <?php if ($is_reviewer): ?><a class="link" href="admin.php">Review desk</a><?php endif ?>
        </div>
      </div>
    </div>
    <article class="story-main">
      <h1><?= escape($story['title']) ?></h1>
      <div class="meta-row">
        <div class="tags tags--lg">
          <span class="tag v-<?= $story['visibility'] ?> r-a"><?= $visibility[$story['visibility']] ?></span>
          <?php include '../include/tags.php' ?>
        </div>
        <p class="byline">by <img class="by-avatar" src="../assets/images/avatar-anon.png" alt="">
          <b><?= escape($story['display_name']) ?></b> · <?= substr($story['created_at'], 0, 10) ?>
        </p>
      </div>
      <div class="stages">
        <?php foreach ($headings as $field => $heading): ?>
          <?php if (trim($story[$field] ?? '') !== ''): ?>
            <h3><?= $heading ?></h3>
            <p class="passage"><?= escape($story[$field]) ?></p>
          <?php endif ?>
        <?php endforeach ?>
      </div>
      <?php if ($notes): include '../include/notes.php'; endif ?>
      <?php if ($next): ?>
        <aside class="next-memory">
          <p class="eyebrow">Another memory · <?= escape($story['theme']) ?></p>
          <a href="story.php?s=<?= $next['memory_id'] ?>"><?= escape($next['title']) ?> →</a>
        </aside>
      <?php endif ?>
      <?php if ($public): ?>
        <details class="report" <?= $error ? 'open' : '' ?>>
          <summary>Report this record or make a privacy request</summary>
          <?php include '../include/feedback.php' ?>
        </details>
      <?php endif ?>
    </article>
  </div>
</main>
<?php include '../include/footer.php' ?>
