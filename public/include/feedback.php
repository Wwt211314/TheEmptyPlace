<form method="post" action="<?= $page === 'story' ? '../api/story.php?s=' . $id : '../api/before-share.php' ?>">
  <?php token_field() ?>
  <input type="hidden" name="action" value="feedback">
  <div class="fld">
    <label for="kind">Type</label>
    <select id="kind" name="kind">
      <?php if ($page === 'story'): ?>
        <option value="report">Report this record</option>
      <?php else: ?>
        <option value="contact">Contact &amp; suggestions</option>
      <?php endif ?>
      <option value="privacy" <?= $feedback_kind === 'privacy' ? 'selected' : '' ?>>Privacy request</option>
    </select>
  </div>
  <div class="fld">
    <label for="message">Details (kept private)</label>
    <textarea id="message" name="message" rows="4" minlength="4" maxlength="1200" required><?= escape($feedback_text) ?></textarea>
  </div>
  <div class="actions"><button class="solid">Submit to the review desk</button></div>
</form>
