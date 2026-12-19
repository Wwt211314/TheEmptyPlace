<?php
require __DIR__ . '/../api/saved.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
  <div class="page-head">
    <p class="kicker"><i></i> SAVED</p>
    <h1>Saved</h1>
    <p class="sub">If the author withdraws a record, your bookmark stays here but its contents are hidden.</p>
  </div>
  <div class="table-wrap" id="saved-table">
    <table class="board">
      <thead><tr><th>Record</th><th>Status</th><th>Saved on</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($saved as $item): ?>
          <tr>
            <?php if ($item['title'] !== null): ?>
              <td><a class="t link" href="story.php?s=<?= $item['memory_id'] ?>"><?= escape($item['title']) ?></a>
                  <span class="meta"><?= escape($item['theme']) ?></span></td>
              <td><span class="tag tag--sm v-public">Public</span></td>
            <?php else: ?>
              <td>Record unavailable</td><td>Withdrawn</td>
            <?php endif ?>
            <td><?= substr($item['saved_at'], 0, 10) ?></td>
            <td><form method="post" action="../api/saved.php">
              <?php token_field() ?>
              <button class="link" name="memory_id" value="<?= $item['memory_id'] ?>">Remove</button>
            </form></td>
          </tr>
        <?php endforeach ?>
        <?php if (!$saved): ?><tr><td colspan="4" class="empty">No saved records yet. <a class="link" href="explore.php">Explore the archive →</a></td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</main>
<?php include '../include/footer.php' ?>
