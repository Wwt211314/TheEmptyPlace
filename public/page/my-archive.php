<?php
require __DIR__ . '/../api/my-archive.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
  <div class="page-head tight">
    <p class="kicker"><i></i> MY ARCHIVE · <?= escape($user['nickname']) ?></p>
    <h1>My Archive</h1>
    <p class="sub">Only you can read your private drafts. Records in review stay off public pages until approved.</p>
  </div>
  <div class="stats-row">
    <div><b><?= count($stories) ?></b><span>Records</span></div>
    <?php foreach ($visibility as $key => $label): ?>
      <div><b><?= $counts[$key] ?? 0 ?></b><span><?= $label ?></span></div>
    <?php endforeach ?>
    <div><b><?= array_sum($notes) ?></b><span>Notes</span></div>
  </div>
  <div class="bar-actions">
    <a class="solid" href="write.php">Add a new record ↗</a>
    <a class="link" href="before-share.php">Read the guide</a>
  </div>
  <div class="table-wrap">
    <table class="board">
      <thead><tr><th>Record</th><th>Status</th><th>Notes</th><th>Updated</th><th>Actions</th></tr></thead>
      <tbody>
        <?php foreach ($stories as $story):
            $id = $story['memory_id'];
            $note_count = (int)($notes[$id] ?? 0);
        ?>
          <tr>
            <td>
              <a class="t" href="story.php?s=<?= $id ?>"><?= escape($story['title']) ?></a>
              <span class="meta"><?= escape($story['theme']) ?> · <?= $statuses[$story['object_status']] ?></span>
              <?php if (photo_url($story)): ?><img class="thumb" src="<?= escape(photo_url($story)) ?>" alt="" loading="lazy"><?php endif ?>
            </td>
            <td><span class="tag v-<?= $story['visibility'] ?>"><?= $visibility[$story['visibility']] ?></span></td>
            <td><a class="link" href="notes.php?s=<?= $id ?>"><?= $note_count === 1 ? '1 note' : $note_count . ' notes' ?></a></td>
            <td class="when"><?= substr($story['updated_at'], 0, 16) ?></td>
            <td>
              <form method="post" action="../api/my-archive.php" class="ops">
                <?php token_field() ?>
                <input type="hidden" name="memory_id" value="<?= $id ?>">
                <a class="link" href="story.php?s=<?= $id ?>">View</a>
                <a class="link" href="write.php?s=<?= $id ?>">Edit</a>
                <?php if ($story['visibility'] !== 'private'): ?>
                  <button class="link" name="action" value="withdraw">Withdraw</button>
                <?php endif ?>
                <button class="link danger" name="action" value="delete" onclick="return confirm('Delete this memory and its notes permanently?')">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach ?>
        <?php if (!$stories): ?><tr><td colspan="5" class="empty">Your archive is empty. Start with one detail you remember.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</main>
<?php include '../include/footer.php' ?>
