<?php
require __DIR__ . '/../api/login.php';
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= $signup ? 'Sign up' : 'Log in' ?> · The Empty Place</title>
<link rel="icon" type="image/svg+xml" href="../assets/images/logo.svg">
<link rel="stylesheet" href="../assets/css/login.css?v=2">
</head>
<body class="login-page" data-page="login">
<header class="brandbar">
  <a href="../index.php"><svg viewBox="0 0 44 52" aria-hidden="true"><path d="M42 2 H2 V50 H42" fill="none" stroke="#252f2d" stroke-width="3" stroke-linecap="square"/><path d="M28 9 L41 4.5 V47 L28 51.5 Z" fill="#f8f7f1" stroke="#252f2d" stroke-width="1.8"/></svg><span class="bm">The Empty Place</span></a>
  <a class="back" href="../index.php">&larr; Back to home</a>
</header>

<main class="container<?= $signup ? ' active' : '' ?>" id="container">
  <div class="from-box login">
    <form id="login-form" method="post" action="../api/login.php">
      <?php token_field() ?>
      <h1>Welcome back</h1>
      <?php if ($error && !$signup): ?>
        <p class="auth-error" role="alert"><?= escape($error) ?></p>
      <?php else: ?>
        <p class="form-sub"><?= escape($message ?: 'Log in to keep writing, add notes and manage your records.') ?></p>
      <?php endif ?>
      <div class="input-box">
        <label for="li-email">Email</label>
        <input id="li-email" type="email" name="email" value="<?= $signup ? '' : escape($email) ?>" maxlength="120" autocomplete="username" required>
      </div>
      <div class="input-box">
        <label for="li-pass">Password</label>
        <input id="li-pass" type="password" name="password" minlength="8" maxlength="72" autocomplete="current-password" required>
      </div>
      <div class="forgot-link"><a href="before-share.php#feedback">Forgot your password?</a></div>
      <button type="submit" class="btn">Log in</button>
      <a class="mobile-switch" href="login.php?signup=1" data-switch="signup">Create account</a>
    </form>
  </div>

  <div class="from-box register">
    <form id="signup-form" method="post" action="../api/login.php?signup=1">
      <?php token_field() ?>
      <h1>Create an account</h1>
      <?php if ($error && $signup): ?>
        <p class="auth-error" role="alert"><?= escape($error) ?></p>
      <?php else: ?>
        <p class="form-sub">One nickname is enough — no real name is needed.</p>
      <?php endif ?>
      <div class="input-box">
        <label for="su-name">Nickname (shown instead of your real name)</label>
        <input id="su-name" name="nickname" value="<?= escape($nickname) ?>" maxlength="40" placeholder="e.g. Lin Wan" autocomplete="nickname" required>
      </div>
      <div class="input-box">
        <label for="su-email">Email</label>
        <input id="su-email" type="email" name="email" value="<?= $signup ? escape($email) : '' ?>" maxlength="120" placeholder="you@example.com" autocomplete="email" required>
      </div>
      <div class="input-box">
        <label for="su-pass">Password</label>
        <input id="su-pass" type="password" name="password" minlength="8" maxlength="72" placeholder="At least 8 characters" autocomplete="new-password" required>
      </div>
      <button type="submit" class="btn">Sign up</button>
      <a class="mobile-switch" href="login.php" data-switch="login">Log in</a>
    </form>
  </div>

  <div class="toggle-box">
    <div class="toggle-panel toggle-left">
      <svg class="mark-svg" viewBox="0 0 44 52" aria-hidden="true">
        <path d="M42 2 H2 V50 H42" fill="none" stroke="#f4f2ea" stroke-width="3" stroke-linecap="square"/>
        <path d="M28 9 L41 4.5 V47 L28 51.5 Z" fill="#33403a" stroke="#f4f2ea" stroke-width="1.8"/>
      </svg>
      <h1>There is room here to write<span class="stop">.</span></h1>
      <p class="panel-tag">Kept for people affected by war and their families.<br>Start from one small everyday thing — incomplete is fine, a photo is not required.</p>
      <a class="btn" id="register-btn" href="login.php?signup=1" data-switch="signup">Create account</a>
    </div>
    <div class="toggle-panel toggle-right">
      <svg class="mark-svg" viewBox="0 0 44 52" aria-hidden="true">
        <path d="M42 2 H2 V50 H42" fill="none" stroke="#f4f2ea" stroke-width="3" stroke-linecap="square"/>
        <path d="M28 9 L41 4.5 V47 L28 51.5 Z" fill="#33403a" stroke="#f4f2ea" stroke-width="1.8"/>
      </svg>
      <h1>Already writing here<span class="stop">?</span></h1>
      <p class="panel-tag">Log in to pick up where you left off —<br>your drafts and notes are exactly where you left them.</p>
      <a class="btn" id="login-btn" href="login.php" data-switch="login">Log in</a>
    </div>
  </div>
</main>
<script src="../assets/js/app.js?v=2"></script>
</body>
</html>
