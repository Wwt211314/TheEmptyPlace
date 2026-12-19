<h2 class="notes-h">Remembered later <span class="cnt">(<?= count($notes) ?>)</span></h2>
<?php foreach ($notes as $note): ?>
  <div class="note-item">
    <small>
      <span><?= substr($note['created_at'], 0, 16) ?></span>
      <span class="tag tag--sm src-<?= $note['memory_source'] ?>"><?= $sources[$note['memory_source']] ?></span>
    </small>
    <p class="note-text"><?= escape($note['note_text']) ?></p>
    <?php if ($page === 'notes'): ?>
      <form method="post" action="../api/notes.php?s=<?= $id ?>&amp;edit=<?= $note['note_id'] ?>" class="actions">
        <?php token_field() ?>
        <a class="link" href="notes.php?s=<?= $id ?>&amp;edit=<?= $note['note_id'] ?>#note-form">Edit</a>
        <button name="action" value="delete" class="link danger" onclick="return confirm('Delete this note?')">Delete</button>
      </form>
    <?php endif ?>
  </div>
<?php endforeach ?>
