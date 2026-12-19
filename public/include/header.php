<?php
$page = basename($_SERVER['SCRIPT_NAME'], '.php');
$base = $page === 'index' ? '' : '../';
$links = ['index' => 'Home', 'themes' => 'Exhibition', 'explore' => 'Explore', 'before-share' => 'Before You Share'];
if ($user) {
    $links += ['my-archive' => 'My Archive', 'saved' => 'Saved', 'account' => 'Account'];
    if ($is_reviewer) {
        $links['admin'] = 'Review';
    }
} else {
    $links['login'] = 'Log in';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f8f7f1">
    <title><?= escape($links[$page] ?? ucfirst($page)) ?> · The Empty Place</title>
    <link rel="icon" type="image/svg+xml" href="<?= $base ?>assets/images/logo.svg">
    <link rel="stylesheet" href="<?= $base ?>assets/css/vendor/bootstrap.min.css">
    <link rel="stylesheet" href="<?= $base ?>assets/css/common.css">
    <link rel="stylesheet" href="<?= $base ?>assets/css/<?= escape($page) ?>.css">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>

<header class="top">
    <div class="wrap nav">
        <a class="wordmark" href="<?= $base ?>index.php">
            <span class="mark" aria-hidden="true"></span>The Empty Place
        </a>

        <input type="checkbox" id="nav-toggle" class="nav-toggle" aria-label="Toggle menu">
        <label class="nav-burger" for="nav-toggle">
            <span class="bars" aria-hidden="true"></span>
            <span class="nav-burger-t">Menu</span>
        </label>

        <nav aria-label="Main navigation">
            <?php foreach ($links as $key => $label): ?>
                <a href="<?= $base . ($key === 'index' ? '' : 'page/') . $key ?>.php"
                   <?= $key === $page ? 'aria-current="page"' : '' ?>><?= $label ?></a>
            <?php endforeach ?>
        </nav>

        <a class="record" href="<?= $base ?>page/write.php">Record a memory
            <svg class="rec-arrow" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path fill="none" stroke="currentColor" stroke-width="2.2"
                      stroke-linecap="round" stroke-linejoin="round"
                      d="M5 19 L19 5 M9 5 L19 5 L19 15">
                    <animate attributeName="d" dur="2.6s" repeatCount="indefinite"
                             calcMode="spline" keyTimes="0;0.5;1"
                             keySplines=".45 0 .55 1;.45 0 .55 1"
                             values="M5 19 L19 5 M9 5 L19 5 L19 15;
                                     M12 4.5 L12 19.5 M4.5 12 L12 12 L19.5 12;
                                     M5 19 L19 5 M9 5 L19 5 L19 15"/>
                </path>
            </svg>
        </a>
    </div>
</header>
<?php if ($message): ?><p class="wrap notice" role="status"><?= escape($message) ?></p><?php endif ?>
<?php if ($error): ?><p class="wrap notice problem" role="alert"><?= escape($error) ?></p><?php endif ?>
