<?php
require __DIR__ . '/../api/notes.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
  <div class="page-head">
    <p class="kicker"><i></i> MEMORY NOTES</p>
    <h1><?= escape($story['title']) ?></h1>
    <p class="sub">Notes follow this record’s visibility · <b><?= $visibility[$story['visibility']] ?></b>.
      Changing notes on a public record sends it back for review.</p>
  </div>
  <div class="guide-grid">
    <section>
      <?php include '../include/notes.php' ?>
      <div class="actions">
        <a class="plain" href="story.php?s=<?= $id ?>">← Back to the story</a>
        <a class="plain" href="write.php?s=<?= $id ?>">Edit the original record</a>
      </div>
    </section>
    <aside class="panel-box">
      <h3><?= $edit ? 'Edit note' : 'Add a note' ?></h3>
      <form id="note-form" method="post" action="../api/notes.php?s=<?= $id ?><?= $edit ? '&amp;edit=' . $edit : '' ?>">
        <?php token_field() ?>
        <label>What do you remember now?
          <textarea name="note_text" rows="6" maxlength="9000" required><?= escape($current['note_text']) ?></textarea>
        </label>
        <label>Where this memory comes from
          <select name="memory_source">
            <?php foreach ($sources as $key => $label): ?>
              <option value="<?= $key ?>" <?= $key === $current['memory_source'] ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach ?>
          </select>
        </label>
        <div class="actions">
          <button class="solid">Save this note</button>
          <?php if ($edit): ?><a class="link" href="notes.php?s=<?= $id ?>">Cancel</a><?php endif ?>
        </div>
      </form>
    </aside>
  </div>
</main>
<?php include '../include/footer.php' ?>
