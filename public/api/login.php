<?php
require __DIR__ . '/common.php';
if ($user && $json && $is_post) {
    stop_page(409, 'Please sign out first.');
}
if ($user && !$json) {
    redirect('my-archive.php');
}

if (!$direct && (int)param('story') > 0) {
    $_SESSION['next'] = 'story.php?s=' . (int)param('story');
}
$signup = param('signup') === '1';
$email = post('email');
$nickname = post('nickname');
if ($is_post) {
    $password = $_POST['password'] ?? '';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = 'Enter a valid email address.';
    } elseif (!is_string($password) || mb_strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
        $error = 'Use at least 8 characters and at most 72 bytes for your password.';
    } elseif ($signup && ($nickname === '' || mb_strlen($nickname) > 40)) {
        $error = 'Enter a nickname of up to 40 characters.';
    } else {
        $account = query('SELECT user_id, password_hash FROM users WHERE email = ?', [$email])->fetch();
        if ($signup) {
            if ($account) {
                $error = 'This email is already registered. Try logging in.';
            } else {
                query('INSERT INTO users (nickname, email, password_hash) VALUES (?, ?, ?)',
                      [$nickname, $email, password_hash($password, PASSWORD_DEFAULT)]);
                $user_id = $pdo->lastInsertId();
            }
        } elseif ($account && password_verify($password, $account['password_hash'])) {
            $user_id = $account['user_id'];
        } else {
            $error = 'The email or password is incorrect.';
        }
    }
    if ($error === '') {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$user_id;
        $next = $_SESSION['next'] ?? 'my-archive.php';
        unset($_SESSION['next'], $_SESSION['retry']);
        $_SESSION['token'] = bin2hex(random_bytes(24));
        redirect($next, $signup ? 'Your account is ready.' : 'Welcome back.');
    }
}

if ($direct) {
    api_result(['logged_in' => (bool)$user, 'signup' => $signup]);
}
