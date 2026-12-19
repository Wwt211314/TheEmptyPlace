<?php
require __DIR__ . '/../api/account.php';
include '../include/header.php';
?>
<main id="main" class="wrap">
<section class="acct-hero">
  <img src="../assets/images/account_h.jpg" alt="A glass vase of dried flowers on a sunlit windowsill">
  <div class="wrap hero-in">
    <p class="kicker"><i></i> ACCOUNT &amp; PRIVACY</p>
    <h1>Account &amp; Privacy</h1>
    <p class="sub">Identity and publication preferences live here. Your email is for login only
       and is never shown on public pages.</p>
  </div>
</section>

<div class="acct-grid">
  <section>
    <h2 class="bar-h">Your Profile</h2>
    <form id="profile-form" class="profile-row" method="post" action="../api/account.php">
        <?php token_field() ?><input type="hidden" name="action" value="profile">
      <img class="avatar" src="../assets/images/account_head.png" alt="Your profile picture">
      <div class="fld">
        <label for="nickname">Nickname (for display; a made-up name is fine)</label>
        <input id="nickname" class="in-lg" name="nickname" maxlength="40" value="<?= escape($user['nickname']) ?>" required>
        <button class="link" type="submit">Save nickname</button>
      </div>
    </form>

    <hr class="acct-sep">

    <form class="pref" id="publication-form" method="post" action="../api/account.php">
        <?php token_field() ?><input type="hidden" name="action" value="publication">
      <h2 class="bar-h">Publication Preference</h2>
      <p class="sub">Choose whether sharing options open automatically for new records.</p>
      <select name="default_visibility" class="in-lg" aria-label="Default action for new records">
        <option value="private">Start with a private draft</option>
        <option value="review" <?= $user['default_visibility'] === 'review' ? 'selected' : '' ?>>Open sharing options (you still confirm before sending)</option>
      </select>
      <div class="acct-foot">
        <button class="solid" type="submit">Save Changes</button>
        <span>Changes are applied to new records. </span>
      </div>
    </form>
  </section>

  <aside>
    <div class="kwrap">
      <div class="kcard">
        <span class="k-ico"><svg width="22" height="22" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="10.5" width="16" height="10.5" rx="2"/><path d="M8 10.5V7a4 4 0 0 1 8 0v3.5"/><path d="M12 15v2.5"/></svg></span>
        <div class="k-txt"><h3>Login Email</h3><p><?= escape($user['email']) ?></p></div>
      </div>
    </div>

    <details class="kwrap" id="visibility">
      <summary class="kcard">
        <span class="k-ico"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.2 4.8 6v5.3c0 4.6 3 8.2 7.2 9.7 4.2-1.5 7.2-5.1 7.2-9.7V6L12 3.2Z"/><path d="M12 8v4"/><path d="M12 14.6v.2"/></svg></span>
        <div class="k-txt"><h3>Privacy &amp; Visibility</h3><p>Control how your records are shown and whether to use an anonymous display.</p></div>
        <span class="k-arrow" aria-hidden="true">&rarr;</span>
      </summary>
      <div class="kpanel">
        <form class="pref" id="privacy-form" method="post" action="../api/account.php">
        <?php token_field() ?><input type="hidden" name="action" value="privacy">
          <div class="fld">
            <label class="check"><input type="checkbox" name="anonymous_default" id="anonymous_default" value="1" <?= $user['anonymous_default'] ? 'checked' : '' ?>><i aria-hidden="true"></i>
              <span><b>Anonymous by default.</b> New records show &ldquo;Anonymous member&rdquo; instead of your nickname. You can still change it for each record under &ldquo;Review sharing options&rdquo;.</span></label>
          </div>
          <button class="btn-ghost" type="submit">Save privacy setting</button>

          <p class="hint danger-text">Records stay private drafts until you request publication and an administrator approves. You can withdraw any record from <a class="link" href="my-archive.php">My Archive</a>.</p>
        </form>
      </div>
    </details>

    <div class="kwrap">
      <form id="logout-form" method="post" action="../api/account.php">
        <?php token_field() ?><input type="hidden" name="action" value="logout">
        <button class="kcard" type="submit">
          <span class="k-ico"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3.5v8"/><path d="M6.6 6.4a7.6 7.6 0 1 0 10.8 0"/></svg></span>
          <div class="k-txt"><h3>Sign Out</h3><p>End this session.</p></div>
          <span class="k-arrow" aria-hidden="true">&rarr;</span>
        </button>
      </form>
    </div>

    <details class="kwrap kwrap-danger" id="delete">
      <summary class="kcard danger">
        <span class="k-ico"><svg width="24" height="24" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 7h15"/><path d="M9.5 7V4.8h5V7"/><path d="M6.5 7l.9 12.2h9.2L17.5 7"/><path d="M10 10.5v5.5M14 10.5v5.5"/></svg></span>
        <div class="k-txt"><h3>Delete Account</h3><p>Permanently delete your account and all records.</p></div>
        <span class="k-arrow" aria-hidden="true">&rarr;</span>
      </summary>
      <div class="kpanel">
        <form id="delete-form" method="post" action="../api/account.php">
        <?php token_field() ?><input type="hidden" name="action" value="delete">
          <div class="fld">
            <label for="del-confirm">This <b>permanently deletes</b> all your records, notes, photos and saves (published content included).
              Type &ldquo;DELETE MY ACCOUNT&rdquo; to confirm.</label>
            <input id="del-confirm" name="confirm" class="in-lg" maxlength="20" placeholder="DELETE MY ACCOUNT" autocomplete="off" required pattern="DELETE MY ACCOUNT" title="Type DELETE MY ACCOUNT exactly">
          </div>
          <button class="solid" style="background:#823e30" type="submit">Delete my account permanently</button>
        </form>
      </div>
    </details>
  </aside>
</div>
</main>
<?php include '../include/footer.php'; ?>
