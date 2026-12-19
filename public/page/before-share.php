<?php
require __DIR__ . '/../api/before-share.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
<div class="page-head tight">
  <p class="kicker"><i></i> BEFORE YOU SHARE</p>
  <h1>Know these things before you write</h1>
  <p class="sub" style="max-width:690px">Recording other people&rsquo;s war experiences takes care. There is no form pressure here:
     three light questions help you find where to start; the rest can wait.</p>
</div>

<div class="guide-grid">
  <section>
    <p class="eyebrow">THREE LIGHT QUESTIONS</p>
    <ol class="asks">
      <li><b>Where did it appear?</b><br>On a table, before a door, at the end of a letter. Pick one scene first &mdash; a simple title is enough.</li>
      <li><b>How do you know it?</b><br>Lived it yourself &rarr; &ldquo;My own experience&rdquo;. Told by family &rarr; &ldquo;Family account&rdquo;. Not sure &rarr;
          &ldquo;Uncertain&rdquo;. The label stays with the record, so readers treat it with care.</li>
      <li><b>What if there is no photo?</b><br>Then leave it empty. The site shows an &ldquo;absence frame&rdquo; instead of an image &mdash; the empty
          place is itself the record.</li>
    </ol>

    <div class="privacy-box" id="privacy">
      <span class="p-ico"><svg width="38" height="38" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.2 4.8 6v5.3c0 4.6 3 8.2 7.2 9.7 4.2-1.5 7.2-5.1 7.2-9.7V6L12 3.2Z"/><path d="M12 8v4"/><path d="M12 14.6v.2"/></svg></span>
      <b>Privacy &amp; boundaries (please read once before you start)</b>
      <ul>
        <li>New records are <b>private drafts</b> by default, visible only to you; &ldquo;request publication&rdquo; only enters a review queue, released manually by an administrator.</li>
        <li>For experiences involving family, ask their consent first; avoid real names and precise addresses.</li>
        <li>Upload photos only with permission; you can withdraw publication or delete a record at any time.</li>
        <li>Review only checks privacy risks and clearly improper content; <b>it never confirms a memory as historical fact</b>.</li>
      </ul>
    </div>

    <?php if ($drafts): ?><p class="draft-note">You have private drafts waiting in your archive.</p><?php endif ?>

    <div class="guide-foot">
      <a class="btn-ghost" href="my-archive.php">Look at my archive first</a>
      <a class="solid" href="write.php" id="start-writing">Start recording <span aria-hidden="true">&rarr;</span></a>
    </div>
  </section>

  <aside>
    <?php if ($sample): ?>
      <div class="scard sample">
        <h3>A sample record</h3>
        <p class="sc-meta"><?= escape($sample['title']) ?> · <?= $sources[$sample['memory_source']] ?></p>
        <p class="sc-body"><?= excerpt($sample) ?></p>
        <a class="sc-link" href="story.php?s=<?= $sample['memory_id'] ?>">Read the full example →</a>
      </div>
    <?php endif ?>

    <div class="scard" id="feedback">
      <h3>Concerns? Tell us</h3>
      <p class="sc-body" style="margin-top:10px;font-size:13px;color:var(--muted)">Contact, privacy requests and reports share one entry. You can submit without logging in.</p>
      <?php include '../include/feedback.php' ?>
    </div>
  </aside>
</div>
</main>
<?php include '../include/footer.php'; ?>
