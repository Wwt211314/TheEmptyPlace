<?php
require __DIR__ . '/../api/write.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
  <a class="back-link" href="my-archive.php">← My Archive</a>
  <div class="page-head tight write-head">
    <h1><?= $id ? 'Edit your memory' : 'Record a memory' ?></h1>
    <p class="sub">Begin with one detail you remember. You can come back to the rest.</p>
  </div>
  <form class="write-grid" method="post" action="../api/write.php<?= $id ? '?s=' . $id : '' ?>" enctype="multipart/form-data">
    <?php token_field() ?>
    <div class="write-main">
      <div class="fld">
        <label for="title">Memory title</label>
        <input id="title" class="in-lg" name="title" value="<?= escape($memory['title'] ?? '') ?>"
               minlength="2" maxlength="90" required placeholder="e.g. Grandma’s cup on the kitchen table">
      </div>
      <h2 class="form-h1">Your memory</h2>
      <p class="form-sub">Write in any section. A single detail is enough.</p>
      <div class="acc">
        <?php foreach ($passages as $field => $prompt): ?>
          <details class="acc-item" <?= $field === 'before_text' || !empty($memory[$field]) ? 'open' : '' ?>>
            <summary><?= $prompt ?><i class="acc-ico" aria-hidden="true"></i></summary>
            <div class="acc-body">
              <textarea name="<?= $field ?>" rows="5" maxlength="9000" aria-label="<?= $prompt ?>"><?= escape($memory[$field] ?? '') ?></textarea>
            </div>
          </details>
        <?php endforeach ?>
      </div>
      <h2 class="form-h2">Context</h2>
      <div class="fields2">
        <div class="fld">
          <label for="theme">Scene</label>
          <select id="theme" name="theme_id" required>
            <option value="">Choose a scene</option>
            <?php foreach ($themes as $theme): ?>
              <option value="<?= $theme['theme_id'] ?>" <?= ($memory['theme_id'] ?? '') == $theme['theme_id'] ? 'selected' : '' ?>><?= escape($theme['name']) ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="fld">
          <label for="status">Object status</label>
          <select id="status" name="object_status" required>
            <option value="">Choose a status</option>
            <?php foreach ($statuses as $key => $label): ?>
              <option value="<?= $key ?>" <?= ($memory['object_status'] ?? '') === $key ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach ?>
          </select>
        </div>
      </div>
      <fieldset class="fs">
        <legend>Source of this memory</legend>
        <div class="radio-row">
          <?php foreach ($sources as $key => $label): ?>
            <label class="radio">
              <input type="radio" name="memory_source" value="<?= $key ?>" required <?= ($memory['memory_source'] ?? '') === $key ? 'checked' : '' ?>>
              <i aria-hidden="true"></i><?= $label ?>
            </label>
          <?php endforeach ?>
        </div>
      </fieldset>
      <div class="fld">
        <label for="image">Photo (optional)</label>
        <?php if ($photo): ?>
          <img width="160" src="<?= escape($photo) ?>" alt="Current photo">
          <label><input type="checkbox" name="remove_photo"> Remove this photo</label>
        <?php endif ?>
        <div class="photo-row">
          <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp">
          <span class="hint">JPG, PNG or WebP · up to 800 KB</span>
        </div>
      </div>
    </div>
    <aside class="write-side">
      <div class="side-card">
        <h2 class="side-title">Private draft</h2>
        <p>Only you can read this draft. Saving an edit takes it off public display.</p>
        <button class="solid btn-block btn-lg" name="intent" value="draft">Save private draft</button>
        <hr>
        <h2 class="side-title">Ready to share?</h2>
        <p>Choose how your name appears. A reviewer checks the record before it becomes public.</p>
        <input type="checkbox" id="share" <?= $share ? 'checked' : '' ?>>
        <label for="share" class="btn-ghost btn-block btn-lg share-open">Review sharing options →</label>
        <div class="share-panel">
          <fieldset class="fs">
            <legend>Show me as</legend>
            <?php foreach ([1 => 'Anonymous member', 0 => $user['nickname']] as $value => $label): ?>
              <label class="radio">
                <input type="radio" name="anonymous_display" value="<?= $value ?>" <?= $memory['anonymous_display'] == $value ? 'checked' : '' ?>>
                <i aria-hidden="true"></i><?= escape($label) ?>
              </label>
            <?php endforeach ?>
          </fieldset>
          <button class="solid btn-block btn-lg" name="intent" value="review">Save &amp; request publication</button>
          <label for="share" class="btn-ghost btn-block btn-lg">← Back to private draft</label>
        </div>
      </div>
      <a class="link" href="my-archive.php">Cancel and return to My Archive</a>
    </aside>
  </form>
</main>
<?php include '../include/footer.php' ?>
