<?php
require __DIR__ . '/../api/admin.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
  <div class="page-head tight">
    <p class="kicker"><i></i> REVIEW DESK · <?= escape($user['nickname']) ?></p>
    <h1>Review Desk</h1>
    <p class="sub">Check for privacy risks and inappropriate content. Review does not establish historical accuracy.</p>
  </div>
  <div class="stats-row">
    <?php foreach ($visibility as $key => $label): ?>
      <div><b><?= $counts[$key] ?? 0 ?></b><span><?= $label ?></span></div>
    <?php endforeach ?>
    <div><b><?= $open ?></b><span>Open feedback</span></div>
  </div>
  <h2 class="sec-h">Review queue</h2>
  <div class="table-wrap">
    <table class="board">
      <thead><tr><th>Record</th><th>Passage</th><th>Byline</th><th>Updated</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($queue as $story): ?>
        <tr>
          <td><span class="t"><?= escape($story['title']) ?></span><span class="meta"><?= escape($story['theme']) ?></span></td>
          <td><?= excerpt($story) ?></td>
          <td><?= escape($story['display_name']) ?></td>
          <td><?= substr($story['updated_at'], 0, 16) ?></td>
          <td>
            <form class="ops" method="post" action="../api/admin.php">
              <?php token_field() ?>
              <input type="hidden" name="id" value="<?= $story['memory_id'] ?>">
              <a class="link" href="story.php?s=<?= $story['memory_id'] ?>">Preview full text</a>
              <?php if ($story['author_id'] != $user_id): ?>
                <button class="solid" name="action" value="approve">Approve &amp; publish</button>
                <button class="link" name="action" value="return_private">Return to private</button>
              <?php else: ?>Another reviewer must decide.<?php endif ?>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (!$queue): ?><tr><td colspan="5" class="empty">No records waiting for review.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <h2 class="sec-h">Feedback &amp; reports</h2>
  <div class="table-wrap">
    <table class="board">
      <thead><tr><th>Type / status</th><th>Message</th><th>Record</th><th>Submitted</th><th>Actions</th></tr></thead>
      <tbody>
      <?php foreach ($feedback as $item): ?>
        <tr>
          <td><?= ucfirst($item['kind']) ?> · <?= $item['status'] ?></td>
          <td><?= escape($item['message']) ?></td>
          <td>
            <?php if ($item['title'] !== null): ?>
              <a class="link" href="story.php?s=<?= $item['memory_id'] ?>"><?= escape($item['title']) ?></a>
              <?php if ($item['status'] === 'open'): ?>
                <form method="post" action="../api/admin.php">
                  <?php token_field() ?><input type="hidden" name="id" value="<?= $item['memory_id'] ?>">
                  <button class="link danger" name="action" value="withdraw" onclick="return confirm('Return this public story to private?')">Withdraw record</button>
                </form>
              <?php endif ?>
            <?php else: ?>—<?php endif ?>
          </td>
          <td><?= substr($item['created_at'], 0, 16) ?></td>
          <td>
            <?php if ($item['status'] === 'open'): ?>
              <form method="post" action="../api/admin.php">
                <?php token_field() ?><input type="hidden" name="id" value="<?= $item['feedback_id'] ?>">
                <button class="link" name="action" value="handled">Mark handled</button>
              </form>
            <?php endif ?>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (!$feedback): ?><tr><td colspan="5" class="empty">No feedback yet.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <h2 class="sec-h" id="themes">Theme management</h2>
  <form class="search-bar" action="#themes">
    <input type="search" name="q" value="<?= escape($keyword) ?>" placeholder="Search themes" aria-label="Search themes">
    <button class="solid">Search</button><a class="link" href="admin.php#themes">Clear</a>
  </form>
  <div class="table-wrap">
    <table class="board">
      <thead><tr><th>Theme</th><th>Description</th><th>Records</th><th>Order / actions</th></tr></thead>
      <tbody>
      <?php foreach ($matching_themes as $index => $theme): ?>
        <tr>
          <td class="t"><?= escape($theme['name']) ?></td><td><?= escape($theme['description']) ?></td>
          <td><?= $theme['uses_count'] ?></td>
          <td>
            <form class="order-cell" method="post" action="../api/admin.php">
              <?php token_field() ?><input type="hidden" name="id" value="<?= $theme['theme_id'] ?>">
              <?= $index + 1 ?>
              <button class="mv" name="action" value="up" aria-label="Move up" <?= $index === 0 ? 'disabled' : '' ?>>↑</button>
              <button class="mv" name="action" value="down" aria-label="Move down" <?= $index === count($themes)-1 ? 'disabled' : '' ?>>↓</button>
              <?php if (!$theme['uses_count']): ?>
                <button class="link danger" name="action" value="delete" onclick="return confirm('Delete this unused theme?')">Delete</button>
              <?php else: ?><span class="muted">In use</span><?php endif ?>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (!$matching_themes): ?><tr><td colspan="4" class="empty">No matching themes.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
  <details class="add-theme" <?= $adding ? 'open' : '' ?>>
    <summary>Add a theme</summary>
    <form method="post" action="../api/admin.php">
      <?php token_field() ?>
      <label>Theme name<input name="name" maxlength="30" value="<?= escape($theme_name) ?>" required></label>
      <label>Description<textarea name="description" maxlength="500"><?= escape($description) ?></textarea></label>
      <button class="solid" name="action" value="add">Add theme</button>
    </form>
  </details>
</main>
<?php include '../include/footer.php' ?>
